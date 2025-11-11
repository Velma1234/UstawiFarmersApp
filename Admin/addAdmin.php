<!-- handling Php logic -->
<?php
require '../dbconnect.php';

// processing the form  - checkinhg if form is  submitted

if($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['registerBTN'])){
    $firstname=$_POST['firstname'];// grabs value of user input from form to store in variables
    $lastname=$_POST['lastname'];
    $username=$_POST['username'];
    $email=$_POST['email'];
    $password=$_POST['password'];

    //encrypting password into unreadable text
   $password_hash =password_hash($password, PASSWORD_DEFAULT);

   //inserting data into the database using statement

   $registerQuery = $conn->prepare(
    "INSERT INTO admin(firstname,lastname,username,email,password_hash)

   VALUES (?,?,?,?,?)"
   );

   $registerQuery -> bind_param("sssss",$firstname, $lastname,$username,$email,$password_hash);

   if($registerQuery->execute()){
    $success= "registration succesfull";

    echo "<script>alert('registration succesfull'); window.location.href='adminlogin.php';</script>";
   }else{
    $error = "error:".$registerQuery->error;
   }
   $registerQuery->close();
}
$conn->close(); // closing the connection
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ustawi Administrator register</title>
    <link rel="stylesheet" href="admin.css">
     <link rel="manifest" href="../manifest.json">
</head>
<body>
    

    <div class="Form">
        <h1>Administrator registration</h1>
    
        <form method="POST" action="addAdmin.php" id="registerForm">
            <label for="firstname">First Name</label>
            <input type="text" name="firstname" id="firstname" placeholder="Enter your first name"></input> <br>

            <label for="lastname">Last Name</label>
            <input type="text" name="lastname" id="lastname" placeholder="Enter your last name"></input> <br>

            <label for="username">Username</label>
            <input type="text" name="username" id="username" placeholder="Enter your username name"></input> <br>

            <label for="email">Email</label>
            <input type="email" name="email" id="email"  placeholder="Enter your email"></input><br> 

            <label for="password">Password</label>
            <input type="password" name="password"  id="password" placeholder="Enter your password"></input> <br> <br>

            <button type="submit" name="registerBTN" id="registerBTN" >REGISTER</button>


        </form>
      
           

    
    </div>
   <script src="../js/farmers.js"></script> 
</body>
</html>
