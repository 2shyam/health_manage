<?php


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Log In</title>
    <style>
        .login{
            position:fixed;
            top:35%;
            left:35%;
            display:flex;
            justify-content: center;
            align-items: center;
            background-color: red;
            padding:3px;
        }
    </style>
</head>
<body>
    <div class="login">
       <form action="login.php" method="post">
            <input type="email" name="email" placeholder="Enter Your Email" required>
            <input type="password" name="password" placeholder="Enter Password" required>
            <input type="submit" name="submit" value="LogIn">
            <p>Don't Register Yet! <a href="register.php">Sign Up</a> </p>

        </form>

    </div>
    
</body>
</html>