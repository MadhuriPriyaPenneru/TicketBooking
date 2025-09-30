<?php
    $con=mysqli_connect("localhost","root","","ticketBooking");
    if($con){
       // $db=mysqli_select_db($con,"ticketBooking");
        $fullname = $_POST['fullname'];
        $email = $_POST['email'];
        $username = $_POST['username'];
        $p1=$_POST['password'];
        $p2=$_POST['confirm_password'];
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT); // Hash the password
        $dob = $_POST['dob'];
        $dob1 = new DateTime($_POST['dob']);
        $today = new DateTime(); // Create a DateTime object for today's date
        $age = $dob1->diff($today)->y;
        if($p1!=$p2){
            echo "password mismatches ";
        }
        else{
            if($age>=18){
        
        $nationality = $_POST['nationality'];
        $gender = $_POST['gender'];

        $query1="insert into registration (fullname,email,username,password,dob,nationality,gender) values('$fullname','$email','$username','$password','$dob','$nationality','$gender')";
        
        $res=mysqli_query($con,$query1);
        if($res!=null){
            header("Location:login.html");
        }
            }
            else
            echo "Minor cant register";

        }
      //  if($res!=null){echo "updated success";}
    
    }
?>
