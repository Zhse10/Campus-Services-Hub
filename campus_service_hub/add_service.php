<?php include 'db.php'; ?>
<?php include 'header.php'; ?>
<?php checkLogin(); ?>

<h2 class="mb-4">Add New Service</h2>

<form method="POST" enctype="multipart/form-data">

<div class="mb-3">
<label class="form-label">Service Title</label>
<input type="text" name="title" class="form-control" placeholder="e.g. Laptop Repair" required>
</div>

<div class="mb-3">
<label class="form-label">Description</label>
<textarea name="description" class="form-control" placeholder="Describe your service" required></textarea>
</div>

<div class="mb-3">
<label class="form-label">Price (RM)</label>
<input type="number" name="price" class="form-control" required>
</div>

<div class="mb-3">
<label class="form-label">Upload Image</label>
<input type="file" name="image" class="form-control" required>
<small class="text-muted">JPG/PNG only (Max 2MB)</small>
</div>

<button name="add" class="btn btn-success w-100">Add Service</button>

</form>

<?php
if(isset($_POST['add'])){
$title=sanitize($_POST['title']);
$desc=sanitize($_POST['description']);
$price=$_POST['price'];
$uid=$_SESSION['user']['id'];

if(empty($title)||empty($desc)||empty($price)){
setMessage("All fields required","danger");
redirect("add_service.php");
}

$img=$_FILES['image']['name'];
$tmp=$_FILES['image']['tmp_name'];
$size=$_FILES['image']['size'];
$ext=strtolower(pathinfo($img,PATHINFO_EXTENSION));

$newName=uniqid("IMG_",true).".".$ext;

if(($ext=="jpg"||$ext=="png")&&$size<2000000){
move_uploaded_file($tmp,"uploads/".$newName);

$stmt=$conn->prepare("INSERT INTO services(user_id,title,description,price,image) VALUES(?,?,?,?,?)");
$stmt->bind_param("issds",$uid,$title,$desc,$price,$newName);
$stmt->execute();

setMessage("Service added successfully");
redirect("dashboard.php");

}else{
setMessage("Invalid file","danger");
}
}
?>

<?php include 'footer.php'; ?>