<?php
ob_start();
// file_put_contents("log.txt", print_r($_SERVER, true) . "\n", FILE_APPEND);
// file_put_contents("log.txt", print_r($_POST, true) . "\n", FILE_APPEND);
error_reporting(E_ALL);
ini_set('display_errors', 1);
header('Content-Type: application/json');

session_set_cookie_params([
    'lifetime' => 86400, // 1 hari
    'path' => '/',
    'domain' => 'notepad.ct.ws', // Ganti sesuai domain kamu
    'secure' => true, // Set `true` jika pakai HTTPS
    'httponly' => true,
    'samesite' => 'Lax'
]);
ini_set('session.use_only_cookies', 1);
ini_set('session.use_strict_mode', 1);
session_start();

// file_put_contents("log.txt", "SESSION STATUS: " . print_r($_SESSION, true) . "\n", FILE_APPEND);

// Jika session sudah ada, kirimkan langsung ke frontend
if (isset($_SESSION['username']) && isset($_GET['get_user'])) {
    echo json_encode(["status" => "success", "username" => $_SESSION['username'], "session_id" => session_id()]);
    exit();
}

// Koneksi ke database
$servername = "sql303.infinityfree.com";
$username = "if0_38249336";
$password = "0zGoLnVomos3";
$dbname = "if0_38249336_secret_notepad";

$conn = new mysqli($servername, $username, $password, $dbname);
// file_put_contents("debug_log.txt", "POST DATA: " . print_r($_POST, true) . "\n", FILE_APPEND);
// file_put_contents("debug_log.txt", "GET DATA: " . print_r($_GET, true) . "\n", FILE_APPEND);

// Register User
header("Content-Type: application/json");

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['register'])) {
    $user = $conn->real_escape_string($_POST['username']);
    $pass = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $checkUser = $conn->query("SELECT * FROM users WHERE username='$user'");
    if ($checkUser->num_rows > 0) {
        echo json_encode(["status" => "error", "message" => "Username already exists."]);
        exit();
    }

    if ($conn->query("INSERT INTO users (username, password) VALUES ('$user', '$pass')")) {
        echo json_encode(["status" => "success", "message" => "Registration successful, Please login!"]);
        exit();
    } else {
        echo json_encode(["status" => "error", "message" => "Error: " . $conn->error]);
        exit();
    }
}


// Login User
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['login'])) {
    $user = $conn->real_escape_string($_POST['username']);
    $pass = $_POST['password'];

    $result = $conn->query("SELECT * FROM users WHERE username='$user'");
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        if (password_verify($pass, $row['password'])) {
            $_SESSION['username'] = $user;
            setcookie("my_session", session_id(), time() + 86400, "/");

            // file_put_contents("log.txt", "LOGIN SUCCESS: " . print_r($_SESSION, true) . "\n", FILE_APPEND);

            echo json_encode([
                "status" => "success",
                "message" => "Login successful",
                "session_id" => session_id()
            ]);
            exit();
        } else {
            echo json_encode(["status" => "error", "message" => "Invalid password."]);
            exit();
        }
    } else {
        echo json_encode(["status" => "error", "message" => "No user found."]);
        exit();
    }
}

// Logout user
if (isset($_GET['logout-btn'])) {
    session_start();
    session_destroy();
    setcookie("my_session", "", time() - 3600, "/"); // Hapus cookie juga
    echo json_encode(["status" => "success", "message" => "Logged out."]);
    exit();
}


// Save Note
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['save_note'])) {
    if (!isset($_SESSION['username'])) {
        echo json_encode(["status" => "error", "message" => "Not logged in."]);
        exit();
    }

    $user = $_SESSION['username'];
    $note_code = $conn->real_escape_string($_POST['note_code']);
    $note_content = $conn->real_escape_string($_POST['note']);

    $sql = "INSERT INTO notes (username, note_code, content) VALUES ('$user', '$note_code', '$note_content')
            ON DUPLICATE KEY UPDATE content='$note_content'";

    // file_put_contents("log.txt", "SQL QUERY: " . $sql . "\n", FILE_APPEND);

    if ($conn->query($sql) === TRUE) {
        echo json_encode(["status" => "success", "message" => "Note saved successfully."]);
        exit();
    } else {
        echo json_encode(["status" => "error", "message" => "Error saving note: " . $conn->error]);
    }
    exit();
}

// Load Note
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['load_note'])) {
    // Cek apakah session bisa didapat dari cookie
    if (!isset($_SESSION['username']) && isset($_COOKIE['my_session'])) {
        session_id($_COOKIE['my_session']);
        session_start();
    }

    if (!isset($_SESSION['username'])) {
        echo json_encode(["status" => "error", "message" => "Not logged in."]);
        exit();
    }

    $user = $_SESSION['username'];
    $note_code = $conn->real_escape_string($_POST['note_code']);

    $sql = "SELECT content FROM notes WHERE username='$user' AND note_code='$note_code'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        echo json_encode(["status" => "success", "note" => $row['content']]);
        exit();
    } else {
        echo json_encode(["status" => "error", "message" => "No note found for this code."]);
    }
    exit();
}

echo json_encode(["status" => "error", "message" => "No response from server"]);

$conn->close();
?>
