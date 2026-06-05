<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
session_start();


if(!isset($_SESSION['student_name'],$_SESSION['admn_no'])){
    header("location:student_login.php");
    exit();

}


    
$conn = new mysqli("localhost","root","","school_feedback");
if($conn->connect_error){
    die("Connection failed: " .$conn->connect_error);
}



if ($_SERVER["REQUEST_METHOD"]=="POST"){
    $student_name = $_SESSION['student_name'];
    $admn_no =$_SESSION['admn_no'];

    
$year_of_study=$_POST['year_of_study'];
    $lecturer_name=$_POST['lecturer_name'];
    $unit_name=$_POST['unit_name'];
    $q1=$_POST['q1'];
    $q2=$_POST['q2'];
    $q3=$_POST['q3'];
    $comments=$_POST['comments'];

    $stmt=$conn->prepare("INSERT INTO feedback(student_name,admn_no,year_of_study,lecturer_name,unit_name,q1,q2,q3,comments)
VALUES (?,?,?,?,?,?,?,?,?)");
    $stmt->bind_param("sssssssss",$student_name,$admn_no,$year_of_study,$lecturer_name,$unit_name,$q1,$q2,$q3,$comments);

    
           if($stmt->execute()){
                $stmt->close();
    $conn->close();

                header("Location: thank_you.php"); // redirect to suc
        exit();
    }  else {
        echo "Error: ". $stmt->error;

      $stmt->close();
    $conn->close();
    exit();

    }
  
    


}
?>

    


<!DOCTYPE html>
<html>
<head>
    
    <title>SCHOOL FEEDBACK SYSTEM</title>
    

    <style>
        body{
            background-color:aqua;
        }
        .form-container{
            width: 600px;
            margin: 50px auto;
            background-color: white;
            border-radius: 50px;
            padding: 20px;
            box-shadow: 0 0 15px rgba(0 ,0 ,255, 0.2);
}



    </style>
</head>
<body>
    <div class="form-container">
<h2>feedback form</h2>
<a href="index.php" class="student-login">Home</a>


    <form action ="feedback.php" method="POST">

        <label>Year of study:</label><br><br>
    <input type="text" name="year_of_study" placeholder="Enter year of study"required><br><br>



    <label>Lecturer name:</label><br><br>
    <input type="text" name="lecturer_name" placeholder="Enter lecturers name"required><br><br>

    <label>unit name :</label><br><br>
    <input type="text" name="unit_name"placeholder="enter unit name "required><br><br>

<!--q1-->
<label>Do they teach well?</label><br><br>

<input type="radio" name="q1" value="yes" required>yes
<input type="radio" name="q1" value="no" required>no<br><br>


<!--q2-->
<label>Are they punctual with time to attend lecturers?</label><br><br>


<input type="radio" name="q2" value="yes" required>yes
<input type="radio" name="q2" value="no" required>no<br><br>


<!--q3-->
<label>Are they available for consultatyion?</label><br><br>

<input type="radio" name="q3" value="yes" required>yes
<input type="radio" name="q3" value="no" required>no<br><br>


<!--compulsory: add  comment where you think improvement is required-->
<label>comments(compulsory):</label><br>
<textarea name="comments" rows="3" style="width:100%"placeholder="enter your comments here----"
required></textarea><br>

<button type="submit"name="submit">SUBMIT FEEDBACK</button>
<a href="index.php" class="student-login">Home</a>







</form>
 </div>   
      <footer>
        Contact Us: +254 754615630 ......... education is light
    </footer>

    
</body>
</html>


