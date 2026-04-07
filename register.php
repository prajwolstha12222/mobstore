<?php
include 'includes/db.php';
$message = '';

if(isset($_POST['register'])){
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $stmt = $conn->prepare("SELECT id FROM users WHERE email=?");
    $stmt->bind_param("s",$email);
    $stmt->execute();
    $res = $stmt->get_result();

    if($res->num_rows > 0){
        $message = "Email already registered.";
    } else {
        $stmt = $conn->prepare("INSERT INTO users(name,email,password) VALUES(?,?,?)");
        $stmt->bind_param("sss",$name,$email,$password);
        $stmt->execute();
        $message = "Registration successful. You can login now.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>

<title>User Register</title>
<link rel="stylesheet" href="assets/css/style.css">

</head>

<body>

<div class="form-container">

<h2>Register</h2>

<?php if($message) echo "<p style='color:red;'>$message</p>"; ?>

<form method="POST">

<input type="text" name="name" placeholder="Full Name" required>

<input type="email" name="email" placeholder="Email" required>

<input type="password" name="password" placeholder="Password" required>

<button type="submit" name="register">Register</button>

</form>

<p>Already have an account? <a href="login.php">Login here</a></p>

</div>

</body>
</html>