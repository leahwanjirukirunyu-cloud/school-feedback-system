<?php

/**
 * Starts a new session or resumes the existing session.
 *
 * This function must be called before any output is sent to the browser.
 * It enables the use of session variables to store user information across multiple pages.
 */
session_start();

$conn=new mysqli("localhost","root","","school_feedback");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);

    

}
$error="";



if($_SERVER["REQUEST_METHOD"]=="POST"){
    

$username=trim($_POST["username"]);
$password=trim($_POST["password"]);

$stmt = $conn->prepare("SELECT * FROM admin WHERE username=?");
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();
$admin = $result->fetch_assoc();

if($admin){
    // Check password against hash
    if(password_verify($password, $admin['password'])){
        $_SESSION['admin'] = $username;
        header("Location:admin_dashboard.php");
        exit();
    } else {
        $error = "Invalid username or password";
    }
} else {
    $error = "Invalid username or password";
}
}


?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
</head>
<title>SCHOOL FEEDBACK SYSTEM
</title>
    
      <style>
        body {
          background-color:aqua;
          border:3px solid white;
        
          border-radius:50px;
          font-size:20px;
          text-align:center;
          margin:50px;
        }


        button {
          width: 100px;
          height: 40px;
background-color:aqua;
font-size: 20px;
        }
         form{
            
        padding: 20px;
        background-color:aqua;
        }
      </style>

   <body>    
 
<h1 style="color: blue; font-size: 50px;background-color: aqua;">ADMIN LOGIN</h1>
<a href="index.php" class="student-login">Home</a>



<?php
if($error){
    echo "<p style='color:red;'>$error</p>";
}
?>

    <form method="POST"action="admin_login.php">
    
<label for="username">username</label>
<input type="text" name="username" placeholder="Enter your username" required><br><br>

<label for="password">password</label>
<input type ="password" name="password" placeholder="Enter your  password" required><br><br>

<button type="submit">login</button><br><br>


 </form>
   </body>
</html>