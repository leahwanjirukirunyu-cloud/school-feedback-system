<?php
$conn=new mysqli("localhost","root","","school_feedback");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
if(isset($_GET['download']) && $_GET['download'] == 'csv'){

    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename=analysis_report.csv');

    $output = fopen("php://output", "w");

    // headers
    fputcsv($output, [
        'Student Name','Admission No','Year',
        'Lecturer','Unit','Q1','Q2','Q3','Comments'
    ]);

    $data = $conn->query("SELECT * FROM feedback");

    while($row = $data->fetch_assoc()){
        fputcsv($output, $row);
    }

    fclose($output);
    exit();
}
//get all feedback data from database
$allfeedbacks = $conn->query("SELECT * FROM feedback");

//total feedback
$tottalfeedback=$conn->query("SELECT COUNT(*) as total FROM feedback")->fetch_assoc()['total'];
//grouping
$yearResult=$conn->query("SELECT year_of_study, COUNT(*) as total FROM feedback GROUP BY year_of_study");
$lecturerResult=$conn->query("SELECT lecturer_name, COUNT(*) as total FROM feedback GROUP BY lecturer_name");
$unitResult=$conn->query("SELECT unit_name, COUNT(*) as total FROM feedback GROUP BY unit_name");

//function to count yes /no
function countAnswer($conn, $question, $answer) {
    $result = $conn->query("SELECT COUNT(*) as total FROM feedback WHERE $question='$answer'");
    return $result->fetch_assoc()['total'];
}
//question analysis
$q1_yes=countAnswer($conn,"q1","yes");
$q1_no=countAnswer($conn,"q1","no");
$q2_yes=countAnswer($conn,"q2","yes");
$q2_no=countAnswer($conn,"q2","no");
$q3_yes=countAnswer($conn,"q3","yes");
$q3_no=countAnswer($conn,"q3","no");

?>
<!DOCTYPE html>
<html>
<head>
    <title>Feedback Analysis Report</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }
        h1 {
            text-align: center;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
    </style>
    </head>
    <body>
        <a href="analysis_report.php?download=csv" class="student-login">Download Report</a>
        <h2>Feedback Analysis Report</h2>
        <a href="index.php" class="student-login">Home</a>

        <div class="box">
            <strong>Total Feedback Received: </strong><?php echo $tottalfeedback; ?></div>
            <div style="margin:20px 0;">
</div>

   

  


            <h3>student feedback records</h3>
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
                </tr>
                <?php
                while($row=$allfeedbacks->fetch_assoc()){
                    echo "<tr>
                    <td>".$row['student_name']."</td>
                    <td>".$row['admn_no']."</td>
                    <td>".$row['year_of_study']."</td>
                    <td>".$row['lecturer_name']."</td>
                    <td>".$row['unit_name']."</td>
                    <td>".$row['q1']."</td>
                    <td>".$row['q2']."</td>
                    <td>".$row['q3']."</td>
                    <td>".$row['comments']."</td>
                    </tr>
                    ";
                }
                ?>
            </table>

                    <div class='box'>
                    <h3>Feedback by Year of Study</h3>
                    <?php
                    while($row=$yearResult->fetch_assoc()){
                        echo "<p>".$row['year_of_study'].": ".$row['total']."</p>";
                    }
                    ?>
                    </div>
                    
                    <div class='box'>
                    <h3>Feedback by lecturer</h3>
                    <?php
                    while($row=$lecturerResult->fetch_assoc()){
                        echo "<p>".$row['lecturer_name'].": ".$row['total']."</p>";
                    }
                    
                    ?>
                    </div>
                    <div class='box'>
                    <h3>Feedback by unit</h3>
                    <?php
                    while($row=$unitResult->fetch_assoc()){
                        echo "<p>".$row['unit_name'].": ".$row['total']."</p>";
                    }
                    ?>
                    </div>

                    <div class='box'>
                    <h3>Question Analysis</h3>
                    <p>Question 1: Yes = <?php echo $q1_yes; ?>, No = <?php echo $q1_no; ?></p>
                    <p>Question 2: Yes = <?php echo $q2_yes; ?>, No = <?php echo $q2_no; ?></p>
                    <p>Question 3: Yes = <?php echo $q3_yes; ?>, No = <?php echo $q3_no; ?></p>
                    </div>
                    
                
    </body>
</html>

