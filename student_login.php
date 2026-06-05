<?PHP
session_start();

if ($_SERVER["REQUEST_METHOD"]=="POST"){



        $student_name = $_POST['student_name'];
    $admn_no = $_POST['admn_no'];

  
    $_SESSION['student_name'] = $student_name;
$_SESSION['admn_no'] = $admn_no;

header("Location: feedback.php");
exit();
}
?>

    


<!DOCTYPE html>
<html lang="eng">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<title>SCHOOL FEEDBACK SYSTEM
</title>
    
      <style>
        body {
          background-color: aqua;
          border:3px solid white;
          
        border-radius:50px;
          font-size:20px;
          text-align:center;
          margin:50px;
        }


        button {
          width:100px;
          height:40px;
background-color:aqua;
font-size: 20px;
        }

     form {

         padding:20px;   
        background-color:aqua;
        
        }
      </style>

   <body>    
   



<h1 style="color: blue; font-size: 50px;background-color: aqua;">Student login</h1>
<a href="homepage.php" class="student-login">Home</a>



    <form action ="student_login.php"method="POST">

<label for="name">student name</label>
<input type="text" name="student_name" placeholder="Enter your name" required><br><br>

<label for="admn no" >admn no</label>
<input type ="admn no"name="admn_no" placeholder="Enter your admn no"  required><br><br>

<button type="submit">login</button>


 </form>
   
   </body>
</html>