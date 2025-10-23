<?php
include "Sigin.html";

$con= new PDO("mysql:host=localhost;dbname=MyProject","root","");


if(isset($_POST['add']))
{
    $name=$_POST['name'];
    $email=$_POST['email'];
    $password=$_POST['password'];
    $cpassword=$_POST['cpassword'];
    $sql=$con->query("select email,password from users where email='$email' and password='$password'");

    $row=$sql->fetch(PDO::FETCH_ASSOC);
    if(preg_match("/^[a-zA-Zأ-ي\s]+$/u",$name))
    {
        if(preg_match("/^(?=.*[A-Za-z])(?=.*\d)(?=.*[\W_])[A-Za-z\d\W_]{8,}$/",$password))
        {
            if($password==$cpassword)
            {
                if(!$row>0)
                {
    $sql=$con->prepare("insert into users(name,email,password) values(:n,:e,:p)");
    $sql->bindparam(":n",$name,PDO::PARAM_STR);
    $sql->bindparam(":e",$email,PDO::PARAM_STR);
    $sql->bindparam(":p",$password);

    $sql->execute();
    echo '<script>alert("تم اضاقت مستخدم جديد بنجاح")</script> ' ;
    //header("location:success.php");
    header("location:AddUser.php");
                }
                else
                {
                    echo '<script>alert("هذا الحساب موجود من قبل")</script> ' ;
                }
            }
            else
            {
                echo '<script>alert("كلمة السر لاولي لاتساوي كلمة السر الثانية")</script> ' ;
            }
        }
        else
        {
            echo '<script>alert("يجب ان تحتوي كلمة المرور علي حرف واحد ورقم واحد ولايقل عن 8 خانات")</script> ' ;
        }
    }
    else
    
    {
    
        echo '<script>alert("يرجاء ادخال حروف فقط في الاسم")</script> ' ;
    }
    

}