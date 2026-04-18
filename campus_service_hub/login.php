<?php include 'db.php'; ?>
<?php include 'header.php'; ?>

<h2 class="mb-4">Login</h2>

<form method="POST">

<div class="mb-3">
<label class="form-label">Email Address</label>
<input type="email" name="email" class="form-control" placeholder="Enter your email" required>
</div>

<div class="mb-3">
<label class="form-label">Password</label>
<div class="input-group">
<input type="password" name="password" id="password" class="form-control" placeholder="Enter password" required>
<button type="button" class="btn btn-outline-secondary" onclick="togglePassword()">Show</button>
</div>
</div>

<button name="login" class="btn btn-success w-100">Login</button>

<p class="mt-3 text-center">
Don't have an account? <a href="register.php">Register here</a>
</p>

</form>

<?php
if(isset($_POST['login'])){
    $e = $_POST['email'];
    $p = $_POST['password'];

    if(empty($e) || empty($p)){
        setMessage("All fields are required","danger");
        redirect("login.php");
    }

    $stmt = $conn->prepare("SELECT * FROM users WHERE email=?");
    $stmt->bind_param("s",$e);
    $stmt->execute();
    $res = $stmt->get_result();

    if($res->num_rows > 0){
        $user = $res->fetch_assoc();

        if(password_verify($p,$user['password'])){
            $_SESSION['user'] = $user;
            setMessage("Welcome back, ".$user['username']);
            redirect("dashboard.php");
        }else{
            setMessage("Incorrect password","danger");
        }
    }else{
        setMessage("Account not found","danger");
    }
}
?>

<script>
function togglePassword(){
    let pass = document.getElementById("password");
    pass.type = (pass.type === "password") ? "text" : "password";
}
</script>

<?php include 'footer.php'; ?>