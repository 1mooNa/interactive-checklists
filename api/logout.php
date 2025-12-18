<?php
session_start();
session_unset();
session_destroy();

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Credentials: true");

http_response_code(200);
echo json_encode(["message" => "Выход выполнен успешно."]);
?>