<?php
session_start();
$db = mysqli_connect("localhost", "root", "", "blogg");

if (isset($_POST['zapisz'])) {
    $username = mysqli_real_escape_string($db, $_POST['username']);
    $password = $_POST['password'];

    $result = mysqli_query($db, "SELECT * FROM uzytkownik WHERE username='$username'");
    
    if (mysqli_num_rows($result) == 1) {
        $user = mysqli_fetch_assoc($result);
        
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            
            header("Location: index.html");
            exit();
        } else {
            $error = "Błędne hasło!";
        }
    } else {
        $error = "Nie ma takiego użytkownika!";
    }
}
?>




<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1><a href="index.html">B.L.O.gg</a></h1>
        <a href="logowanie.php">Logowanie</a>
        <a href="rejestracja.php">Rejestracja</a>
    </header>
    <main>
        <form action="" method="post">
            <h1>Logowanie</h1>
            <label>Username</label>
            <input type="text" name="username" required>
            <label>Password</label>
            <input type="password" name="password" required>
            <label>E-mail</label>
            <input type="email" name="email" required>
            <button type="submit" name="zapisz">Submit</button>
        </form>
    </main>
</body>
</html>