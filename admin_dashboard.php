<?php
session_start();

if(!isset($_SESSION['admin'])){
    header("location:admin_login.php");
    exit();

}
$conn=new mysqli("localhost","root","","school_feedback");

//get all feedback
$sql="SELECT f.student_name,f.admn_no,f.year_of_study,f.lecturer_name,f.unit_name,f.q1,f.q2,f.q3,f.comments,f.submitted_at
FROM feedback f


       ORDER BY f.submitted_at DESC";
      $result=$conn->query($sql);
    // error_reporting(E_ALL);
     //ini_set('display_errors',1);
       
       ?>
       <!DOCTYPE html>
       <html>
        <head>
            <title>admin dashboard-school feedback</title>

            <style>
                body{
                    background-color: aqua;
            }

                table{
                    border-collapse:collapse;
                    width: 100%;
                    margin-top:20px;
                }

                    th,td{
                        border :1px solid blue;
                        padding:8px;
                        text-align: left;
}
                    

                        th{
                            background-color: white;
                        }

                            
                            

                                tr:nth-child(even) {
                               background-color: #f2f2f2;
                            }

                                </style>
                                </head>

                     <body>
                        <h1 style="color: blue; font-size: 50px; text-align: center;">ADMIN DASHBOARD</h1>
                        <a href="index.php" class="student-login">Home</a>


                        <a href="admin_logout.php"  style="
                        float:right;
                        margin-right:20px;
                        background-color:blue;
                        color:white;
                        padding:10px 20px;
                        border-radius:5px;
                        text-decoration:none;">logout</a>
                        
    <!-- View Analysis -->
    <a href="analysis_report.php" style="
    background-color:purple;
    color:white;
    padding:10px 20px;
    text-decoration:none;
    border-radius:5px;
    margin-right:10px;">
    View Analysis
    </a>

   


                        
                        <table>
                    
                
            
                          <tr>
                                <th>student name</th>
                                <th>admn no</th>
                                <th>year of study</th>
                                <th>lecturer name</th>
                                <th>unit name</th>
                                <th>q1</th>
                                <th>q2</th>
                                <th>q3</th>
                                <th>comments</th>
                                <th>submitted at</th>

                            </tr>

                            
                            <?php
                            
                            
                            if($result && $result->num_rows >0){

                             while($row=$result->fetch_assoc()){
                                    echo "<tr>";
                                    echo "<td>".$row['student_name']."</td>";
                                    echo "<td>".$row['admn_no']."</td>";
                                    echo "<td>".$row['year_of_study']."</td>";
                                    echo "<td>".$row['lecturer_name']."</td>";
                                    echo "<td>".$row['unit_name']."</td>";
                                    echo "<td>".$row['q1']."</td>";
                                    echo "<td>".$row['q2']."</td>";
                                    echo "<td>".$row['q3']."</td>";
                                    echo "<td>".$row['comments']."</td>";
                                    echo "<td>".$row['submitted_at']."</td>";
                                    echo "</tr>";

                                }
                            }else{
                                echo "<tr><td colspan='10'>No feedback found.</td></tr>";

                            }
                            ?>
                        </table>
                             <footer>
        Contact Us: +254 754615630 ......... education is light
    </footer>

                        </body>
                        </html>
                    

                


                        
                    
                
            
        


