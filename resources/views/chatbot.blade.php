<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Ancizar+Serif:ital,wght@0,300..900;1,300..900&display=swap"
        rel="stylesheet">

    <link rel="icon" type="image/png" href="{{ asset('img/Logo-transparan-sdi.png') }}">
    <link rel="stylesheet" href="css/chatbot.css">

    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Sistem Klasifikasi Prestasi Siswa</title>
</head>

<body>
    <div class="container py-5">
        <h1 class="mb-4">Chatbot Klasifikasi Prestasi Siswa</h1>
        <div class="col-12 col-md-8 col-lg-6">
            <div class="">
                <a href="{{ url('/') }}" class="button_prestasi">
                    Back
                </a>
            </div>
            <div id="chat-container" class="mb-3">
                <div class="bot-message">Halo! Ada yang bisa saya bantu terkait prestasi siswa?</div>
            </div>

            <div id="input-container">
                <input type="text" id="message-input" class="form-control" placeholder="Ketik pesan Anda...">
                <button id="send-button" class="btn">Kirim</button>
            </div>

            <div id="error-container" class="error-message"></div>
        </div>

        <footer class="mt-4">
            <p>© 2025 Sistem Klasifikasi Prestasi Siswa Sekolah Dasar. Semua hak dilindungi. | Kebijakan Privasi |
                Syarat
                Layanan</p>
        </footer>

        <script>
            const chatContainer = document.getElementById('chat-container');
            const messageInput = document.getElementById('message-input');
            const sendButton = document.getElementById('send-button');
            const errorContainer = document.getElementById('error-container');

            sendButton.addEventListener('click', function() {
                const userMessageText = messageInput.value.trim();
                if (userMessageText !== '') {
                    addUserMessage(userMessageText);
                    messageInput.value = '';
                    errorContainer.textContent = ''; // Bersihkan pesan error sebelumnya
                    sendMessageToServer(userMessageText);
                }
            });

            messageInput.addEventListener('keypress', function(event) {
                if (event.key === 'Enter' && messageInput.value.trim() !== '') {
                    sendButton.click();
                }
            });

            function addUserMessage(message) {
                const messageDiv = document.createElement('div');
                messageDiv.classList.add('user-message');
                messageDiv.textContent = message;
                chatContainer.appendChild(messageDiv);
                chatContainer.scrollTop = chatContainer.scrollHeight;
            }

            function addBotMessage(message) {
                const messageDiv = document.createElement('div');
                messageDiv.classList.add('bot-message');
                messageDiv.textContent = message;
                chatContainer.appendChild(messageDiv);
                chatContainer.scrollTop = chatContainer.scrollHeight;
            }

            function sendMessageToServer(message) {
                fetch('/chatbot/send-message', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        },
                        body: JSON.stringify({
                            message: message
                        })
                    })
                    .then(response => {
                        if (!response.ok) {
                            throw new Error(`HTTP error! status: ${response.status}`);
                        }
                        return response.json();
                    })
                    .then(data => {
                        if (data.response) {
                            addBotMessage(data.response);
                        } else if (data.error) {
                            errorContainer.textContent = 'Error: ' + data.error;
                        } else {
                            errorContainer.textContent = 'Terjadi kesalahan yang tidak diketahui.';
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        errorContainer.textContent = 'Gagal terhubung ke server atau terjadi kesalahan: ' + error.message;
                        addBotMessage('Maaf, ada masalah saat menghubungi server.');
                    });
            }
        </script>
</body>

</html>
