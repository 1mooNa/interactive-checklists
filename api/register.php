<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Credentials: true");

include_once './config/database.php';

$database = new Database();
$db = $database->getConnection();
$data = json_decode(file_get_contents("php://input"));

if (empty($data->name) || empty($data->email) || empty($data->password)) {
    http_response_code(400);
    echo json_encode(["message" => "Все поля обязательны для заполнения."]);
    exit();
}

try {
    $query_check = "SELECT id FROM users WHERE email = :email";
    $stmt_check = $db->prepare($query_check);
    $stmt_check->bindParam(':email', $data->email);
    $stmt_check->execute();
    if ($stmt_check->rowCount() > 0) {
        http_response_code(409);
        echo json_encode(["message" => "Пользователь с таким email уже существует."]);
        exit();
    }

    $query = "INSERT INTO users (name, email, password_hash) VALUES (:name, :email, :password_hash)";
    $stmt = $db->prepare($query);
    $password_hash = password_hash($data->password, PASSWORD_BCRYPT);
    $stmt->bindParam(':name', $data->name);
    $stmt->bindParam(':email', $data->email);
    $stmt->bindParam(':password_hash', $password_hash);

    if ($stmt->execute()) {
        http_response_code(201);
        echo json_encode(["message" => "Регистрация прошла успешно."]);
    } else {
        throw new Exception("Не удалось выполнить запрос на создание пользователя.");
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(["message" => "Ошибка на стороне сервера.", "error" => $e->getMessage()]);
}
?>