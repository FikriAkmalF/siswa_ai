<?php

namespace App\Http\Controllers;

use App\Models\DataSiswa;
use GuzzleHttp\Client;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class DatabaseController extends Controller
{
    protected $geminiApiKey;
    protected $httpClient;
    protected $geminiModel;

    public function __construct()
    {
        // Pastikan API Key diambil dari environment variable
        // Jangan hardcode API key di sini!
        // Perbaiki cara mengambil API key dari environment variable
        $this->geminiApiKey = env('AIzaSyDwlkg1sjuIlsP5uetbdFBhydCd9g4XUV4'); // Pastikan ini sesuai dengan nama env variable Anda
        $this->httpClient = new Client();
        $this->geminiModel = 'gemini-2.0-flash'; // Menggunakan gemini-pro untuk hasil yang lebih baik, atau sesuaikan jika Anda punya model lain
    }

    private function getGeminiApiUrl(): string
{
    if (empty($this->geminiApiKey)) {
             Log::error('GEMINI_API_KEY kosong saat mencoba membentuk URL API.');
             throw new \Exception('GEMINI_API_KEY tidak tersedia.');
         }
        return "https://generativelanguage.googleapis.com/v1beta/models/{$this->geminiModel}:generateContent?key={$this->geminiApiKey}";
}

    public function processDataWithGemini(): JsonResponse
    {
        $dataSiswa = DataSiswa::all()->toArray();
        Log::info('Data siswa diambil dari database: ' . json_encode($dataSiswa));

        if (empty($dataSiswa)) {
            Log::warning('Tidak ada data siswa ditemukan di database.');
            return response()->json([
                'success' => false,
                'message' => 'Tidak ada data siswa ditemukan di database.',
            ], 404);
        }

        $prompt = "Berikut adalah data siswa dari database. Untuk setiap siswa, berikan informasi dalam format 'Nama siswa (Komponen \"nama\") mendapatkan nilai Akademik (Komponen \"akademik\"), nilai Presensi (Komponen \"presensi\"), nilai Kedisiplinan (Komponen \"kedisiplinan\") dan nilai Prestasi (Komponen \"prestasi\"). Dapat disimpulkan bahwa siswa ini (Komponen \"prestasi\")':\n\n";
        foreach ($dataSiswa as $siswa) {
            $prompt .= "Nama siswa " . $siswa['nama'] . " mendapatkan nilai Akademik " . $siswa['akademik'] . ", nilai Presensi " . $siswa['presensi'] . ", nilai Kedisiplinan " . $siswa['kedisiplinan'] . " dan nilai Prestasi " . $siswa['prestasi'] . ". Dapat disimpulkan bahwa siswa ini " . $siswa['prestasi'] . ".\n";
        }


        $payload = [
            'contents' => [
                [
                    'parts' => [
                        ['text' => $prompt],
                    ],
                ],
            ],
        ];
        Log::info('Payload untuk Gemini: ' . json_encode($payload));

        try {
            $response = $this->httpClient->post(
                $this->getGeminiApiUrl(),
                [
                    'headers' => [
                        'Content-Type' => 'application/json',
                    ],
                    'json' => $payload,
                ]
            );
            Log::info('Response dari Gemini (raw): ' . $response->getBody());

            $responseBody = json_decode($response->getBody(), true);

            $botResponse = $responseBody['candidates'][0]['content']['parts'][0]['text'] ?? 'Maaf, tidak ada ringkasan yang dihasilkan.';
            Log::info('Respons dari Gemini (diproses): ' . $botResponse);

            return response()->json([
                'success' => true,
                'data_dari_database' => $dataSiswa,
                'response_dari_gemini' => $botResponse,
            ]);
        } catch (\Exception $e) {
            Log::error('Gagal berinteraksi dengan API Gemini: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal berinteraksi dengan API Gemini: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function sendMessageToGemini(Request $request): JsonResponse
    {
        $userMessage = $request->input('message');
        Log::info('Pesan diterima dari user (Chatbot): ' . $userMessage);

        if (!$userMessage) {
            Log::error('Pesan chatbot kosong.');
            return response()->json(['error' => 'Pesan tidak boleh kosong.'], 400);
        }

        $prompt = $userMessage;
        $databaseContext = "";
        $foundSiswa = null;
        $isSiswaQuery = false;
        $namaSiswa = $this->extractNamaSiswa($userMessage);

        if ($namaSiswa) {
            $isSiswaQuery = true;
            Log::info("Terdeteksi pertanyaan tentang siswa: $namaSiswa");
        }

        if ($isSiswaQuery) {
            Log::info('Pesan terdeteksi sebagai pertanyaan tentang siswa.');
            $siswa = DataSiswa::where('nama', 'like', '%' . $namaSiswa . '%')->first();

            if ($siswa) {
                $foundSiswa = $siswa->toArray();
                $databaseContext .= "Informasi Siswa dari Database:\n";
                $databaseContext .= "Nama: " . $foundSiswa['nama'] . "\n";
                $databaseContext .= "Akademik: " . $foundSiswa['akademik'] . "\n";
                $databaseContext .= "Presensi: " . $foundSiswa['presensi'] . "\n";
                $databaseContext .= "Kedisiplinan: " . $foundSiswa['kedisiplinan'] . "\n";
                $databaseContext .= "Prestasi: " . $foundSiswa['prestasi'] . "\n\n";

                // Modifikasi prompt di sini untuk format yang diinginkan
                $prompt = "Berdasarkan informasi siswa berikut:\n" . $databaseContext .
                          "Tolong berikan respons dalam format: 'Nama siswa " . $foundSiswa['nama'] .
                          " mendapatkan nilai Akademik " . $foundSiswa['akademik'] .
                          ", nilai Presensi " . $foundSiswa['presensi'] .
                          "dan nilai Kedisiplinan. " . $foundSiswa['kedisiplinan'] .
                        //   " dan nilai Prestasi " . $foundSiswa['prestasi'] .
                          ". Dapat disimpulkan bahwa siswa ini " . $foundSiswa['prestasi'] . "'.\n";
                Log::info('Konteks database ditambahkan ke prompt dengan informasi siswa dan permintaan format spesifik.');
            } else {
                $databaseContext = "Tidak ada informasi siswa dengan nama '$namaSiswa' ditemukan.";
                $prompt = $databaseContext . "\n" . $userMessage;
                Log::info('Tidak ada informasi siswa yang relevan ditemukan di database untuk pesan: ' . $userMessage);
            }
        } else {
            Log::info('Pesan tidak terdeteksi sebagai pertanyaan tentang siswa spesifik.');
            // Jika tidak ada nama siswa yang terdeteksi, berikan prompt umum dengan instruksi format.
            // Ini akan relevan jika Gemini bisa menarik data siswa dari konteks percakapan sebelumnya.
            $prompt .= "\n\nJika ada data siswa yang dibahas, berikan informasi dalam format: 'Nama siswa (Komponen \"nama\") mendapatkan nilai Akademik (Komponen \"akademik\"), nilai Presensi (Komponen \"presensi\"), nilai Kedisiplinan (Komponen \"kedisiplinan\") dan nilai Prestasi (Komponen \"prestasi\"). Dapat disimpulkan bahwa siswa ini (Komponen \"prestasi\")'";
        }

        $payload = [
            'contents' => [
                [
                    'parts' => [
                        ['text' => $prompt],
                    ],
                ],
            ],
        ];
        Log::info('Payload untuk Gemini (Chatbot): ' . json_encode($payload));

        try {
            $response = $this->httpClient->post(
                $this->getGeminiApiUrl(),
                [
                    'headers' => [
                        'Content-Type' => 'application/json',
                    ],
                    'json' => $payload,
                ]
            );
            Log::info('Response dari Gemini (raw - Chatbot): ' . $response->getBody());

            $responseBody = json_decode($response->getBody(), true);
            $responseArray = json_decode($response->getBody(), true);

            if (isset($responseArray['error'])) {
                $errorMessage = $responseArray['error']['message'];
                Log::error('Error dari Gemini: ' . $errorMessage);
                return response()->json(['error' => 'Terjadi kesalahan: ' . $errorMessage], 500);
            }

            $botResponse = $responseBody['candidates'][0]['content']['parts'][0]['text'] ?? 'Maaf, tidak ada respons yang dihasilkan.';
            Log::info('Respons dari Gemini (diproses - Chatbot): ' . $botResponse);

            return response()->json(['response' => $botResponse]);
        } catch (\Exception $e) {
            Log::error('Gagal berkomunikasi dengan API Gemini (Chatbot): ' . $e->getMessage());
            return response()->json(['error' => 'Gagal berkomunikasi dengan API Gemini: ' . $e->getMessage()], 500);
        }
    }

    private function extractNamaSiswa(string $message): ?string
    {
        // Pola regex yang lebih kuat untuk mengekstrak nama siswa
        // Akan mencoba menangkap nama setelah frasa kunci atau di awal kalimat
        $patterns = [
            // Contoh: "nilai Ahmad", "prestasi Budi", "informasi tentang Siti"
            '/(?:nilai|prestasi|akademik|presensi|kedisiplinan|apakah|siapa|tentang)\s+(?:siswa\s+)?([A-Za-z]+(?:\s[A-Za-z]+)*)/i',
            // Contoh: "Ahmad punya nilai berapa?", "Budi bagaimana akademiknya?"
            '/([A-Za-z]+(?:\s[A-Za-z]+)*)\s+(?:punya nilai|bagaimana akademik|bagaimana presensi|bagaimana kedisiplinan|bagaimana prestasi)/i',
            // Contoh: "Siapa Ahmad?", "Data siswa Rina"
            '/(?:siapa|data siswa|informasi siswa)\s+([A-Za-z]+(?:\s[A-Za-z]+)*)/i',
            // Mencari nama tunggal atau ganda yang mungkin berdiri sendiri dalam konteks pertanyaan
            '/\b([A-Z][a-z]+(?:(?:\s|\.)[A-Z][a-z]+)*)\b/i', // Menangkap nama yang diawali huruf kapital
        ];

        foreach ($patterns as $pattern) {
            if (preg_match($pattern, $message, $matches)) {
                // Return nama yang paling mungkin
                return trim($matches[1]);
            }
        }

        // Jika tidak ada pola yang cocok, coba cari nama yang diawali huruf kapital di awal pesan
        if (preg_match('/^([A-Z][a-z]+(?:\s[A-Z][a-z]+)*)\b/i', $message, $matches)) {
            return trim($matches[1]);
        }

        return null;
    }
}