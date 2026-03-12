<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    //once submitting the form then we will connect to the dataBase
    include '../connect.php';
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    $query = 'select * from users where username=:username';
    $st = $pdo->prepare($query);
    $st->bindParam('username', $username);
    $st->execute();
    //checking if th user exists
    if ($st->rowCount() > 0) {
        if (password_verify( $password,$st->fetch(PDO::FETCH_ASSOC)['password'])) {
            header('Location:../index.php');
        }else{
            echo "<h4>Incorrect password</h4>";
        }
    } else {
        header('Location: ../signup/signup.php');
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
</head>

<body>
    <h1>Login!</h1>
    <div class="container">
        <form action="/login/login.php" method="post">
            <label for="username">Username: </label>
            <input type="text" name="username" required placeholder="username" id="username">
            <label for="password">Password: </label>
            <input type="password" name="password" required placeholder="password" id="password">
            <input type="submit" value="Login">
        </form>
    </div>
</body>

</html>