<?php
session_start();
include 'includes/db.php';
$message = '';

if(isset($_POST['login'])){
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT id,password,name FROM users WHERE email=?");
    $stmt->bind_param("s",$email);
    $stmt->execute();
    $res = $stmt->get_result();

    if($res->num_rows == 1){
        $user = $res->fetch_assoc();
        if(password_verify($password, $user['password'])){
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            header("Location: index.php");
            exit;
        } else {
            $message = "Incorrect password.";
        }
    } else {
        $message = "Email not registered.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>User Login</title>
<link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

<div class="form-container">

<h2>Login</h2>

<?php if($message) echo "<p style='color:red;'>$message</p>"; ?>

<form method="POST">

<input type="email" name="email" placeholder="Email" required>

<input type="password" name="password" placeholder="Password" required>

<button type="submit" name="login">Login</button>

</form>

<p>Don't have an account? <a href="register.php">Register here</a></p>

</div>

</body>
</html>