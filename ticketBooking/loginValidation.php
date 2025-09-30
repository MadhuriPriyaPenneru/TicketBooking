<?php
session_start();
// Check if user is already logged in
if (isset($_SESSION['username'])) {
    // If logged in, redirect to home page
    header("Location: home.php");
    exit();
}
if (isset($_POST['login'])) {
    // Get input values
    
    $con=mysqli_connect("localhost","root","","ticketBooking");
    if($con){
        
        $username = $_POST['username'];
        $password = $_POST['password'];
        echo $username;
        $query = "SELECT * FROM registration WHERE username = '$username'";
        $result = mysqli_query($con, $query);
        if ($result) {
            if (mysqli_num_rows($result) == 1) {
                $row = mysqli_fetch_assoc($result);
                $hashed_password = $row['password'];
    
                echo "Stored Hashed Password: $hashed_password<br>"; // Debugging
                
                if (password_verify($password, $hashed_password)) {
                    echo "Password Verification Successful<br>"; // Debugging
                    $_SESSION['username'] = $username;
                    header("Location: home.php");
                    exit(); // Terminate script after redirection
                } else {
                    echo "Password mismatch. Please login again.<br>"; // Debugging
                    header("Location:login.html");
                }
            } else {
                header("Location:register.html");
            }
        } else {
            echo "Query failed: " . mysqli_error($con) . "<br>"; // Debugging
        }
/*
    if (mysqli_num_rows($result) == 1) {
        $row = mysqli_fetch_assoc($result);
        $hashed_password = $row['password'];

        // Verify if entered password matches the hashed password
        if (password_verify($password, $hashed_password)) {
            header("Location:home.html");
            // Here you can set session variables or do whatever you need for successful login
        } else {
            echo "password mistmatch login again";
        }
    } else {
        header("Location:register.html");
    }


    */

        /*
        $q="select * from register";
        $res=mysqli_query($con,$q);
        $userExists=false;
        $passwordMatch=false;
        $user=$_REQUEST["username"];
        $password=$_REQUEST["password"];
        while($r=mysqli_fetch_assoc($res)){
            if($r["username"]==$user){
                $userExists=true;
                if($r["password"]==$password){
                    $passwordMatch=true;
                }
                else
                $d=1;
            break;
            }
        }
        if($passwordMatch==true)
        header("Location:home.html");
        else if($userExists==true)
        echo "password mistmatch login again";
        else
        header("Location:register.html");
    */
    }
      else
      echo "not connected to database";
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Page</title>
    <link rel="stylesheet" href="styles.css">
</head>

<body>
    <div id="login" class="login-container">
        <h2>Login</h2>
        <form method="post">
            <div class="input-group">
                <label for="username">Username:</label>
                <input type="text" id="username" name="username" required>
            </div>
            <div class="input-group">
                <label for="password">Password:</label>
                <input type="password" id="password" name="password" required>
            </div>
            <button type="submit" name="login">Login</button>
        </form>
        <form action="register.html" method="post">
        <div class="signup-link">
           
            <p>Don't have an account? </p>
            <br>
            <input type="submit" value="Sign up">
        </div>
        </form>
    </div>
</body>

</html>