<?php
session_start();
include "indexPages.php";

//checks the source so the context can be set aka login, register or forgot password
$pass="password";
if($_SERVER["REQUEST_METHOD"]==="POST"){
    if(strpos($_SERVER['HTTP_REFERER'], "forgotPass.php")!==false){
        $context="forgot_password";
        $birth_date=$_POST['date']??'';
    }
    elseif(strpos($_SERVER['HTTP_REFERER'], "newUser.php")!==false){
        $context="register";
        $birth_date=$_POST['date']??'';
    }
    elseif(strpos($_SERVER['HTTP_REFERER'], "http://localhost")!==false){
        $context="login";
        $birth_date="01/01/1992";
    }else{
        $birth_date="01/01/1992";
    }
    $formData=["context"=>$context, "username"=>$_POST['email']??'', "$pass"=>$_POST['password']??'', "birth_date"=>$birth_date];
    $jsonString = json_encode($formData);


    //need to convert so that we dont loose data format
    $base64Data = base64_encode(json_encode($formData));

    $pyPath = 'C:/Users/howem/anaconda3/python.exe';
    $scriptPath = __DIR__ . '/commProg.py';
    $cmd= "\"$pyPath\" \"$scriptPath\" " . escapeshellarg($base64Data) . " 2>&1";
    //send the formatted form data to the .py commProg so that it can communicate via ZMQ to the services 
    $reply=shell_exec($cmd);
    if(htmlspecialchars($reply)==="True\n"){

        $_SESSION['isLoggedIn']=true;
        $_SESSION['username']=$_POST['email'] ??'';
        
        header("Location: http://localhost/home.php");
        exit();
    }else{
        $_SESSION['isLoggedIn'] = false;
        $_SESSION['loginFailed']=true;
        header("Location: http://localhost");
        exit();
    }
}
?>