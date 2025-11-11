<?php
// connecting to Database 
require '../dbconnect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submitBtn'])) {
    $cropName = $_POST['cropName'];
    $plantingDate = $_POST['plantingDate'];
    $guidelines = $_POST['guidelines'];

    $image = NULL;
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $image = file_get_contents($_FILES['image']['tmp_name']);
    }

    $imageType = $_FILES['image']['type'];

    $plantingData = $conn->prepare(
        "INSERT INTO seasons (crop_name, planting_dates, guidelines, image, image_type)
        VALUES (?, ?, ?, ? , ?)"
    );
    // Use ssss and pass binary data as the fourth param!
    $plantingData->bind_param("sssss", $cropName, $plantingDate, $guidelines, $image,$imageType);

    if ($plantingData->execute()) {
        echo "<script>alert('Data added successfully!')</script>";
    } else {
        echo "<script>alert('Error: " . $plantingData->error . "')</script>";
    }
    $plantingData->close();
}

$conn->close();
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ustawi</title>
    <link rel="stylesheet" href="admin.css">
     <link rel="manifest" href="../manifest.json">
</head>
<body>
    <!-- top bar section -->
    <div class="navSection" >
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
                           <li><a href="adminPanel.php">Dashboard</a></li>
                           <li><a href="updateMarketPrices.php">Market Prices</a></li>
                           <li><a href="updatePlantingSeasons.php">Planting season</a></li>
                           <li><a href="adminlogout.php">Profile</a></li> 
                        </ul>
                    </div>
        </nav>
        </div>

    </div>
    <!--  -->
    <br><br>
    <div class="planting">
        <div>
            <div class="title"><h1>UPDATE PLANTING SEASON</h1></div>
        </div>
        
   
    <hr>
    <br>
    <form method="POST" enctype="multipart/form-data">
        <label for="">CROP NAME</label>
        <input type="text" name="cropName" id="cropName" required><br><br>

        <label for="">BEST PLANTING DATES</label>
        <input type="text"name="plantingDate" id="plantingDate" required><br><br>

        <label for="">GUIDELINES</label>
        <textarea type="text"  name="guidelines" id="guidelines" required></textarea><br><br>
        
        <label for="image">UPLOAD IMAGE</label>
        <input type="file" name="image" id="image" required><br><br>

        <button type="submit"name="submitBtn" id="submitBtn" required>UPDATE</button>


    </form>
     </div>
    <hr>
    <div class="guidelines">
        <table>
            <tr>
                <th>CROP</th>
                 <th>DATE</th>
                  <th>GUIDELINES</th>
            </tr>
        </table>

    </div>
<script src="../js/farmers.js"></script>

</body>
</html>