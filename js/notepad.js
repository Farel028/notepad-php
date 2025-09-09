const notepadContainer = document.getElementById("notepad-container");
const notepad = document.getElementById("notepad");
const saveBtn = document.getElementById("save-btn");
const clearBtn = document.getElementById("clear-btn");
const newBtn = document.getElementById("new-btn");
const loadBtn = document.getElementById("load-btn");
const savePasswordInput = document.getElementById("save-password");
const savePasswordContainer = document.getElementById(
  "save-password-container"
);
const downloadBtn = document.getElementById("download-btn");

document.getElementById("save-btn").addEventListener("click", () => {
  const noteCode = prompt("Enter a unique code to save your note:");
  if (!noteCode) {
    alert("Note code is required to save.");
    return;
  }

  let formData = new URLSearchParams({
    save_note: "true",
    note_code: noteCode,
    note: document.getElementById("notepad").value,
  });

  console.log("Sending Save Note Request:", formData.toString());

  fetch("notepad.php", {
    method: "POST",
    headers: { "Content-Type": "application/x-www-form-urlencoded" },
    body: formData,
  })
    .then((response) => response.text()) // Ambil response dalam format teks dulu
    .then((text) => {
      console.log("Raw Response:", text); // Debugging
      return JSON.parse(text); // Ubah jadi JSON
    })
    .then((data) => {
      console.log("Parsed Response:", data);
      alert(data.message);
    })
    .catch((error) => console.error("Error Saving Note:", error));
});

clearBtn.addEventListener("click", () => {
  notepad.value = "";
});

newBtn.addEventListener("click", () => {
  notepad.value = "";
  savePasswordContainer.style.display = "none";
});

document.getElementById("load-btn").addEventListener("click", () => {
  const noteCode = prompt("Enter the code of the note you want to load:");
  if (!noteCode) {
    alert("Note code is required to load.");
    return;
  }

  let formData = new URLSearchParams({
    load_note: "true",
    note_code: noteCode,
  });

  console.log("Sending Load Note Request:", formData.toString());

  fetch("notepad.php", {
    method: "POST",
    headers: { "Content-Type": "application/x-www-form-urlencoded" },
    credentials: "include", // Memastikan cookie dikirim bersama request
    body: formData,
  })
    .then((response) => response.text())
    .then((text) => {
      console.log("Raw Response:", text);
      return JSON.parse(text);
    })
    .then((data) => {
      console.log("Parsed Response:", data);
      if (data.status === "success") {
        document.getElementById("notepad").value = data.note;
      } else {
        alert("Failed to load note: " + data.message);
      }
    })
    .catch((error) => console.error("Error Loading Note:", error));
});

downloadBtn.addEventListener("click", () => {
  const note = document.getElementById("notepad").value;

  // cek apakah ada text
  if (note.trim() === "") {
    alert("Tidak ada catatan untuk diunduh."); // alert jika notepad kosong
    return;
  }

  const blob = new Blob([note], { type: "text/plain" });
  const link = document.createElement("a");
  link.href = URL.createObjectURL(blob);
  link.download = "catatan.txt";

  // Append the link to the body (required for Firefox)
  document.body.appendChild(link);
  link.click();

  // Clean up and remove the link after downloading
  document.body.removeChild(link);
  URL.revokeObjectURL(link.href); // Free up memory
});

document.addEventListener("DOMContentLoaded", function () {
  fetch("notepad.php?get_user")
    .then((response) => response.json())
    .then((data) => {
      if (data.status === "success") {
        document.getElementById("username").textContent = data.username;
      } else {
        window.location.href = "index.php"; // Redirect kalau belum login
      }
    });

  document.getElementById("logout-btn").addEventListener("click", function () {
    fetch("notepad.php?logout")
      .then((response) => response.json())
      .then(() => {
        window.location.href = "index.php"; // Balik ke halaman login
      });
  });
});
