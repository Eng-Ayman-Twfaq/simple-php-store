<?php

session_start();

if (isset($_COOKIE['Login'])) {
    
    header("Location:../index/index.php");
    exit();
}

if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add']))
{
  
    $remember = isset($_POST['Remember']);
    
    $con=new PDO("mysql:host=localhost;dbname=MyProject","root","");
    $email=$_POST['email'];
    $password=$_POST['password'];

    $sql=$con->query("select email,password from users where email='$email' and password='$password'");

    $row=$sql->fetch(PDO::FETCH_ASSOC);
    
    if($row >0)
    {
        if ($remember) {
            setcookie("Login", $email, time() + (86400 * 30), "/");
        }
        // header("Location:AddUser.php");
        header("Location:../index/index.php");
    }
    else
    {
        header("Location:success.php");
    }
}
$email = isset($_COOKIE['Login']) ? $_COOKIE['Login'] : "";
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width,initial-scale=1.0">
        <title>Login</title>
        <link rel='icon' type="image/x-icon" href="../index/image/Explore-PC-_2_.ico">
        <style>
            *{
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'poppins', sans-serif;
   
}
body {
    background-color: #ffffff;
    background-color: #09B0EA;
}

section{
    display: flex;
    justify-content: center;
    align-items: center;
    width: 100%;
    height: 100%;
    background: url('../index/image/bg.jpg ') no-repeat;
    background-size:center;
    background-position: center ;
    
    
    animation: animateBg 3s linear infinite;
   
}
@keyframes animateBg{
    100%{
        filter:hue-rotate(360deg);
    }
}

section {
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
    background-color: #ffffff;
}
.login-box{
    position: relative;
    width: 400px;
    height: 450px;
    background-color: transparent ;
    border: 2px solid rgba(255,255,255,.5);
    border-radius: 20px;
    display: flex;
    justify-content: center;
    align-items: center;
    backdrop-filter: blur(15px);
}
h2{
    font-size: 2em;
    color:#fff;
    text-align: center;
}
.input-box
{
    position: relative;
    width: 310px;
    margin: 30px 0;
    border-bottom: 2px solid #fff;
}
.input-box label {
    position: absolute;
    top:50%;
    left: 5px;
    transform: translateY(-50%);
    font-size: 1em;
    color:#fff;
    pointer-events: none;
    transition: .5s;
}
.input-box input:focus~label,
.input-box input:valid~label{
    top: -5px;
}
.input-box input {
    width: 100%;
    height: 50px;
    background: transparent;
    border: none;
    outline: none;
    font-size: 1em;
    color:#fff;
    padding: 0 35px 0 5px;
}
.input-box .icon{
    position: absolute;
    right: 8px;
    color:#fff;
    font-size: 1.2em;
    line-height: 57px;
}
.remember-forgot{
    margin: -15px 0 15px;
    font-size: .9em;
    color:#fff;
    display: flex;
    justify-content: space-between;
}
.remember-forgot label input{
    margin-right: 3px;
}
.remember-forgot a{
    color: #fff;
    text-decoration: underline;
}
.remember-forgot a:hover{
    text-decoration: underline;
}
button{
    width: 100%;
    height: 40px;
    background-color: #fff;
    border: none;
    outline:none;
    border-radius: 40px;
    cursor: pointer;
    font-size: 1em;
    color: #000;
    font-weight: 500;
}
.register-link{
    font-size: .9em;
    color: #fff;
    text-align: center;
    margin: 25px 0 10px;
}
.register-link p a{
    color: #fff;
    text-decoration: none;
    font-weight: 600;
}
.register-link p a:hover{
    text-decoration: underline;
}

@media (max-width: 360px) {
    .login-box{
        width: 100%;
        height: 100vh;
        border: none;
        border-radius: 0;
    }
    .input-box{
        width: 290px;
    }
}

        </style>
    </head>
    <body>
       <!-- <ul>
            <li><a href="#" ></a><img src="../index/image/house-6-fill.svg" alt="Explore PC"></li>
            <li><a  href="../index/index.html"> Home </a></li>
            <li><a href="Program/Program.html"> About</a></li>
            <li><a href="KailLinx/index.html"> Progrmming </a></li>
            <li><a class="active" href="Login/login.html"> Login</a></li>
        </ul> -->




       <section>
    <div class="login-box">
        <form action="" method="post" name="">
            <h2>Login</h2>
            <div class="input-box">
                <span class="icon"><ion-icon name="mail"></ion-icon></span>
                <input type="email" required name="email" value="<?php echo htmlspecialchars($email); ?>">
                <label>Email</label>
            </div>

            <div class="input-box">
                <span class="icon"><ion-icon name="lock-closed"></ion-icon></span>
                <input type="password" required name="password">
                <label>Password</label>
            </div>

            <div class="remember-forgot">
                <label><input type="checkbox" name="Remember" <?php if ($email) echo 'checked'; ?>>Remember me</label>
                <a href="../Forgot/forgot.php">Forgot Password?</a>
            </div>
            <button type="submit" name="add">Login</button>
            <div class="register-link">
                <p>Don`t have an account?<a href="../Sigin/AddUser.php">
                    Register
                </a></p>
            </div>
        </form>

    </div>
</section>
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
<script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
    </body>
</html>