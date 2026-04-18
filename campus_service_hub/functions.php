<?php
session_start();

function sanitize($data){
    return htmlspecialchars(trim($data));
}

function redirect($page){
    header("Location: $page");
    exit();
}

function checkLogin(){
    if(!isset($_SESSION['user'])){
        redirect("login.php");
    }
}

function isAdmin(){
    return isset($_SESSION['user']) && $_SESSION['user']['role'] === 'admin';
}

function setMessage($msg,$type="success"){
    $_SESSION['msg']=$msg;
    $_SESSION['type']=$type;
}

function showMessage(){
    if(isset($_SESSION['msg'])){
        echo "<div class='alert alert-".$_SESSION['type']." alert-dismissible fade show'>
        ".$_SESSION['msg']."
        <button class='btn-close' data-bs-dismiss='alert'></button>
        </div>";
        unset($_SESSION['msg']);
        unset($_SESSION['type']);
    }
}
?>