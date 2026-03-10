<?php

class KakaoController{

    private $queueFile;

    public function __construct(){

        $this->queueFile = __DIR__."/../../queue.json";

    }

    public function pushQueue($phone,$message){

        $queue=[];

        if(file_exists($this->queueFile)){
            $queue=json_decode(file_get_contents($this->queueFile),true);
        }

        $queue[]=[

            "phone"=>$phone,
            "message"=>$message,
            "retry"=>0,
            "time"=>time()

        ];

        file_put_contents($this->queueFile,json_encode($queue));

        return ["status"=>"queued"];

    }

}