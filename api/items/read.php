<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Credentials: true");

include_once '../auth_session.php';
include_once '../config/database.php';

$user_id = get_user_id_from_session();
if (!$user_id) { exit(); }

$checklist_id = isset($_GET['checklist_id']) ? intval($_GET['checklist_id']) : 0;
if ($checklist_id <= 0) {
    http_response_code(400);
    echo json_encode(["message" => "Не указан ID чек-листа."]);
    exit();
}

$database = new Database();
$db = $database->getConnection();

$query_check = "SELECT id, title FROM checklists WHERE id = :checklist_id AND user_id = :user_id";
$stmt_check = $db->prepare($query_check);
$stmt_check->bindParam(":checklist_id", $checklist_id);
$stmt_check->bindParam(":user_id", $user_id);
$stmt_check->execute();
if ($stmt_check->rowCount() == 0) {
    http_response_code(403);
    echo json_encode(["message" => "Доступ запрещен."]);
    exit();
}
$checklist_info = $stmt_check->fetch(PDO::FETCH_ASSOC);

$query_items = "SELECT id, content, description, is_completed, updated_at FROM items WHERE checklist_id = :checklist_id ORDER BY item_order ASC, created_at ASC";
$stmt_items = $db->prepare($query_items);
$stmt_items->bindParam(":checklist_id", $checklist_id);
$stmt_items->execute();

$items_arr = [];
while ($row = $stmt_items->fetch(PDO::FETCH_ASSOC)) {
    $items_arr[] = [
        "id" => $row['id'],
        "content" => $row['content'],
        "description" => $row['description'],
        "is_completed" => (bool)$row['is_completed'],
        "updated_at" => $row['updated_at']
    ];
}


http_response_code(200);
echo json_encode([
    "id" => $checklist_info['id'],
    "title" => $checklist_info['title'],
    "items" => $items_arr
]);
?>