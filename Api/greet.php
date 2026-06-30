<?php

session_start();

header("Content-Type: application/json");

$name = "";

if(isset($_GET['name']))
{
    $name = trim($_GET['name']);
}

if($name=="")
{
    $name="Guest";
}

$_SESSION['username']=$name;

$response = [

"name"=>$name,

"message"=>"Welcome ".$name."! Hope you have a great day.",

"time"=>date("h:i:s A")

];

echo json_encode($response);

?>