<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Authority Chat System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>
        body {
            background: linear-gradient(to right, #00b09b, #96c93d);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            color: white;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .chat-container {
            display: flex;
            background: rgba(255, 255, 255, 0.9);
            border-radius: 15px;
            width: 100%;
            max-width: 900px;
            height: 600px;
            overflow: hidden;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.3);
        }
        .user-list {
            width: 30%;
            background: #f1f1f1;
            padding: 15px;
            overflow-y: auto;
        }
        .user-item {
            padding: 10px;
            cursor: pointer;
            border-bottom: 1px solid #ccc;
        }
        .user-item:hover {
            background: #ddd;
        }
        .chat-section {
            width: 70%;
            display: flex;
            flex-direction: column;
        }
        .chat-header {
            padding: 15px;
            background: #4e54c8;
            color: white;
            text-align: center;
            font-size: 18px;
            font-weight: bold;
        }
        .chat-body {
            flex: 1;
            padding: 15px;
            overflow-y: auto;
            background: #f7f7f7;
            display: flex;
            flex-direction: column;
        }
        .chat-footer {
            padding: 15px;
            background: #f1f1f1;
        }
        .message-input {
            width: 100%;
            padding: 10px;
            border-radius: 5px;
            border: 1px solid #ccc;
        }
        .send-btn {
            margin-top: 10px;
            width: 100%;
            padding: 10px;
            background: #4e54c8;
            color: white;
            border: none;
            border-radius: 5px;
        }
        .send-btn:hover {
            background: #3d42a8;
        }
        .user-message {
            background: #4caf50;
            align-self: flex-start;
            padding: 10px;
            border-radius: 10px;
            margin: 5px 0;
            max-width: 70%;
        }
        .authority-message {
            background: #c7d4ff;
            align-self: flex-end;
            padding: 10px;
            border-radius: 10px;
            margin: 5px 0;
            max-width: 70%;
        }
    </style>
</head>
<body>
    <div class="chat-container">
        <div class="user-list" id="userList">
            <h5>Users</h5>
            <!-- Users will be loaded here -->
        </div>
        <div class="chat-section">
            <div class="chat-header" id="chatHeader">Select a user to chat</div>
            <div class="chat-body" id="chatBox"></div>
            <div class="chat-footer">
                <form id="chatForm">
                    <input type="text" class="message-input" id="messageInput" placeholder="Type your message..." required>
                    <button type="submit" class="send-btn">Send</button>
                </form>
            </div>
        </div>
    </div>

    <script>
        let selectedUserId = null;

        function fetchUsers() {
            $.get("fetchusers.php", function (data) {
                let users = JSON.parse(data);
                let userList = "";
                users.forEach(user => {
                    userList += `<div class='user-item' data-id='${user.id}'>${user.name}</div>`;
                });
                $("#userList").html(userList);
            });
        }

        function fetchMessages(userId) {
            $.get("fetchmessages.php", { user_id: userId }, function (data) {
                let messages = JSON.parse(data);
                let chatBox = "";
                messages.forEach(msg => {
                    let msgClass = msg.sender === "user" ? "user-message" : "authority-message";
                    chatBox += `<div class='${msgClass}'><strong>${msg.sender === "user" ? "User" : "You"}:</strong> ${msg.message}</div>`;
                });
                $("#chatBox").html(chatBox);
            });
        }

        $(document).on("click", ".user-item", function () {
            selectedUserId = $(this).data("id");
            $("#chatHeader").text("Chat with User #" + selectedUserId);
            fetchMessages(selectedUserId);
        });

        $("#chatForm").submit(function (e) {
            e.preventDefault();
            let message = $("#messageInput").val();
            if (!message || !selectedUserId) return;
            
            $.post("sendmessage.php", { user_id: selectedUserId, message: message }, function (response) {
                if (response.status === "success") {
                    $("#messageInput").val("");
                    fetchMessages(selectedUserId);
                }
            }, "json");
        });

        fetchUsers();
    </script>
</body>
</html>
