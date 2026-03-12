<?php
    function test_input($data){
        $data=trim($data);
        $data=stripslashes($data);
        $data=htmlspecialchars($data);
        return $data;
    }
if ($_SERVER["REQUEST_METHOD"]=="POST"){
    $schoolname=test_input($_POST["cname"]);
    $studentname=test_input($_POST["sname"]);
    $class=test_input($_POST["clname"]);
    $gender=test_input($_POST["gender"]);
    $dobt=test_input($_POST["dob"]); 
    $rainyday=test_input($_POST["rainy"]);
    $day=test_input($_POST["day"]);

    
    $host="localhost";
    $user="root";
    $pass="";
    $db="studenttable";

    $con=mysqli_connect('localhost','root','','studenttable');
    if(isset($_POST['sb'])){
        $schoolname=test_input($_POST["cname"]);
        $studentname=test_input($_POST["sname"]);
        $class=test_input($_POST["clname"]);
        $gender=test_input($_POST["gender"]);
        $dobt=test_input($_POST["dob"]); 
        $rainyday=test_input($_POST["rainy"]);
        $day=test_input($_POST["day"]);
        
        if($day=="Sunday"){
            $condetion="Holiday";
         }
         elseif($rainyday=="Yes"){
            $condetion="Rainy day";
         }
         elseif($day=="Saturday"){
            $condetion="PTA";
         }
         else{
            $condetion="School opened";
         }
         
        }
    $insertdata="INSERT INTO s_data(school_name,student_name,class,gender,date_of_birth,rainy,day,message) values('$schoolname','$studentname','$class','$gender','$dobt','$rainyday','$day','$condetion')";
    $run=mysqli_query($con,$insertdata);
    }
    ?>


    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Form data view for students</title>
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
                <td><?php echo"$schoolname"?></td>
                <td><?php echo"$studentname"?></td>
                <td><?php echo"$class"?></td>
                <td><?php echo"$gender"?></td>
                <td><?php echo"$dobt"?></td>
                <td><?php echo"$rainyday"?></td>
                <td><?php echo"$day"?></td>
                <td><?php echo"$condetion"?></td>
            </tbody>


        </table>
       
    </body>
    </html>

     

   

    


