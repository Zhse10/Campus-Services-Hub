<?php include 'db.php'; ?>
<?php include 'header.php'; ?>
<?php checkLogin(); ?>

<?php
$id=$_GET['id'];
$uid=$_SESSION['user']['id'];

if(isAdmin()){
$stmt=$conn->prepare("SELECT * FROM services WHERE id=?");
$stmt->bind_param("i",$id);
}else{
$stmt=$conn->prepare("SELECT * FROM services WHERE id=? AND user_id=?");
$stmt->bind_param("ii",$id,$uid);
}

$stmt->execute();
$data=$stmt->get_result()->fetch_assoc();
?>

<form method="POST" enctype="multipart/form-data">
<input type="text" name="title" value="<?= $data['title'] ?>" class="form-control"><br>
<textarea name="description" class="form-control"><?= $data['description'] ?></textarea><br>
<input type="number" name="price" value="<?= $data['price'] ?>" class="form-control"><br>
<input type="file" name="image"><br><br>

<button name="update" class="btn btn-warning">Update</button>
</form>

<?php
if(isset($_POST['update'])){
$title=sanitize($_POST['title']);
$desc=sanitize($_POST['description']);
$price=$_POST['price'];

if(!empty($_FILES['image']['name'])){
$ext=strtolower(pathinfo($_FILES['image']['name'],PATHINFO_EXTENSION));
$newName=uniqid("IMG_",true).".".$ext;

move_uploaded_file($_FILES['image']['tmp_name'],"uploads/".$newName);

$stmt=$conn->prepare("UPDATE services SET title=?,description=?,price=?,image=? WHERE id=?");
$stmt->bind_param("ssdsi",$title,$desc,$price,$newName,$id);
}else{
$stmt=$conn->prepare("UPDATE services SET title=?,description=?,price=? WHERE id=?");
$stmt->bind_param("ssdi",$title,$desc,$price,$id);
}

$stmt->execute();
setMessage("Updated");
redirect("dashboard.php");
}
?>

<?php include 'footer.php'; ?>