<?php
session_start();

// Check if user is logged 
if (!isset($_SESSION['email'])) {
    header("Location: login.php");
    exit();
}


// database connection
require '../dbconnect.php';

$email = $_SESSION['email'];
$success = $error = "";

// Fetch user data safely
$sql = "SELECT * FROM farmers WHERE email = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

// Handle case where no user data is found
if (!$user) {
    $error = "No user data found for this account. Please check your login.";
    $user = [
        'firstname' => '',
        'lastname'  => '',
        'username'  => '',
        'email'     => $email
    ];
}

//  Handle profile update
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['updateBTN'])) {
    $firstname = trim($_POST['firstname']);
    $lastname = trim($_POST['lastname']);
    $username = trim($_POST['username']);
    $newEmail = trim($_POST['email']);

    $updateQuery = $conn->prepare("UPDATE farmers SET firstname=?, lastname=?, username=?, email=? WHERE email=?");
    $updateQuery->bind_param("sssss", $firstname, $lastname, $username, $newEmail, $email);

    if ($updateQuery->execute()) {
        $success = " Profile updated successfully!";
        $_SESSION['email'] = $newEmail; // Update session email
        $email = $newEmail;
    } else {
        $error = " Error updating profile: " . $updateQuery->error;
    }

    // Refresh updated data
    $stmt = $conn->prepare("SELECT * FROM farmers WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc() ?: $user;
}

// Handle logout
if (isset($_POST['logoutBTN'])) {
    session_destroy();
    header("Location: login.php");
    exit();
}

$conn->close();
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Farmer Profile</title>
<link rel="stylesheet" href="farmers.css?v=1.0.2">

    <link rel="manifest" href="manifest.json" />
</head>
<body>

    <!-- Top bar section -->
    <div class="navSection">
        <div>
            <img src="../images/logo.png" alt="Logo image">
        </div>
        <div>
            <h2>Ustawi Farmers</h2>
        </div>
        <div>
            <nav>
                               <button class="hamburger" aria-label="Menu">&#9776;
                </button>
                    <div class="menu">
                        <ul>
                            <li><a href="welcome.php">Home</a></li>
                            <li><a href="weather.php">Weather</a></li>
                            <li><a href="market.php">Markets</a></li>
                            <li><a href="planting.php">Seasons</a></li>
                            <li><a href="profile.php">Profile</a></li>  
                        </ul>
                    </div>
            </nav>
        </div>
    </div>
<br><br>
    <!-- Profile section -->
    <div class="profileContainer">
        <h2>My Profile</h2>

        <?php if ($success): ?>
            <p class="msg" style="color: green;"><?php echo htmlspecialchars($success); ?></p>
        <?php endif; ?>

        <?php if ($error): ?>
            <p class="error" style="color: red;"><?php echo htmlspecialchars($error); ?></p>
        <?php endif; ?>

        <form method="POST" action="profile.php">
            <label>First Name:</label>
            <input type="text" name="firstname" value="<?php echo htmlspecialchars($user['firstname'] ?? ''); ?>" required> <br><br>

            <label>Last Name:</label>
            <input type="text" name="lastname" value="<?php echo htmlspecialchars($user['lastname'] ?? ''); ?>" required> <br><br>

            <label>Username:</label>
            <input type="text" name="username" value="<?php echo htmlspecialchars($user['username'] ?? ''); ?>" required><br><br>


            <label>Email:</label>
            <input type="email" name="email" value="<?php echo htmlspecialchars($user['email'] ?? ''); ?>" required><br><br>

            <button type="submit" name="updateBTN">Update Profile</button>
        </form>
<br><br>
        <!--  Logout button -->
          <div class="logoutBtn" >
        <form method="POST" action="profile.php" style="margin-top: 15px;">
            <button type="submit" name="logoutBTN" style="background-color: red;">Logout</button>
        </form>
        </div>
    </div>
<script src="../js/app.js"></script>
<script src="../js/farmers.js"></script>
</body>
</html>
