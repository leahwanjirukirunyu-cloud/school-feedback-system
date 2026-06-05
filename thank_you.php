<?php
session_start();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Thank You</title>
    <style>
        body{
            background-color: aqua;
            font-family: Arial;
            text-align: center;
            margin-top: 100px;
        }
        .box{
            background-color: blue;
            color: white;
            width: 400px;
            margin: auto;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0,0,255,0.3);
        }
        a{
            color: yellow;
            text-decoration: none;
            font-weight: bold;
        }
    </style>
</head>
<body>

<div class="box">
    <h2>Thank You!</h2><a href="index.php" class="student-login">Home</a>


    <p>Your feedback has been submitted successfully.</p>

    <br>
    <a href="feedback.php">Submit Another Feedback</a>
    <br><br>
    

    <a href="logout.php">Logout</a>
</div>



 
</body>
</html>