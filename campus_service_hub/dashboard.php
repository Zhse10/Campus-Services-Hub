<?php include 'db.php'; ?>
<?php include 'header.php'; ?>
<?php checkLogin(); ?>

<h2>Dashboard</h2>
<a href="add_service.php" class="btn btn-primary">Add Service</a>

<hr>

<?php
$limit=5;
$page=isset($_GET['page'])?$_GET['page']:1;
$start=($page-1)*$limit;

if(isAdmin()){
$res=$conn->query("SELECT services.*,users.username FROM services 
JOIN users ON services.user_id=users.id LIMIT $start,$limit");
$total=$conn->query("SELECT COUNT(*) as c FROM services")->fetch_assoc()['c'];
}else{
$uid=$_SESSION['user']['id'];
$res=$conn->query("SELECT * FROM services WHERE user_id=$uid LIMIT $start,$limit");
$total=$conn->query("SELECT COUNT(*) as c FROM services WHERE user_id=$uid")->fetch_assoc()['c'];
}

while($row=$res->fetch_assoc()):
?>

<div class="card mb-3 shadow-sm">
<div class="card-body">
<h5><?= htmlspecialchars($row['title']) ?></h5>

<p><?= htmlspecialchars($row['description']) ?></p>

<p><strong>Price:</strong> RM <?= $row['price'] ?></p>

<img src="uploads/<?= $row['image'] ?>" width="120" class="mb-2">

<br>

<a href="edit_service.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
<a href="delete_service.php?id=<?= $row['id'] ?>" class="btn btn-danger btn-sm">Delete</a>

</div>
</div>

<?php endwhile; ?>

<?php
$pages=ceil($total/$limit);
echo "<ul class='pagination'>";
for($i=1;$i<=$pages;$i++){
echo "<li class='page-item'><a class='page-link' href='?page=$i'>$i</a></li>";
}
echo "</ul>";
?>

<?php include 'footer.php'; ?>