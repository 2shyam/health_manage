<?php

    include "db.php";
    session_start();
    if(isset($_POST['submit'])){
        $email=$_POST['email'];
        $password=$_POST['password'];

        $sql = "select * from user where email= '$email' ";
        $result=mysqli_query($conn,$sql);
        if($result->num_rows>0){
            $row = mysqli_fetch_assoc($result);
            if($row['password']==$password){
                $_SESSION['user_id'] = $row['id'];
                $_SESSION['user_name'] = $row['name'];
                $_SESSION['user_role'] = $row['role'];
                if($_SESSION['user_role']=="admin"){
                    header("Location: admin/dashboard.php");

                }
                else{
                    echo "dashboard for user";
                }


            }
            else{
                echo "wrong password";
            }
            

        }
        else{
            echo "please go for Sign Up";
        }


    }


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
            background-color: darkgray;
            padding:3px;
        }
        .login input{
            display:block;
            padding:10px;
            border-radius:15px 50px;
            border-bottom: 2px solid darkblue;
            margin-top:10px;
            margin-bottom:5px;
        }
        .button{
            border: 2px solid solid darkblue;
            background-color: darkorange;
            width:100%;
        }
    </style>
</head>
<body>
    <div class="login">
       <form action="login.php" method="post">
            <input type="email" name="email" placeholder="Enter Your Email" required>
            <input type="password" name="password" placeholder="Enter Password" required>
            <input class="button" type="submit" name="submit" value="LogIn">
            <p>Don't Register Yet! <a href="register.php">Sign Up</a> </p>

        </form>

    </div>
    
</body>
</html>