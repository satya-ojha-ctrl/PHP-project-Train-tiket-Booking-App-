<?php
session_start();

$user_id = isset($_SESSION['user']['user_id']) ? $_SESSION['user']['user_id'] : null;

?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>User to Authority Chat System</title>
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
      background: rgba(255, 255, 255, 0.9);
      border-radius: 15px;
      width: 100%;
      max-width: 800px;
      height: 600px;
      display: flex;
      flex-direction: column;
      overflow: hidden;
      box-shadow: 0 8px 16px rgba(0, 0, 0, 0.3);
    }

    .chat-header {
      padding: 20px;
      background: #4e54c8;
      color: white;
      text-align: center;
      font-size: 22px;
      font-weight: bold;
    }

    .chat-body {
      flex: 1;
      padding: 20px;
      overflow-y: auto;
      background: #f7f7f7;
      display: flex;
      flex-direction: column;
    }

    /* User messages (Left side) */
    .user-message {
      background: rgb(23, 73, 209);
      align-self: flex-start;
      padding: 10px;
      border-radius: 10px;
      margin: 5px 0;
      max-width: 70%;
    }

    /* Authority messages (Right side) */
    .authority-message {
      background: #c7d4ff;
      align-self: flex-end;
      padding: 10px;
      border-radius: 10px;
      margin: 5px 0;
      max-width: 70%;
    }


    .chat-footer {
      padding: 15px;
      background: #f1f1f1;
    }

    .message-input {
      width: 100%;
      padding: 12px;
      border-radius: 30px;
      border: 1px solid #ccc;
      outline: none;
    }

    .send-btn {
      margin-top: 10px;
      width: 100%;
      padding: 12px;
      background: #4e54c8;
      color: white;
      border: none;
      border-radius: 30px;
      font-weight: bold;
    }

    .send-btn:hover {
      background: #3d42a8;
    }

    .message {
      background: rgb(80, 155, 15);
      padding: 10px;
      border-radius: 10px;
      margin: 5px 0;
      max-width: 70%;
    }
  </style>
</head>

<body>

  <div class="chat-container">
    <!-- Header -->
    <div class="chat-header">
      Chat with Authority
    </div>

    <!-- Chat Body -->
    <div class="chat-body" id="chatBox">
      <!-- Messages will be loaded here dynamically -->
    </div>

    <!-- Footer with message input -->
    <div class="chat-footer">
      <form id="chatForm">
        <textarea class="message-input" id="messageInput" name="message" rows="2" placeholder="Type your message..." required></textarea>
        <button type="submit" class="send-btn">Send</button>
      </form>
    </div>
  </div>

  <script>
    var UserId = <?php echo json_encode($user_id); ?>;
    $(document).ready(function() {
      function fetchMessages() {
        $.ajax({
          url: "fetchmessage.php",
          type: "GET",
          data: {
          user_id: UserId,
          }, // Include user_id
          dataType: "json",
          success: function(response) {
            console.log("Raw Response:", response); // Log response

            if (!Array.isArray(response)) {
              console.error("Invalid JSON format:", response);
              return;
            }

            let chatBox = $("#chatBox");
            chatBox.html(""); // Clear chat box

            response.forEach(msg => {
              
              let messageHtml = "";
                       if (msg.message !== null) {
                         messageHtml += `
                        <div class="message user-message">
                            <strong>user:</strong> ${msg.message} 
                            <br><small>${msg.created_at}</small>
                        </div>`;}


              if (msg.reply) {
                messageHtml += `
                            <div class="message authority-message">
                                <strong>Authority:</strong> ${msg.reply} 
                                <br><small>${msg.created_at}</small>
                            </div>`;
              }

              chatBox.append(messageHtml);
            });

            chatBox.scrollTop(chatBox[0].scrollHeight); // Auto-scroll
          },
          error: function(xhr, status, error) {
            console.error("AJAX Error:", status, error);
            console.error("Server Response:", xhr.responseText);
          }
        });
      }

      function sendMessage() {
        let message = $("#messageInput").val().trim();
        if (message === "") return;

        console.log("Message to send:", message);

        $.ajax({
          url: "sendmessage.php",
          type: "POST",
          data: {
            type:"message",
            user_id: UserId,
            message: message
          },
          dataType: "json", // Expect JSON response
          success: function(response) {
            console.log("Raw Response:", response);

            if (response.status === "success") {
              console.log("Message sent successfully!");
              $("#messageInput").val(""); // Clear input
              fetchMessages(); // Refresh messages
            } else {
              console.error("Error from server:", response.message);
            }
          },
          error: function(xhr, status, error) {
            console.error("AJAX Error:", status, error);
            console.error("Server Response:", xhr.responseText);
          }
        });
      }

      // Submit on form submission
      $("#chatForm").submit(function(e) {
        e.preventDefault();
        sendMessage();
      });

      // Submit on pressing Enter key (Shift+Enter for newline)
      $("#messageInput").keydown(function(e) {
        if (e.key === "Enter" && !e.shiftKey) {
          e.preventDefault(); // Prevent default Enter behavior (new line)
          sendMessage();
        }
      });

      // Fetch messages every 2 seconds
      setInterval(fetchMessages, 1000);
    });
  </script>

</body>

</html>