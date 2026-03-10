<?php

require_once __DIR__.'/../app/services/KakaoService.php';

$file=__DIR__.'/../queue.json';

if(!file_exists($file)) exit;

$queue=json_decode(file_get_contents($file),true);

$service=new KakaoService();

foreach($queue as $job){

$service->send($job['phone'],$job['message']);

}

file_put_contents($file,json_encode([]));