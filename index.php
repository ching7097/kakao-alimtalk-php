<?php

require_once __DIR__."/app/templates/welcome.php";
require_once __DIR__."/app/Controllers/KakaoController.php";

$name="홍길동";

$message=welcome_template($name);

$controller=new KakaoController();

$result=$controller->pushQueue("01012345678",$message);

echo "QUEUE 등록 완료\n";

print_r($result);