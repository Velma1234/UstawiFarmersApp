<?php 
require '../dbconnect.php';

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $email = strtolower(trim($_POST['email']));
    $password = $_POST['password'];

     $loginQuery = $conn->prepare("SELECT email, username, password_hash FROM admin WHERE email = ?");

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
            $_SESSION['password'] = $password;

            header("Location: AdminPanel.php");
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
    <title>Administrator Login</title>
    <link rel="stylesheet" href="admin.css">
     <link rel="manifest" href="../manifest.json">
</head>
<body>
    <br><br> <br>

    <div class="Form">
        <h1> USTAWI FARMERS APP <br> <br>Administrator Login</h1>
    
        <form method="POST" action="adminlogin.php" id="registerForm">
       

            <label for="email">Email</label>
            <input type="email" name="email" id="email"  placeholder="Enter your email"></input><br> 

            <label for="password">Password</label>
            <input type="password" name="password"  id="password" placeholder="Enter your password"></input> <br> <br>

            <button class="button" type="submit" name="loginBTN" id="registerBTN" >LOGIN</button>
            <br>
            <p>login as farmer <a href="../Farmers/login.php">Log in</a></p>


        </form>
      
           

    
    </div>
    <script src="../js/app.js"></script>
</body>
</html>