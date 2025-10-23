<head>

    <style>
        
        section{
            font-family: Arial, sans-serif;
            margin: 10px;
            padding: 10px;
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

        .e{
            width: 100%;
            height:25px;
            font-size:150%;
            padding: 8px;
            margin-bottom: 15px;
            border-radius: 20px;
            border: 1px solid #ccc;
        }


        .b {
            width: 50%;
            font-size:100%;
            padding: 10px 15px;
            background-color: #4CAF50;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        .b:hover {
            background-color: #45a049;
        }

        .formm {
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
    <section>
    <div class="formm">
    <h1>إنشاء كلمة سر جديدة</h1>
    <form action="" method="post">
        <label >ادخل كلمة السر الجديدة <br>
            <input class="e" type="text" name="email" >
        </label><br>
        <input class="b" type="submit" name="send" value="موافق">
    </form>
    </div>
    </section