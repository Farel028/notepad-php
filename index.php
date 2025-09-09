<!DOCTYPE html>
<html>
  <head>
    <title>Secure Notepad - Login</title>
    <link rel="stylesheet" type="text/css" href="css/mnotepad.css">
  </head>
  <body>
    <div class="main">
      <input type="checkbox" id="chk" aria-hidden="true">

      <div class="signup">
        <form id="register-form" method="POST" action="notepad.php">
          <label for="chk" aria-hidden="true">Sign up</label>
          <input type="text" name="username" placeholder="Username" required>
          <input type="password" name="password" placeholder="Password" required>
          <button type="submit" name="register">Sign up</button>
        </form>
      </div>

      <div class="login">
        <form id="login-form" method="POST" action="notepad.php">
          <label for="chk" aria-hidden="true">Login</label>
          <input type="text" name="username" placeholder="Username" required>
          <input type="password" name="password" placeholder="Password" required>
          <button type="submit" name="login">Login</button>
        </form>
      </div>
    </div>

    <script>

      function showPopup(message, success = false) {
          let popup = document.createElement("div");
          popup.innerText = message;
          popup.style.position = "fixed";
          popup.style.top = "50%";
          popup.style.left = "50%";
          popup.style.transform = "translate(-50%, -50%)"; // Pusatkan ke tengah
          popup.style.padding = "15px 25px";
          popup.style.color = "#fff";
          popup.style.backgroundColor = success ? "#4CAF50" : "#f44336"; // Hijau untuk sukses, merah untuk error
          popup.style.borderRadius = "8px";
          popup.style.zIndex = "1000";
          popup.style.boxShadow = "0 5px 15px rgba(0, 0, 0, 0.2)";
          popup.style.textAlign = "center";
          popup.style.fontSize = "16px";
          popup.style.fontWeight = "bold";
          popup.style.opacity = "0"; // Mulai dengan transparan
          popup.style.transition = "opacity 0.3s ease-in-out";

          // Tambahkan ke body
          document.body.appendChild(popup);

          // Efek fade-in
          setTimeout(() => {
              popup.style.opacity = "1";
          }, 50);

          // Hilang setelah 3 detik dengan fade-out
          setTimeout(() => {
              popup.style.opacity = "0";
              setTimeout(() => popup.remove(), 300);
          }, 3000);
      }


      document.getElementById("register-form").addEventListener("submit", function(event) {
          event.preventDefault(); // Mencegah reload halaman

          let formData = new FormData(this);
          formData.append("register", "true");

          fetch("notepad.php", {
              method: "POST",
              body: formData
          })
          .then(response => response.json()) // Langsung parse JSON
          .then(data => {
              if (data.status === "success") {
                  showPopup(data.message, true);
                  setTimeout(() => {
                      window.location.href = "index.php#login"; // Redirect ke login setelah sukses
                  }, 2000);
              } else {
                  showPopup(data.message);
              }
          })
          .catch(error => console.error("Error:", error));
      });

      document.getElementById("login-form").addEventListener("submit", function(event) {
          event.preventDefault(); // Mencegah reload halaman

          let formData = new FormData(this); // Ambil data dari form
          formData.append("login", "true"); // ✅ Tambahkan login=true

          fetch("notepad.php", {
              method: "POST",
              body: formData // Kirim data ke server
          })
          .then(response => response.text()) // Ambil response sebagai teks
          .then(text => {
              console.log("Raw Response:", text); // Debugging: Cek raw response dari server
              return JSON.parse(text); // Parse menjadi JSON
          })
          .then(data => {
              console.log("Parsed Response:", data); // Debugging: Cek JSON yang diparse
              if (data.status === "success") {
                  document.cookie = "PHPSESSID=" + data.session_id; // Simpan session ID di cookie
                  window.location.href = "notepad.html"; // Redirect ke notepad.html
              } else {
                  showPopup(data.message);
              }
          })
          .catch(error => console.error("Error parsing JSON:", error));
      });
    </script>
</body>
</html>