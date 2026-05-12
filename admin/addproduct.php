<?php
session_start();
if(isset($_SESSION['user_id'])){
    if($_SESSION['user_role'] == "admin"){

    }
    else{
        echo "go for user dashboard";
    }

}
else{
    header("Location: ../index.php");
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        *{
            margin:0;
            padding:0;
            overflow-x: hidden;
        }
        .dashboard_sidebar{
            position:fixed;
            top:0;
            background-color:darkcyan;
            width:200px;
            height:100%;
            

        }
        .dashboard_sidebar ul li{
            list-style:none;
            text-align:center;
            
            
        }
        .dashboard_sidebar ul li a{
            padding:10px;
            display:block;
            text-decoration:none;
            color:white;
        }
        .dashboard_sidebar ul li a:hover{
            background-color:green;
        }
        .dashboard_main{
            position:relative;
            padding:30px;
            left:45%;
            margin-top:10px;
        }
        .dashboard_main input{
            display:block;
            margin:10px;
            padding:20px;
            border-radius:15px 50px;
            border-left:2px solid lightcoral;
            border-right:2px solid lightcoral;
        }
        .dashboard_main select{
            display:inline-block;
            margin:10px;
            padding:20px;
            border-radius:15px 50px;
            border-left:2px solid lightcoral;
            border-right:2px solid lightcoral;
        }
        .dashboard_main textarea{
            display:block;
            margin:10px;
            padding:20px;
            width:30%;
            border-radius:15px 50px;
            border-left:2px solid lightcoral;
            border-right:2px solid lightcoral;

        }
        .button{
            width:15%;
            background-color: green;
            border-radius:15px 50px;
            border-left:2px solid lightcoral;
            border-right:2px solid lightcoral;
        }
    </style>
</head>
<body>
    <div class="dashboard_sidebar">
        <ul>
            <li><a href="addproduct.php">Add Product</a></li>
            <li><a href="">View Order</a></li>
            <li><a href="../logout.php">LogOut</a></li>
        </ul>
    </div>
    <div class="dashboard_main">
            <form action="addproduct.php" methode="post" enctype="multipart/form-data">
                <input type="text" name="name" placeholder="Enter Product name" >
                <textarea name="description" placeholder="enter product description"></textarea>
                <input type="number" name="price" placeholder="enter product price">
                <input type="number" name="stock" placeholder="enter stock number">
                <h2>Upload image here!</h2>
                <input type="file" name="image">
                <select name="">
                    <option value="category_id">category_id</option>
                </select>
                <select nmae="">
                    <option value="category_name">category_name</option>

                </select>
                <input class="button" type="submit" name="submit" value="add product">
    </div>


</body>
</html>