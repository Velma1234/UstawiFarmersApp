<?php
include '../dbconnect.php';

// Fetch experts from the database
$expertQuery = "SELECT id, name, specialty AS specialization, bio, contact AS phone, whatsapp, added_date 
        FROM experts 
        ORDER BY name ASC";

$result = $conn->query($expertQuery); 

$experts = []; // Initialize as empty array

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $experts[] = $row;
    }
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>
    <link rel="stylesheet" href="farmers.css?v=1.0.2">

    
</head>

<body>
    <!-- top bar section -->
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
                            <li><a href="welcome.php" >Home</a></li>
                            <li><a href="weather.php">Weather</a></li>
                            <li><a href="market.php">Markets</a></li>
                            <li><a href="planting.php">Seasons</a></li>
                            <li><a href="profile.php">Profile</a></li>  
                        </ul>
                    </div>
            </nav>
        </div>

    

    </div>

    <h1> Talk to an Expert</h1>
  <div class="expertContainer">
    <?php foreach ($experts as $exp): ?>
      <?php 
        $phone = htmlspecialchars($exp['phone']);
        $waLink = "https://wa.me/$phone?text=Hello%20" . urlencode($exp['name']) . "%2C%20I%20need%20advice%20on%20farming.";
        $callLink = "tel:$phone";

        $bio = htmlspecialchars($exp['bio']);
        $shortBio = (strlen($bio) > 100) ? substr($bio, 0, 100) . '...' : $bio;
        $isLong = strlen($bio) > 100;
      ?>
      <div class="expertCard">
        <h3><?= htmlspecialchars($exp['name']) ?></h3>
        <p><strong>Field:</strong> <?= htmlspecialchars($exp['specialization']) ?></p>
        <p class="expertBio">
            <span class="shortText"><?= $shortBio ?></span>
            <?php if ($isLong): ?>
                <span class="dots">...</span>
                <span class="fullText" style="display:none;"><?= $bio ?></span>
                <span class="readMore" onclick="toggleReadMore(this)">Read more</span>
            <?php endif; ?>
        </p>
        <div class="contactLinks">
          <a href="<?= $waLink ?>" target="_blank" class="whatsapp">💬 WhatsApp</a>
          <a href="<?= $callLink ?>" class="call">📞 Call</a>
        </div>
      </div>
    <?php endforeach; ?>
</div>

  <script>
    function toggleReadMore(element) {
    const bio = element.parentElement;
    const shortText = bio.querySelector('.shortText');
    const fullText = bio.querySelector('.fullText');
    const dots = bio.querySelector('.dots');

    if (fullText.style.display === "none") {
        fullText.style.display = "inline";
        shortText.style.display = "none";
        if (dots) dots.style.display = "none";
        element.textContent = "Read less";
    } else {
        fullText.style.display = "none";
        shortText.style.display = "inline";
        if (dots) dots.style.display = "inline";
        element.textContent = "Read more";
    }
}

  </script>


    <script src="../js/farmers.js"></script>
</body>