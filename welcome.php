<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Poth Medura - Book Store</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body{
            margin:0;
            height:100vh;
            font-family: 'Poppins', sans-serif;
        }

        .main-wrapper{
            display:flex;
            height:100vh;
        }

        /* Left Image */
        .left-img{
            flex:1.5;
            background:url("standing-teen-schoolgirl-taking-book-from-backpack.jpg") center/cover no-repeat;
        }

        /* Right Content */
        .right-content{
            flex:;
            background:#f4a742;
            display:flex;
            align-items:center;
            padding:30px;
            clip-path: polygon(100%);
        }

        .content-box{
            max-width:420px;
        }

        .title{
            font-size:66px;
            font-weight:700;
            color:#005f5f;
            letter-spacing:1px;
        }

        .subtitle{
            font-size:30px; 
            font-weight:500;
            margin-bottom:70px;
            margin-left:220px;
            color:#1f1f1f;
        }

        .quote{
            font-size:16px;
            font-style:italic;
            line-height:1.7;
            color:#fff;
            margin-bottom:70px;
        }

        .login-btn{
            background:#eaeaea;
            border:none;
            padding:10px 35px;
            border-radius:20px;
            font-weight:600;
            transition:0.3s;
        }

        .login-btn:hover{
            background:#000;
            color:#fff;
        }

        @media(max-width:768px){
            .main-wrapper{
                flex-direction:column;
            }
            .right-content{
                clip-path:none;
            }
        }
    </style>
</head>

<body>

<div class="main-wrapper">

    <!-- Left Image Section -->
    <div class="left-img"></div>

    <!-- Right Content Section -->
    <div class="right-content">
        <div class="content-box">
            <div class="title">Poth Medura</div>
            <div class="subtitle">Book store</div>

            <div class="quote">
                From timeless classics to modern knowledge,<br>
                our bookstore connects readers with the power of<br>
                words and endless learning.
            </div>
            <!-- singup -->
             <a href="register.php">
                <button class="login-btn">Sing UP</button>
            </a>
            <!-- login -->
            <a href="login.php">
                <button class="login-btn">login</button>
            </a>
        </div>
    </div>

</div>

</body>
</html>
