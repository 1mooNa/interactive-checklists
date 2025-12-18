<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Credentials: true");

include_once '../auth_session.php';
include_once '../config/database.php';

$user_id = get_user_id_from_session();
if (!$user_id) { exit(); }

$database = new Database();
$db = $database->getConnection();
$data = json_decode(file_get_contents("php://input"));

if (empty($data->title)) {
    http_response_code(400);
    echo json_encode(["message" => "Название не может быть пустым."]);
    exit();
}

$query = "INSERT INTO checklists (user_id, title) VALUES (:user_id, :title)";
$stmt = $db->prepare($query);
$stmt->bindParam(":user_id", $user_id);
$stmt->bindParam(":title", $data->title);

if ($stmt->execute()) {
    http_response_code(201);
    echo json_encode(["message" => "Чек-лист создан.", "id" => $db->lastInsertId()]);
} else {
    http_response_code(503);
    echo json_encode(["message" => "Не удалось создать чек-лист."]);
}
?>```
