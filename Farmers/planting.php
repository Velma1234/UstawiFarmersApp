<?php
require '../dbconnect.php';

//fetching data from database
$search = '';

if (!empty($_GET['search']))
 {
    $search = $conn->real_escape_string($_GET['search']);
    // Searching for crops matching the input
    $sql = "SELECT id, crop_name, planting_dates, guidelines, image, image_type FROM seasons WHERE crop_name LIKE '%$search%'";
 } 
 else 
 {
    // Showing all crops if there is  no search
    $sql = "SELECT id, crop_name, planting_dates, guidelines, image, image_type FROM seasons ORDER BY crop_name ASC";
 }

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ustawi</title>
   <link rel="stylesheet" href="farmers.css?v=1.0.2">

    <link rel="manifest" href="../manifest.json">
</head>
<body>
    <!-- Top bar section -->
    <div class="navSection">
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

    <div class="plantingSeason">
        <h1>Planting season Guide</h1>

        <!-- Search bar for crops -->
        <div class="searchSection">
            <form action="planting.php" method="get">
                <input type="text" name="search" placeholder="Enter crop name" value="<?= htmlspecialchars($search) ?>">
                <button type="submit" class="cityBtn" id="cityBtn">Search Crop</button>
                
            </form>
        </div>

        <div class="seasonsGrid">
            <!-- Display each crop as a card -->
            <?php
            if ($result && $result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    $imgData = !empty($row['image']) ? base64_encode($row['image']) : '';
                    $imgType = $row['image_type'] ?? 'image/jpeg';
                    $guidelines = $row['guidelines'];
                    $shortGuidelines = (strlen($guidelines) > 100) ? substr($guidelines, 0, 100) . '...' : $guidelines;
                    $isLong = strlen($guidelines) > 100;
                    echo "<div class='seasonCard'>";
                    echo "<div class='cardHeader'>";
                    if (!empty($imgData)) {
                        echo "<img class='cropAvatar' src='data:$imgType;base64,$imgData' alt='" . htmlspecialchars($row['crop_name']) . "' />";
                    } else {
                        
                        echo "<div class='cropAvatar noImage'></div>";
                    }
                    echo "<span class='cropTitle'>" . htmlspecialchars($row['crop_name']) . "</span>";
                    
                    echo "<a href='cropDetails.php?id=" . $row['id'] . "' class='arrowNav' title='Learn more'>&rarr;</a>";
                    echo "</div>";
                    echo "<div class='cardBody'>";
                        echo "<div class='seasonColumn'>";
                            echo "<h3>Best Season</h3>";
                            echo "<p>" . htmlspecialchars($row['planting_dates']) . "</p>";
                        echo "</div>";
                        echo "<div class='seasonColumn'>";
                            echo "<h3>Guide Lines</h3>";
                            echo "<p><span class='shortText'>" . $shortGuidelines . "</span>";
                            if ($isLong) {
                                echo "<span class='dots'>...</span> <span class='fullText' style='display:none;'>" . htmlspecialchars($guidelines) . "</span>";
                                echo "<span class='readMore' onclick='toggleReadMore(this)'>Read more</span>";
                            }
                            echo "</p>";
                        echo "</div>";
                    echo "</div>";
                    echo "</div>";
                }
            } else {
                echo "<p>No planting seasons found.</p>";
            }
            $conn->close();
            ?>
        </div>
    </div>

    <script>
    function toggleReadMore(element) {
        const card = element.closest('.seasonCard');
        const shortText = card.querySelector('.shortText');
        const fullText = card.querySelector('.fullText');
        const dots = card.querySelector('.dots');

        if (fullText.style.display === "none") {
            fullText.style.display = "inline";
            dots.style.display = "none";
            shortText.style.display = "none";
            element.textContent = "Read less";
        } else {
            fullText.style.display = "none";
            dots.style.display = "inline";
            shortText.style.display = "inline";
            element.textContent = "Read more";
        }
    }
    </script>
    
    <script src="../js/farmers.js"></script>
    

</body>
</html>
