<?php

SESSION_start();
echo "<pre>";

$TITLE = $_REQUEST ['TITLE'];
$DESCRIPTION = $_REQUEST ['DESCRIPTION'];
$DATE = $_REQUEST ['DATE'];
$min_number = 5;
$max_num = 10;
$today = strtotime('today') ;
$user_date= strtotime('date');

$errors = [];

if(empty($TITLE) && strlen($title)<$min_number){
     $errors['title_error'] = "title is incomplete";
} 

if(empty($DESCRIPTION) && strlen($DESCRIPTION)< $min_number){
     $errors["description_error"]="more detail";
} 

if(!empty($date) && $user_date < ($today)){
  $errors['date_error']= "enter present or future date";
}


if(count($errors) > 0){
    $_SESSION["from_errors"] = $errors;
    $_SESSION["unsend_data"] = $_REQUEST;
    header("location: ../todo.php");
} else{
    include_once"../database/env.php";
    $query="INSERT INTO `informations`(`title`, `description`, `date`) VALUES ('$TITLE','$DESCRIPTION','$DATE')";
    $res = mysqli_query ($conn, $query);
}

if($res){
  $_SESSION['popup']=[
    'type' => 'success',
     'mes' => 'successfully sign in',
  ];
  header("location: ../index.php");
}else{
  $_SESSION ['popup'] = [
    'type' => 'failed',
    'mes' => 'try again',
  ];
  header("location: ../todo.php");
}

