<?php include 'functions.php'; ?>
<!DOCTYPE html>
<html>
<head>
<title>Campus Service Hub</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

<nav class="navbar navbar-dark bg-dark navbar-expand-lg">
<div class="container">

<a class="navbar-brand fw-bold" href="index.php">Campus Service Hub</a>

<button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#menu">
<span class="navbar-toggler-icon"></span>
</button>

<div class="collapse navbar-collapse" id="menu">

<div class="ms-auto">
    <a href="index.php" class="btn btn-secondary me-2">Home</a>
<?php if(isset($_SESSION['user'])): ?>
<a href="dashboard.php" class="btn btn-light me-2">Dashboard</a>
<a href="search.php" class="btn btn-info me-2">Search</a>
<a href="logout.php" class="btn btn-danger">Logout</a>
<?php else: ?>
<a href="login.php" class="btn btn-light me-2">Login</a>
<a href="register.php" class="btn btn-success">Register</a>
<?php endif; ?>
</div>

</div>
</div>
</nav>

<div class="container mt-4">
<?php showMessage(); ?>