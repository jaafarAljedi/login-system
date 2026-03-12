<?php
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    include '../connect.php';
    $username=$_POST['username']??'';
    $password=$_POST['password']??'';
    $query = 'select * from users where username=:username';
    $st = $pdo->prepare($query);
    $st->bindParam('username', $username);  
    $st->execute();
    if($st->rowCount()>0){
        if(password_verify($password,$st->fetch(PDO::FETCH_ASSOC)['password'])){
            $deleteQuery='delete from users where username=:username';
            $st=$pdo->prepare($deleteQuery);
            $st->bindParam('username', $username);
            $st->execute();
            header('Location: ../signup/signup.php');
        }else{
            echo "<h4>Incorrect password</h4>";
        }
    }else{
        echo "<h4>User is incorrect or it does not exist</h4>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Logout</title>
</head>

<body>
    <h1>signout!</h1>
    <div class="container">
        <form action="/signout/signout.php" method="post">
            <label for="username">Username: </label>
            <input type="text" name="username" required placeholder="username" id="username">
            <label for="password">Password: </label>
            <input type="password" name="password" required placeholder="password" id="password">
            <input type="submit" value="sign out">
        </form>
    </div>
</body>

</html>