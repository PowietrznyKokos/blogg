<?php
$db = mysqli_connect("localhost", "root", "", "blogg");


if (isset($_POST['zapisz'])) {
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $email = $_POST['email'];

    mysqli_query($db, "INSERT INTO uzytkownicy (username, password, email) VALUES ('$username', '$password', '$email')");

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
            <h1>Rejestracja</h1>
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