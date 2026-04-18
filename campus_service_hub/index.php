<?php include 'header.php'; ?>

<div class="text-center">
<h1 class="mb-3">Welcome to Campus Service Hub</h1>
<p class="lead">Buy and offer services within your campus community</p>

<a href="register.php" class="btn btn-success me-2">Get Started</a>
<a href="search.php" class="btn btn-primary">Browse Services</a>
</div>

<hr>

<h3 class="mt-4">Latest Services</h3>

<?php
include 'db.php';
$res = $conn->query("SELECT * FROM services ORDER BY id DESC LIMIT 3");

while($row=$res->fetch_assoc()):
?>

<div class="card mt-3">
<div class="card-body">
<h5><?= htmlspecialchars($row['title']) ?></h5>
<p><?= htmlspecialchars($row['description']) ?></p>
<p>RM <?= $row['price'] ?></p>
</div>
</div>

<?php endwhile; ?>

<?php include 'footer.php'; ?>