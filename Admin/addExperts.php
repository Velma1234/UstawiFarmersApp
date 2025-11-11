<?php
include '../dbconnect.php';
session_start();

// Handle form submission to add a new expert
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // Add Expert
    if (isset($_POST['addExpert'])) {
        $name      = trim($_POST['name']);
        $specialty = trim($_POST['specialty']);
        $contact   = trim($_POST['contact']);
        $whatsapp  = trim($_POST['whatsapp']);
        $bio = trim($_POST['bio']);

        $errors = [];
        if (empty($name)) $errors[] = "Expert name is required";
        if (empty($specialty)) $errors[] = "Specialty is required";
        if (empty($contact)) $errors[] = "Phone contact is required";

        if (empty($errors)) {
            $stmt = $conn->prepare("INSERT INTO experts (name, specialty,bio, contact, whatsapp) VALUES (?, ?, ?, ?,?)");
            $stmt->bind_param("sssss", $name, $specialty, $bio, $contact, $whatsapp);
            $stmt->execute();
            $stmt->close();

            // Redirect to avoid resubmission
            header("Location: addExperts.php?success=1");
            exit();
        }
    }

    // Delete Expert
    if (isset($_POST['deleteExpert'])) {
        $id = intval($_POST['expert_id']);
        $stmt = $conn->prepare("DELETE FROM experts WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->close();

        // Redirect to avoid resubmission
        header("Location: addExperts.php?deleted=1");
        exit();
    }
}

// Fetch existing experts
$expertQuery = "SELECT id, name, specialty,bio, contact, whatsapp, added_date FROM experts ORDER BY name ASC";
$result = $conn->query($expertQuery);
$experts = [];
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
<title>Admin - Manage Experts</title>
<link rel="stylesheet" href="admin.css?v=1.0.3">


</head>
<body>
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
                           <li><a href="adminPanel.php">Dashboard</a></li>
                           <li><a href="updateMarketPrices.php">Market Prices</a></li>
                           <li><a href="updatePlantingSeasons.php">Planting season</a></li>
                           <li><a href="adminlogout.php">Profile</a></li> 
                        </ul>
                    </div>
         </nav>
       </div>
   </div>

<h1>Manage Agricultural Experts</h1>


<!-- Add Expert Form -->
<div class="formCard">
    <h2>Add New Expert</h2>
    <?php if (!empty($errors)): ?>
        <div class="alert-error">
            <?php echo implode('<br>', $errors); ?>
        </div>
    <?php endif; ?>
    <?php if (!empty($success_msg)): ?>
        <div class="alert-success"><?= $success_msg ?></div>
    <?php endif; ?>
    <form action="" method="POST">
        <label for="name">Expert Name *</label><br>
        <input type="text" id="name" name="name" required><br><br>

        <label for="specialty">Specialty *</label><br>
        <input type="text" id="specialty" name="specialty" required><br><br>

        <label for="bio">Expert Bio / Description</label><br>
        <textarea id="bio" name="bio" rows="4" placeholder="Briefly describe the expert's experience and how they can help farmers"></textarea><br><br>


        <label for="contact">Phone *</label><br>
        <input type="tel" id="contact" name="contact" required><br><br>

        <label for="whatsapp">WhatsApp (optional)</label><br>
        <input type="tel" id="whatsapp" name="whatsapp"><br><br>

        <button type="submit" name="addExpert">Add Expert</button>
    </form>
</div>

<!-- List Existing Experts -->
 <h2>Existing Experts</h2>
<div class="expertContainer">
    
    <?php if (!empty($experts)): ?>
        <?php foreach ($experts as $exp): 
            $phone = htmlspecialchars($exp['contact']);
            $waLink = "https://wa.me/$phone?text=Hello%20" . urlencode($exp['name']) . "%2C%20I%20need%20advice%20on%20farming.";
            $callLink = "tel:$phone";
        ?>
            <div class="expertCard">
                <h3><?= htmlspecialchars($exp['name']) ?></h3>
                <p><strong>Specialty:</strong> <?= htmlspecialchars($exp['specialty']) ?></p>
                <p><strong>Bio:</strong> <?= nl2br(htmlspecialchars($exp['bio'])) ?></p>

                <p>Added: <?= htmlspecialchars($exp['added_date']) ?></p>
                <div class="contactLinks">
                    <a href="<?= $waLink ?>" target="_blank">💬 WhatsApp</a>
                    <a href="<?= $callLink ?>">📞 Call</a>
                    <form method="POST" style="display:inline;" onsubmit="return confirm('Delete this expert?');">
                        <input type="hidden" name="expert_id" value="<?= $exp['id'] ?>">
                        <button type="submit" name="deleteExpert" class="deleteBtn">🗑 Delete</button>
                    </form>
                </div>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <p>No experts found.</p>
    <?php endif; ?>
</div>
</body>
</html>
