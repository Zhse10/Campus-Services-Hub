<?php include 'db.php'; ?>

<?php
$q = $_GET['q'];

$stmt = $conn->prepare("SELECT * FROM services WHERE title LIKE ?");
$search = "%$q%";
$stmt->bind_param("s",$search);
$stmt->execute();
$res = $stmt->get_result();

if($res->num_rows == 0){
    echo "<p class='text-muted'>No results found</p>";
}

while($row = $res->fetch_assoc()){
?>

<div class="card mt-2">
    <div class="card-body">
        <h5><?= htmlspecialchars($row['title']) ?></h5>
        <p><?= htmlspecialchars($row['description']) ?></p>
        <p><strong>RM <?= $row['price'] ?></strong></p>
    </div>
</div>

<?php } ?>