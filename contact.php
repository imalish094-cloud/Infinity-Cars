<?php
session_start();
include_once 'db.php';
if (isset($require_login) && $require_login === true) {
    if (!isset($_SESSION['user_id'])) {
        header('Location: index.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Contact & Support</title>
  <link rel="icon" href="favicon.ico">
 <link rel="stylesheet" href="contact.css">
</head>
<body>
    <div class="infinity">
      <!--------------- Navbar----------------- -->
      <?php include 'navbar.php'; ?>
  <!-- Contact Section -->
  <section class="contact-section" id="contact">
    <h2>Contact Us</h2>
    <div class="contact-container">
      <!-- Contact Info -->
      <div class="contact-info">
        <h3>Get in Touch</h3>
        <p>📍 Infinity Cars HQ, New Delhi, India</p>
        <p>📞 +91 98765 43210</p>
        <p>📧 support@infinitycars.com</p>
      </div>

      <!-- Contact Form -->
      <!-- Later: replace action="contact.php" to make it functional -->
      <form class="contact-form" action="contact.php" method="POST">
        <input type="text" name="name" placeholder="Your Name" required>
        <input type="email" name="email" placeholder="Your Email" required>
        <textarea name="message" rows="5" placeholder="Your Message" required></textarea>
        <button type="submit">Send Message</button>
      </form>
    </div>
  </section>

  <!-- Customer Support Chat -->
  <button class="chat-btn">💬 Support</button>
  <div class="chat-box">
    <div class="chat-header">
      Customer Support
      <span style="cursor:pointer;" onclick="toggleChat()">✖</span>
    </div>
    <div class="chat-messages" id="chatMessages">
      <div class="msg bot">Hello 👋 How can we help you today?</div>
    </div>
    <div class="chat-input">
      <input type="text" id="chatInput" placeholder="Type a message...">
      <button onclick="sendMessage()">➤</button>
    </div>
  </div>

  <script>
    const chatBtn = document.querySelector(".chat-btn");
    const chatBox = document.querySelector(".chat-box");
    const chatMessages = document.getElementById("chatMessages");
    const chatInput = document.getElementById("chatInput");

    chatBtn.addEventListener("click", () => {
      chatBox.style.display = chatBox.style.display === "flex" ? "none" : "flex";
    });

    function toggleChat() {
      chatBox.style.display = "none";
    }

    function sendMessage() {
      const msg = chatInput.value.trim();
      if(msg !== "") {
        // User message
        const userMsg = document.createElement("div");
        userMsg.classList.add("msg", "user");
        userMsg.textContent = msg;
        chatMessages.appendChild(userMsg);

        // Bot reply (demo only)
        setTimeout(() => {
          const botMsg = document.createElement("div");
          botMsg.classList.add("msg", "bot");
          botMsg.textContent = "Thanks for your message. Our team will reply shortly!";
          chatMessages.appendChild(botMsg);
          chatMessages.scrollTop = chatMessages.scrollHeight;
        }, 1000);

        chatInput.value = "";
        chatMessages.scrollTop = chatMessages.scrollHeight;
      }
    }

    // Enter key support
    chatInput.addEventListener("keypress", function(e) {
      if (e.key === "Enter") {
        e.preventDefault();
        sendMessage();
      }
    });
  </script>

</body>
</html>
