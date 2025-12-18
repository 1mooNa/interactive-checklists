<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Credentials: true");

include_once '../auth_session.php';
include_once '../config/database.php';

$user_id = get_user_id_from_session();
if (!$user_id) { exit(); }

$data = json_decode(file_get_contents("php://input"));

if (empty($data->checklist_id) || !isset($data->content)) {
    http_response_code(400); echo json_encode(["message" => "Неполные данные."]); exit();
}

$database = new Database();
$db = $database->getConnection();

try {
    $query_check = "SELECT id FROM checklists WHERE id = :checklist_id AND user_id = :user_id";
    $stmt_check = $db->prepare($query_check);
    $stmt_check->bindParam(":checklist_id", $data->checklist_id);
    $stmt_check->bindParam(":user_id", $user_id);
    $stmt_check->execute();
    if ($stmt_check->rowCount() == 0) {
        http_response_code(403); echo json_encode(["message" => "Доступ запрещен."]); exit();
    }

    $query = "INSERT INTO items (checklist_id, content, description) VALUES (:checklist_id, :content, :description)";
    $stmt = $db->prepare($query);

    // Проверяем, пришло ли описание. Если нет, вставляем NULL
    $description = !empty($data->description) ? $data->description : null;

    $stmt->bindParam(":checklist_id", $data->checklist_id);
    $stmt->bindParam(":content", $data->content);
    $stmt->bindParam(":description", $description);

    if ($stmt->execute()) {
        http_response_code(201); echo json_encode(["message" => "Задача создана.", "id" => $db->lastInsertId()]);
    } else {
        throw new Exception("Не удалось выполнить запрос.");
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(["message" => "Ошибка на стороне сервера.", "error" => $e->getMessage()]);
}
?>