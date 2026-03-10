<?php

require_once __DIR__."/../app/services/KakaoService.php";

$queueFile = __DIR__."/../queue.json";

if(!file_exists($queueFile)){
    exit;
}

$queue = json_decode(file_get_contents($queueFile),true);

$service = new KakaoService();

$newQueue=[];

foreach($queue as $job){

    $phone=$job["phone"];
    $message=$job["message"];
    $retry=$job["retry"];

    $result=$service->send($phone,$message);

    if(!$result){

        $retry++;

        if($retry < 3){

            $job["retry"]=$retry;
            $newQueue[]=$job;

        }else{

            file_put_contents(
                __DIR__."/../logs/error.log",
                date("Y-m-d H:i:s")." FAIL ".$phone."\n",
                FILE_APPEND
            );

        }

    }

    usleep(200000);

}

file_put_contents($queueFile,json_encode($newQueue));