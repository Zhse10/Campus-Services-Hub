<?php include 'db.php'; ?>
<?php include 'functions.php'; ?>

checkLogin();

$id=$_GET['id'];
$uid=$_SESSION['user']['id'];

if(isAdmin()){
$stmt=$conn->prepare("DELETE FROM services WHERE id=?");
$stmt->bind_param("i",$id);
}else{
$stmt=$conn->prepare("DELETE FROM services WHERE id=? AND user_id=?");
$stmt->bind_param("ii",$id,$uid);
}

$stmt->execute();

setMessage("Deleted");
redirect("dashboard.php");