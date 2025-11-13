<?php
// Database connection
require ('../dbconnect.php');

$cropDetails = "";
$relatedHistory = "";

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $sql = "SELECT * FROM seasons WHERE id = $id";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $imgType = $row['image_type'] ?? 'image/jpeg';

        $cropDetails = "
        <div class='cropContainer'>
            <img src='data:" . htmlspecialchars($imgType) . ";base64," . base64_encode($row['image']) . "' width='300'>
            <h2>" . htmlspecialchars($row['crop_name']) . "</h2>
            <p><strong>Planting Season:</strong> " . htmlspecialchars($row['planting_dates']) . "</p>
            <p class='guidelines'><strong>Guidelines:</strong> " . htmlspecialchars($row['guidelines']) . "</p>
            <button id='learnMoreBtn' data-crop='" . htmlspecialchars($row['crop_name']) . "'>Learn More</button>
        </div>";
    } else {
        $cropDetails = "<p>No record found.</p>";
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crop Details</title>
    <link rel="stylesheet" href="farmers.css">
    <link rel="manifest" href="../manifest.json">
    <style>
        body { font-family: Verdana, sans-serif; background-color: #E6FFE6; padding: 20px; }
        .navSection { display: flex; justify-content: space-between; align-items: center; background: #001A00; color: white; padding: 10px; }
        nav ul { list-style: none; display: flex; gap: 15px; }
        nav a { color: white; text-decoration: none; }
        .cropContainer { text-align: center; margin-top: 20px; }
        .guidelines { max-height: 100px; overflow: hidden; text-overflow: ellipsis; }
        .moreDetails { margin-top: 30px; padding: 20px; background: #fff; border-radius: 10px; box-shadow: 0 0 10px #ccc; }
        button { background: #228B22; color: white; padding: 8px 12px; border: none; border-radius: 5px; cursor: pointer; }
        button:hover { background: #006400; }
    </style>
</head>
<body>
    <!-- Top bar section -->
    <
    <div class="navSection" >
        <div>
               <a href="welcome.php"><img src="../images/logo.png" alt="Logo image"></a>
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

    <!-- Crop details section -->
    <div id="cropDetails">
        <?php echo $cropDetails; ?>
    </div>

    <!-- Learn more results appear here -->
    <div id="moreDetails" class="moreDetails"></div>

    <script>
        // Learn more button click
        document.addEventListener("click", function(e) {
            if (e.target && e.target.id === "learnMoreBtn") {
                const crop = e.target.getAttribute("data-crop");
                fetch(`fetch_history.php?crop=${encodeURIComponent(crop)}`)
                    .then(res => res.text())
                    .then(data => {
                        document.getElementById("moreDetails").innerHTML = data;
                    })
                    .catch(err => console.error(err));
            }
        });
    </script>
  <script src="../js/farmers.js"></script>
</body>
</html>
