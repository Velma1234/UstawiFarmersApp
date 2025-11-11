<?php
session_start(); //starting the session

require '../dbconnect.php';

// checking if login form is submitted
if($_SERVER["REQUEST_METHOD"] == "POST"){
    $email = strtolower(trim($_POST['email']));// getting and sanitizing email input by removing spaces and changing to lowecase
    $password = $_POST['password'];

    // Preparing query to fetch farmer
    $loginQuery = $conn->prepare("SELECT email, username, password_hash FROM farmers WHERE email = ?");

    $loginQuery->bind_param("s", $email);
    $loginQuery->execute();
    $loginQuery->store_result();

    if($loginQuery->num_rows > 0){
        $loginQuery->bind_result($email, $username, $password_hash);
        $loginQuery->fetch();

        // Verify the password
        if(password_verify($password, $password_hash)){
            session_start();
            $_SESSION['email'] = $email;
            $_SESSION['username'] = $username;
            

            header("Location: welcome.php");
                exit();
        } else {
            echo "<script>alert('Invalid password for farmer account.');</script>";
        }
    } else {
        echo "<script>alert('No account found with this email.');</script>";
    }

    $loginQuery->close();
}
$conn->close();


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ustawi Login</title>
    <link rel="stylesheet" href="farmers.css">
     <link rel="manifest" href="../manifest.json">
</head>
<body>
    <h1>Welcome to Ustawi farmers Application</h1>

    <div class="Form">
    
        <form method="POST" action="login.php" id="registerForm">
       

            <label for="email">Email</label>
            <input type="email" name="email" id="email"  placeholder="Enter your email"></input><br> 

            <label for="password">Password</label>
            <input type="password" name="password"  id="password" placeholder="Enter your password"></input> <br> <br>

            <button class="button" type="submit" name="loginBTN" id="registerBTN" >LOGIN</button>


        </form>
      
           <h4>Do not have an account? click <a href="register.php"> here </a>to register</h4>
           <br>
           <h4>Administrator ? <a href="../Admin/adminlogin.php">click here</a></h4>

    
    </div>
    <script src="../js/farmers.js"></script>
</body>
</html>