<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Credentials: true");

include_once '../auth_session.php';
include_once '../config/database.php';

$user_id = get_user_id_from_session();
if (!$user_id) { exit(); }

$database = new Database();
$db = $database->getConnection();

$query_checklists = "SELECT id, title FROM checklists WHERE user_id = :user_id ORDER BY created_at DESC";
$stmt_checklists = $db->prepare($query_checklists);
$stmt_checklists->bindParam(":user_id", $user_id);
$stmt_checklists->execute();

$checklists_arr = ["records" => []];

while ($row = $stmt_checklists->fetch(PDO::FETCH_ASSOC)) {
    $checklist_id = $row['id'];
    
    $query_progress = "SELECT COUNT(*) as total_items, SUM(CASE WHEN is_completed = 1 THEN 1 ELSE 0 END) as completed_items FROM items WHERE checklist_id = :checklist_id AND parent_id IS NULL";
    $stmt_progress = $db->prepare($query_progress);
    $stmt_progress->bindParam(":checklist_id", $checklist_id);
    $stmt_progress->execute();
    $progress_data = $stmt_progress->fetch(PDO::FETCH_ASSOC);
    
    $total_items = (int)$progress_data['total_items'];
    $completed_items = (int)$progress_data['completed_items'];
    
    $completion_percentage = ($total_items > 0) ? round(($completed_items / $total_items) * 100) : 0;
    
    $checklists_arr["records"][] = [
        "id" => $row['id'],
        "title" => $row['title'],
        "completion_percentage" => $completion_percentage
    ];
}

http_response_code(200);
echo json_encode($checklists_arr);
?>