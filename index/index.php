<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>AYMAN</title>
        <link rel="stylesheet" href="style.css">
        <link rel='icon' type="image/x-icon" href="image/Explore-PC-_2_.ico">
    </head>

    <body>
        <ul>
            <li><a href="#" ></a><img src="image/house-6-fill.svg" alt="Explore PC"></li>
            <li><a class="active" href=""> Home </a></li>
            <li><a href="../AddProdect/Prodect.php"> Prodect</a></li>
            <li><a href="../Program/Program.html"> Programmer </a></li>
            <li><a href="../Login/Login.php"> Login</a></li>
        </ul>
        
        <div class="Ex">

<?php
$con=new PDO("mysql:host=localhost;dbname=MyProject","root","");
$sql=$con->query("select name,type,price,image,seller from product");
while ($row=$sql->fetch(PDO::FETCH_ASSOC))
{
   ?>
   
    <div class="container">
    <div class="img-wrapper">
        <img class="A" src="../AddProdect/images/<?php echo $row['image'] ?>" >
    </div>
       <div class="caption"> <?php echo $row['name']."<br>".$row['type']."<br>".$row['price']."<br>".$row['seller']?> 
    </div>
    <BUtton class="b" name="bu">اضافة الي السلة</BUtton>
    </div>
    
    
   
    
<?php 
}
?>
</div>
<div class="AYMAN_V7x">
    @Explore PC 2024


<!--</script>
<script src="Wolcome.js"></script>-->
    </body>
</html>