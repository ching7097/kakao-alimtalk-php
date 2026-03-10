<?php

require_once __DIR__."/../app/Controllers/KakaoController.php";

$phone = $_POST["phone"] ?? "";
$message = $_POST["message"] ?? "";

$controller = new KakaoController();

$result = $controller->pushQueue($phone,$message);

echo json_encode($result);