<?php
session_start();

function get_user_id_from_session() {
    if (isset($_SESSION['user_id']) && !empty($_SESSION['user_id'])) {
        return $_SESSION['user_id'];
    }

    http_response_code(401);
    echo json_encode(["message" => "Доступ запрещен. Пожалуйста, войдите в систему."]);
    return null;
}
?>