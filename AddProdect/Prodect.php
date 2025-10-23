<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AYMAN</title>
    <link rel="stylesheet" href="../index/style.css">
    <link rel='icon' type="image/x-icon" href="image/Explore-PC-_2_.ico">

    <style>
        section{
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 80vh; 
            text-align: center;
        }

        form {
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        label {
            margin: 10px 0 5px;
            font-size: 150%;
            
        }

        input {
            width: 100%;
            height:25px;
            font-size:150%;
            padding: 8px;
            margin-bottom: 15px;
            border-radius: 20px;
            border: 1px solid #ccc;
        }

        button {
            width: 50%;
            font-size:100%;
            padding: 10px 15px;
            background-color: #4CAF50;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        button:hover {
            background-color: #45a049;
        }

        .add {
            width: 400px;
            height: auto; 
            background-color: #09B0EA;
            padding: 20px; 
            border-radius: 20px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.2); 
        }


       
    </style>
</head>
<body>
    <ul>
        <li><a href="#"><img src="../index/image/house-6-fill.svg" alt="Explore PC"></a></li>
        <li><a href="../index/index.php">Home</a></li>
        <li><a class="active" href="">Product</a></li>
        <li><a href="../Program/Program.html">Programmer</a></li>
        <li><a href="../Login/Login.php">Login</a></li>
    </ul>
    <section>
        <div class="add">
            <h1>إضافة منتج جديد</h1>
            <form  method="post" enctype="multipart/form-data">
                <label for="product_name">اسم المنتج</label>
                <input type="text" name="name" required>

                <label for="product_type">وصف المنتج</label>
                <input type="text" name="product_type" required>

                <label for="price">السعر</label>
                <input type="number" name="price" step="0.01" required>

                <label for="image">صورة المنتج</label>
                <input type="file" name="image" required>

                <label for="seller_name">اسم التاجر</label>
                <input type="text" name="seller_name" required>
                
                <button type="submit" name="send">إضافة المنتج</button>
            </form>
        </div>
    </section>
</body>
</html>

<?php

$con=new PDO("mysql:host=localhost;dbname=MyProject","root","");

if(isset($_POST['send']))
{
    $image=$_FILES['image'];
    $photo=$image['name'];

    $name=$_POST['name'];
    $type=$_POST['product_type'];
    $price=$_POST['price'];
    $seller=$_POST['seller_name'];
    

    $oldpath=$image['tmp_name'];
    $newpath="images/".$photo;

    move_uploaded_file($oldpath,$newpath);
    //$imageInfo=$_POST['imgname'];
    $sqal=$con->query("insert into product(name,type,price,image,seller) values('$name','$type','$price','$photo','$seller')");
    
        
    
    
    header("location:success.php");
}
?>
