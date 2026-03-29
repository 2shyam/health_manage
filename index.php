<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <title>Health_Manage</title>
        <style>
            *{
                margin:0;
                padding:0;
                overflow-x:hidden;

            }
            .main{
                margin-top:100px;
                display:flex;
                justify-content:center;
                flex-wrap:wrap;
                margin-bottom:90px;
                
            }
            .product{
                margin:10px;
                border:2px blue;
                max-width:300px;
                padding:30px;
                text-align:center;
                box-shadow: 0 4px 8px 0;

            }
            .product a{
                display:block;
                text-decoration: none;
                color:black;
                background-color:greenyellow;
                padding:5px;
                margin-top:10px;
                width:100%;

            }
            .product img{
                width:150px;
                height:100px;

            }
            

            .header{
                position: fixed;
                top :0;
                width:100%;
                background-color: gray;
                display:flex;
                justify-content:space-between;
                align-items:center;
                padding:30px;

            }
            .header ul li {
                list-style:none;
            }
            .header a{
                text-decoration:none;
                color:white;
            }
            .header li{
                display: inline-block;
                margin-right:50px;

            }
            .footer{
                display:flex;
                justify-content:center;
                align-items:center;
                background-color:lightblue;
                position:fixed;
                bottom:0;
                padding:20px;
                width:100%;

            }
            .footer p{
                text-align:center;
            }
            @media(max-width:400px){
                .header{
                    display:flex;
                    flex-direction:column;
                }
                .footer{
                    display:flex;
                    flex-direction:column;
                    
                }
            }
        </style>
    </head>
    <body>
        <header class="header">
            <a href="index.php">shop</a>
            <a href="index.php"><img src="" alt=""></a>
            <nav>
                <ul>
                    <li><a href="login.php">login</a></li>
                    <li><a href="register.php">signup</a></li>
                    <li><a href="">dashboard</a></li>
                </ul>
            </nav>
        </header>
        <main class="main">
            <?php for($i=0; $i<15; $i++){
                ?>
            <div class="product">
                <img src="productimg/medicine1.jpg" alt="productimg">
                <h2>product title</h2>
                <p>product description</p>
                <p>product quantity</p>
                <p>product price</p>
                <a href="#">Buy Now</a>
            </div>
            <?php } ?>
        </main>

        <footer class="footer">
            <p>copyright@: my_system</p>
        </footer>                 
    </body>
</html>