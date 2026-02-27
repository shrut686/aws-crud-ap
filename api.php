<?php
// 1. CORS HEADERS - Do alag AWS instances ke beech connection ke liye zaruri hai
header("Access-Control-Allow-Origin: *"); 
header("Access-Control-Allow-Methods: GET, POST, OPTIONS, DELETE");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

// Agar browser 'OPTIONS' request bhejta hai (pre-flight check), toh yahi stop kar dein
if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    exit;
}

// 2. DATABASE CONNECTION (Aapke SQL code ke mutabiq)
$host = "localhost";
$user = "admin";              // Aapka banaya hua user
$pass = "YourPassword123";    // Aapka set kiya hua password
$dbname = "crud_db";          // Aapka database name

$conn = new mysqli($host, $user, $pass, $dbname);

// Connection check
if ($conn->connect_error) {
    die(json_encode(["error" => "Connection failed: " . $conn->connect_error]));
}

$action = $_GET['action'] ?? '';

// 3. CRUD LOGIC
switch ($action) {
    case 'read':
        $sql = "SELECT id, name, email FROM users ORDER BY id DESC";
        $result = $conn->query($sql);
        $users = [];
        while ($row = $result->fetch_assoc()) {
            $users[] = $row;
        }
        echo json_encode($users);
        break;

    case 'create':
        $name = $_POST['name'] ?? '';
        $email = $_POST['email'] ?? '';
        if ($name && $email) {
            $stmt = $conn->prepare("INSERT INTO users (name, email) VALUES (?, ?)");
            $stmt->bind_param("ss", $name, $email);
            $stmt->execute();
            echo json_encode(["status" => "success"]);
            $stmt->close();
        }
        break;

    case 'update':
        $id = $_GET['id'] ?? null;
        $name = $_POST['name'] ?? '';
        $email = $_POST['email'] ?? '';
        if ($id && $name && $email) {
            $stmt = $conn->prepare("UPDATE users SET name = ?, email = ? WHERE id = ?");
            $stmt->bind_param("ssi", $name, $email, $id);
            $stmt->execute();
            echo json_encode(["status" => "updated"]);
            $stmt->close();
        }
        break;

    case 'delete':
        $id = $_GET['id'] ?? null;
        if ($id) {
            $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
            $stmt->bind_param("i", $id);
            $stmt->execute();
            echo json_encode(["status" => "deleted"]);
            $stmt->close();
        }
        break;

    default:
        echo json_encode(["error" => "Invalid action"]);
        break;
}

$conn->close();
?>