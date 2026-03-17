<?php

session_start();

$user_id = $_POST['user_id'] ?? 0;

if(!$user_id){
    echo json_encode(["message"=>"User not logged in"]);
    exit;
}

$choices = [];
$alreadyVoted = 0;
$successVote = 0;

foreach($_POST as $key=>$value){

    if(strpos($key,'choice_id_') !== false){
        $choices[] = $value;
    }

}

$totalChoices = count($choices);

if($totalChoices == 0){
    echo json_encode(["message"=>"Please select options"]);
    exit;
}

foreach($choices as $choice_id){

    $data = [
        "choice_id"=>$choice_id,
        "user_id"=>$user_id
    ];

    $ch = curl_init();

    curl_setopt($ch,CURLOPT_URL,"http://127.0.0.1:8001/api/vote/");
    curl_setopt($ch,CURLOPT_POST,true);
    curl_setopt($ch,CURLOPT_POSTFIELDS,http_build_query($data));
    curl_setopt($ch,CURLOPT_RETURNTRANSFER,true);

    $response = curl_exec($ch);

    curl_close($ch);

    $result = json_decode($response,true);

    $msg = $result['message'] ?? $result['error'] ?? '';

    if($msg == "Already voted"){
        $alreadyVoted++;
    }

    if($msg == "Vote submitted successfully"){
        $successVote++;
    }

}

if($alreadyVoted == $totalChoices){

    $message = "You already voted for all questions";

}elseif($successVote > 0){

    $message = "Vote submitted successfully";

}else{

    $message = "Something went wrong";

}

echo json_encode(["message"=>$message]);