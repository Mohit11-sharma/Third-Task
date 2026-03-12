<?php
$con=mysqli_connect('localhost','root','','studenttable');
$sql="SELECT*FROM s_data";
$result=mysqli_query($con,$sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">
    <h2 class="mb-5">Student Details</h2>
    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>College name</th>
                <th>Student name</th>
                <th>Class</th>
                <th>gender</th>
                <th>Date of Birth</th>
                <th>Rainy day</th>
                <th>Day</th>
                <th>Condetion</th>
            </tr>
        </thead>
           <tbody>
            <?php
               while($row=mysqli_fetch_assoc($result)){
                echo "<tr>
                <td>".$row['school_name']."</td>
                <td>".$row['student_name']."</td>
                <td>".$row['class']."</td>
                <td>".$row['gender']."</td>
                <td>".$row['date_of_birth']."</td>
                <td>".$row['rainy']."</td>
                <td>".$row['day']."</td>
                <td>".$row['message']."</td>
                </tr>";
               }
                
                
            ?>
           </tbody>
    </table>
    
</body>
</html>