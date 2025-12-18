<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: DELETE");
header("Access-Control-Allow-Credentials: true");

include_once '../auth_session.php';
include_once '../config/database.php';

$user_id = get_user_id_from_session();
if (!$user_id) { exit(); }

$database = new Database();
$db = $database->getConnection();
$data = json_decode(file_get_contents("php://input"));

if (empty($data->id)) {
    http_response_code(400);
    echo json_encode(["message" => "Не указан ID."]);
    exit();
}

// Проверка владения
$query_check = "SELECT id FROM checklists WHERE id = :id AND user_id = :user_id";
$stmt_check = $db->prepare($query_check);
$stmt_check->bindParam(":id", $data->id);
$stmt_check->bindParam(":user_id", $user_id);
$stmt_check->execute();
if ($stmt_check->rowCount() == 0) {
    http_response_code(403);
    echo json_encode(["message" => "Доступ запрещен."]);
    exit();
}

$query = "DELETE FROM checklists WHERE id = :id";
$stmt = $db->prepare($query);
$stmt->bindParam(':id', $data->id);

if ($stmt->execute()) {
    http_response_code(200);
    echo json_encode(["message" => "Чек-лист удален."]);
} else {
    http_response_code(503);
    echo json_encode(["message" => "Не удалось удалить чек-лист."]);
}
?>