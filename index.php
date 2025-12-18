<?php
require_once 'Auth.php';
$auth = new Auth();
$error = "";

if (isset($_POST['login'])) {
    $error = $auth->login($_POST['username'], $_POST['password']);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login Multi Level</title>
</head>
<body>
    <h2>Login System</h2>
    <?php if($error) echo "<p style='color:red'>$error</p>"; ?>
    
    <form method="POST" action="">
        <label>Username:</label><br>
        <input type="text" name="username" required><br><br>
        
        <label>Password:</label><br>
        <input type="password" name="password" required><br><br>
        
        <button type="submit" name="login">Login</button>
    </form>
</body>
</html>