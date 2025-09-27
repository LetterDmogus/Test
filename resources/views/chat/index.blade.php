<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chat Room</title>
    <style>
        body {
            font-family: sans-serif;
            background: #f4f4f4;
        }

        .chat-box {
            max-width: 600px;
            margin: 50px auto;
            background: white;
            padding: 20px;
            border-radius: 8px;
        }

        .message {
            padding: 8px;
            border-bottom: 1px solid #ddd;
        }

        .sender {
            font-weight: bold;
        }

        .my-message {
            background: #e0ffe0;
            border-radius: 5px;
            padding: 5px;
        }

        form {
            display: flex;
            margin-top: 15px;
        }

        input[type=text] {
            flex: 1;
            padding: 10px;
        }

        button {
            padding: 10px;
            background: #4CAF50;
            color: white;
            border: none;
            cursor: pointer;
        }
    </style>
</head>

<body>
<div class="chat-box">
    <h2>Simple Chat Room</h2>

    <!-- Only this part will refresh -->
    <div class="chat-messages">
        @foreach($messages as $msg)
            <div class="message">
                <span class="sender">{{ $msg->sender_name }}:</span>
                <span class="{{ $msg->sender_id == $amigoId ? 'my-message' : '' }}">
                    {{ $msg->message }}
                </span>
            </div>
        @endforeach
    </div>

    <!-- Form stays intact -->
    <form action="{{ route('chat.store') }}" method="POST">
        @csrf
        <input type="text" name="message" placeholder="Type a message..." required>
        <button type="submit">Send</button>
    </form>
</div>
<script>
setInterval(() => {
    // Save what the user has typed so far
    let currentInput = document.querySelector('input[name="message"]').value;

    fetch("{{ route('chat.index') }}")
        .then(res => res.text())
        .then(html => {
            let parser = new DOMParser();
            let newDoc = parser.parseFromString(html, "text/html");
            let newMessages = newDoc.querySelectorAll('.message');

            // Replace only the message list, not the input field
            let messageContainer = document.querySelector('.chat-messages');
            messageContainer.innerHTML = "";
            newMessages.forEach(msg => messageContainer.appendChild(msg));

            // Restore user input
            document.querySelector('input[name="message"]').value = currentInput;
        });
}, 5000);
</script>

</body>

</html>
