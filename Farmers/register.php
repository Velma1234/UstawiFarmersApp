<?php
require '../dbconnect.php';

$passwordError = "";

if($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['registerBTN'])){
     // grabbing value of user input from the form form to store in variables

    $firstname=$_POST['firstname'];
    $lastname=$_POST['lastname'];
    $username=$_POST['username'];
    $email=$_POST['email'];
    $password=$_POST['password'];

    //form validation
    if (empty($password))
    {
        $passwordError ="Password is required";
    }
    else if(strlen($password) < 8) 
    {
        $passwordError ="<br> Password should be atleast 8 characters long";
    }
    else if(!preg_match("/[0-9]/",$password))
    {
        $passwordError = "<br>  Password should be atleast have one numeric character";
    }
    else if(!preg_match("/[A-Z]/",$password))
    {
        $passwordError = "<br>  Password should be atleast have one uppercase character";
    }
    else if(!preg_match("/[a-z]/",$password))
    {
        $passwordError = "<br>  Password should be atleast have one lowercase character";
    }
     if (empty($passwordError)) {
        $password_hash = password_hash($password, PASSWORD_DEFAULT);

        $registerQuery = $conn->prepare(
            "INSERT INTO farmers (firstname, lastname, username, email, password_hash)
            VALUES (?, ?, ?, ?, ?)"
        );
        $registerQuery->bind_param("sssss", $firstname, $lastname, $username, $email, $password_hash);

        if ($registerQuery->execute()) {
            echo "<script>alert('Registration successful'); window.location.href='login.php';</script>";
        } else {
            $error = "Error: " . $registerQuery->error;
        }

        $registerQuery->close();
    } else {
        echo "<script>alert('$passwordError');</script>";
    }
}
$conn->close(); 
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ustawi register</title>
    <link rel="stylesheet" href="farmers.css">
     <link rel="manifest" href="../manifest.json">
</head>
<body>
    <h1>Welcome to Ustawi farmers Application</h1>

    <div class="Form">
    
        <form method="POST" action="register.php" id="registerForm">
            <label for="firstname">First Name</label>
            <input type="text" name="firstname" id="firstname" placeholder="Enter your first name" required></input> <br>

            <label for="lastname">Last Name</label>
            <input type="text" name="lastname" id="lastname" placeholder="Enter your last name" required></input> <br>

            <label for="username">Username</label>
            <input type="text" name="username" id="username" placeholder="Enter your username name" required></input> <br>

            <label for="email">Email</label>
            <input type="email" name="email" id="email"  placeholder="Enter your email" required></input><br> 

            <label for="password">Password</label>
            <input type="password" name="password"  id="password" placeholder="Enter your password">

            <small id="password-info" style="color: gray;">
                Password must be at least 8 characters long, with uppercase, lowercase, and a number.
            </small>
            <span style="color:red"> <?php echo $passwordError ?>  </span></input> <br> <br>

            <button type="submit" name="registerBTN" id="registerBTN" >REGISTER</button>


        </form>
      
           <h4>Have an account? click <a href="login.php"> here </a>to Login</h4>

    
    </div>

<!-- live validation feedback -->
    <script>
        
document.getElementById("password").addEventListener("input", function() {
    const password = this.value;
    const rules = [];

    if (password.length < 8) rules.push("at least 8 characters");
    if (!/[A-Z]/.test(password)) rules.push("an uppercase letter");
    if (!/[a-z]/.test(password)) rules.push("a lowercase letter");
    if (!/[0-9]/.test(password)) rules.push("a number");

    const info = document.getElementById("password-info");
    if (rules.length === 0) {
        info.textContent = "✅ Strong password!";
        info.style.color = "green";
    } else {
        info.textContent = "Password must include: " + rules.join(", ");
        info.style.color = "red";
    }
});
</script>
<script src="../js/app.js"></script>
</body>
</html>