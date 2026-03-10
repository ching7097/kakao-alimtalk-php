<?php

require_once __DIR__."/../../lib/kakao_send.php";

class KakaoService{

    public function send($phone,$message){

        return kakao_send($phone,$message);

    }

}