<?php
session_start();

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    echo "username yang di masukkan: " . $username;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Keuanganku</title>
</head>
<body>
    <h1>Login Keuanganku</h1>
    <form action=""method="POST">
    <label>Username</label>
    <input type="text" name="Username" >
    <br><br>
    <label>Password</label>
    <input type="password"name="password">
    <br><br>
    <button type="sumbit">Login</button>
    </form>
    
</body>
</html>