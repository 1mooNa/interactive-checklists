<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: PUT");
header("Access-Control-Allow-Credentials: true");

include_once '../auth_session.php';
include_once '../config/database.php';

$user_id = get_user_id_from_session();
if (!$user_id) { exit(); }

$data = json_decode(file_get_contents("php://input"));

if (empty($data->id) || !isset($data->is_completed)) {
    http_response_code(400);
    echo json_encode(["message" => "Неполные данные для обновления задачи."]);
    exit();
}

$database = new Database();
$db = $database->getConnection();

try {
    $query_check = "SELECT i.id FROM items i JOIN checklists c ON i.checklist_id = c.id WHERE i.id = :item_id AND c.user_id = :user_id";
    $stmt_check = $db->prepare($query_check);
    $stmt_check->bindParam(":item_id", $data->id);
    $stmt_check->bindParam(":user_id", $user_id);
    $stmt_check->execute();
    if ($stmt_check->rowCount() == 0) {
        http_response_code(403);
        echo json_encode(["message" => "Доступ к этой задаче запрещен."]);
        exit();
    }

    $query = "UPDATE items SET is_completed = :is_completed WHERE id = :id";
    $stmt = $db->prepare($query);
    $is_completed = $data->is_completed ? 1 : 0;
    $stmt->bindParam(":is_completed", $is_completed);
    $stmt->bindParam(":id", $data->id);

    if ($stmt->execute()) {
        http_response_code(200);
        echo json_encode(["message" => "Задача обновлена."]);
    } else {
        throw new Exception("Не удалось выполнить запрос на обновление задачи.");
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(["message" => "Ошибка на стороне сервера.", "error" => $e->getMessage()]);
}