<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    //once submitting the form then we will connect to the dataBase
    include '../connect.php';
    $username=$_POST['username']??'';
    $password=password_hash($_POST['password']??'',PASSWORD_DEFAULT);
    $query = 'select * from users where username=:username';
    $st = $pdo->prepare($query);
    $st->bindParam('username', $username);
    $st->execute();
    //checking if th user already exists
    if($st->rowCount()>0){
        echo "<h4>User already exists.</h4>";
        header('Location: ../login/login.php');
    } else {
        //inserting the user into the database
        $query = 'insert into users(username,password) values(:username,:password)';
        $st=$pdo->prepare($query);
        $st->bindValue(':username', $username);
        $st->bindValue(':password', $password);
        $st->execute();
        echo "<h4>signed up successfully</h4>";
        header('Location: ../login/login.php');
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up</title>
</head>

<body>
    <h1>sign up!</h1>
    <div class="container">
        <form action="/signup/signup.php" method="post">
            <label for="username">Username: </label>
            <input type="text" name="username" required placeholder="username" id="username">
            <label for="password">Password: </label>
            <input type="password" name="password" required placeholder="password" id="password">
            <input type="submit" value="Sign Up">
        </form>
    </div>
</body>

</html>