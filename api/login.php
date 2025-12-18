<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Credentials: true");

include_once './config/database.php';

$database = new Database();
$db = $database->getConnection();
$data = json_decode(file_get_contents("php://input"));

if (empty($data->email) || empty($data->password)) {
    http_response_code(400);
    echo json_encode(["message" => "Неполные данные для входа."]);
    exit();
}

$query = "SELECT id, name, email, password_hash FROM users WHERE email = :email LIMIT 1";
$stmt = $db->prepare($query);
$stmt->bindParam(':email', $data->email);
$stmt->execute();

if ($stmt->rowCount() == 1) {
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    if (password_verify($data->password, $row['password_hash'])) {
        session_start();
        $_SESSION['user_id'] = $row['id'];
        $_SESSION['user_name'] = $row['name'];

        http_response_code(200);
        echo json_encode([
            "message" => "Вход выполнен успешно.",
            "user" => ["id" => $row['id'], "name" => $row['name'], "email" => $row['email']]
        ]);
    } else {
        http_response_code(401);
        echo json_encode(["message" => "Неверный пароль."]);
    }
} else {
    http_response_code(404);
    echo json_encode(["message" => "Пользователь с таким email не найден."]);
}
?>