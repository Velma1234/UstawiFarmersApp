<?php
session_start();
require('../dbconnect.php');

// Ensure user is logged in
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

// Fetch logged-in farmer details
$farmer_name = "";
$farmer_id = 0;
$username = $_SESSION['username'];

$sql = "SELECT farmerID, firstname, lastname FROM farmers WHERE username = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

if ($result && $result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $farmer_id = $row['farmerID'];
    $farmer_name = $row['firstname'] . " " . $row['lastname'];
    $farmer_phone = $row['phone'] ?? '';
    $farmer_location = $row['location'] ?? '';
} else {
    $farmer_name = "Unknown";
}
$stmt->close();

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['btn'])) {
    $crop_name = trim($_POST['crop_name']);
    $quantity  = floatval($_POST['quantity']);
    $price     = floatval($_POST['price']);
    $region    = trim($_POST['region']);
    $contact   = trim($_POST['contact']);
    
    // Validate phone number (Kenyan format)
    if (!preg_match('/^(\+254|0)[17]\d{8}$/', $contact)) {
        $error_msg = "Invalid phone number. Use format: 0712345678 or +254712345678";
    }
    
    // Validate quantity and price
    if ($quantity <= 0 || $price <= 0) {
        $error_msg = "Quantity and price must be greater than 0";
    }
    
    if (!isset($error_msg)) {
        // Handle image upload - Save to file system instead of database
        $image_filename = NULL;
        $image_path = NULL;
        
        if (isset($_FILES['crop_image']) && $_FILES['crop_image']['error'] == UPLOAD_ERR_OK) {
            $allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
            $file_type = $_FILES['crop_image']['type'];
            
            // Validate file type
            if (!in_array($file_type, $allowed_types)) {
                $error_msg = "Invalid file type. Only JPG, PNG, GIF, WEBP allowed.";
            }
            
            // Validate file size (max 5MB)
            if ($_FILES['crop_image']['size'] > 5242880) {
                $error_msg = "File too large. Maximum 5MB allowed.";
            }
            
            if (!isset($error_msg)) {
                // Create unique filename
                $extension = pathinfo($_FILES['crop_image']['name'], PATHINFO_EXTENSION);
                $image_filename = 'crop_' . $farmer_id . '_' . time() . '.' . $extension;
                $image_path = '../images/crops/' . $image_filename;
                
                // Create directory if it doesn't exist
                if (!is_dir('../images/crops/')) {
                    mkdir('../images/crops/', 0755, true);
                }
                
                // Compress and save image
                if (!compressAndSaveImage($_FILES['crop_image']['tmp_name'], $image_path, $file_type)) {
                    $error_msg = "Failed to upload image.";
                }
            }
        }
        
        if (!isset($error_msg)) {
            // Calculate expiry date (30 days from now)
            $expiry_date = date('Y-m-d', strtotime('+30 days'));
            
            $sql = "INSERT INTO market_products 
                (farmer_id, farmer_name, crop_name, crop_image,price, quantity,  region, contact, status, posted_date, expiry_date)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'active', NOW(), ?)";
            
            $sale_data = $conn->prepare($sql);
            
            if (!$sale_data) {
                die("Prepare failed: " . $conn->error);
            }
            
            $sale_data->bind_param("isssddsss",
                $farmer_id,
                $farmer_name,
                $crop_name,
                $image_filename,
                $price,
                $quantity, 
                $region,
                $contact,
                $expiry_date
            );
            
            if ($sale_data->execute()) {
                $listing_id = $conn->insert_id;
                
                // === NOTIFICATION SYSTEM ===
                // 1. Send SMS to nearby registered buyers/markets
                notifyNearbyBuyers($conn, $crop_name, $quantity, $region, $contact);
                
                // 2. Generate WhatsApp share link
                $whatsapp_message = generateWhatsAppMessage($crop_name, $quantity, $price, $region, $contact);
                
                // 3. Log for admin dashboard
                logMarketActivity($conn, $farmer_id, "Posted: $crop_name, {$quantity}kg @ Ksh{$price}");
                
                $success_msg = "Crop posted successfully! Buyers will be notified.";
                $_SESSION['whatsapp_share'] = $whatsapp_message;
                //redirect to thesame page
                header("Location: sellCrops.php?success=1");
                exit;
                
            } else {
                $error_msg = "Error posting crop: " . $sale_data->error;
            }
            
            $sale_data->close();
        }
    }
}

// === HELPER FUNCTIONS ===

// Compress and save image for mobile optimization
function compressAndSaveImage($source, $destination, $type) {
    $info = getimagesize($source);
    
    if ($type == 'image/jpeg' || $type == 'image/jpg') {
        $image = imagecreatefromjpeg($source);
    } elseif ($type == 'image/png') {
        $image = imagecreatefrompng($source);
    } elseif ($type == 'image/gif') {
        $image = imagecreatefromgif($source);
    } elseif ($type == 'image/webp') {
        $image = imagecreatefromwebp($source);
    } else {
        return false;
    }
    
    // Resize if too large (max 800px width for mobile)
    $width = imagesx($image);
    $height = imagesy($image);
    
    if ($width > 800) {
        $new_width = 800;
        $new_height = ($height / $width) * $new_width;
        $resized = imagecreatetruecolor($new_width, $new_height);
        imagecopyresampled($resized, $image, 0, 0, 0, 0, $new_width, $new_height, $width, $height);
        $image = $resized;
    }
    
    // Save as JPEG with 75% quality (good balance)
    return imagejpeg($image, $destination, 75);
}

// Notify nearby buyers via SMS
function notifyNearbyBuyers($conn, $crop, $quantity, $region, $contact) {
    // Get buyers interested in this crop and region
    $sql = "SELECT phone FROM buyers WHERE interested_crops LIKE ? AND region = ? AND sms_notifications = 1";
    $stmt = $conn->prepare($sql);
    $crop_search = "%$crop%";
    $stmt->bind_param("ss", $crop_search, $region);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $message = "Ustawi: $crop yapo ($quantity kg) $region. Wasiliana: $contact";
    
    while ($row = $result->fetch_assoc()) {
        // TODO: Integrate with Africa's Talking or other SMS gateway
        // sendSMS($row['phone'], $message);
        
        // For now, queue in database
        queueSMS($conn, $row['phone'], $message);
    }
    
    $stmt->close();
}

// Queue SMS for sending (batch process)
function queueSMS($conn, $phone, $message) {
    $sql = "INSERT INTO sms_queue (phone, message, status) VALUES (?, ?, 'pending')";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $phone, $message);
    $stmt->execute();
    $stmt->close();
}

// Generate WhatsApp share message
function generateWhatsAppMessage($crop, $quantity, $price, $region, $contact) {
    $base_url = "https://yourdomain.com/market.php";
    $message = " *Ustawi Farmers Marketplace*\n\n";
    $message .= " Crop: *$crop*\n";
    $message .= " Quantity: *{$quantity} kg*\n";
    $message .= " Price: *Ksh {$price} per kg*\n";
    $message .= " Location: *$region*\n";
    $message .= " Contact: *$contact*\n\n";
    $message .= "View all available crops: $base_url";
    
    return urlencode($message);
}

// Log activity for admin analytics
function logMarketActivity($conn, $farmer_id, $activity) {
    $sql = "INSERT INTO activity_log (farmer_id, activity, timestamp) VALUES (?, ?, NOW())";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("is", $farmer_id, $activity);
    $stmt->execute();
    $stmt->close();
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sell Your Produce - Ustawi Farmers</title>
    <link rel="stylesheet" href="farmers.css?v=1.0.3">
    <link rel="manifest" href="../manifest.json">
    <style>
        .alert-success {
            background: #4CAF50;
            color: white;
            padding: 15px;
            margin: 10px 0;
            border-radius: 5px;
        }
        .alert-error {
            background: #f44336;
            color: white;
            padding: 15px;
            margin: 10px 0;
            border-radius: 5px;
        }
        .whatsapp-share {
            background: #25D366;
            color: white;
            padding: 15px;
            text-align: center;
            border-radius: 5px;
            margin: 15px 0;
        }
        .whatsapp-share a {
            color: white;
            text-decoration: none;
            font-weight: bold;
            font-size: 1.1rem;
            cursor: pointer;
        }
        .market-links {
            background: #f5f5f5;
            padding: 20px;
            margin: 20px 0;
            border-radius: 8px;
             cursor: pointer;
        }
        .market-links h3 {
            color: #2c5f2d;
            margin-bottom: 15px;

        }
        .market-links ul {
            list-style: none;
            padding: 0;
        }
        .market-links li {
            padding: 10px;
            margin: 5px 0;
            background: white;
            border-radius: 5px;
            border-left: 4px solid #4CAF50;
        }
        .market-links a {
            color: #2c5f2d;
            text-decoration: none;
            font-weight: 500;
            cursor: pointer;
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <div class="navSection">
        <div>
               <a href="welcome.php"><img src="../images/logo.png" alt="Logo image"></a>
        </div>
        <div>
            <h2>Ustawi Farmers</h2>
        </div>
        <div>
            <nav>
                <button class="hamburger" aria-label="Menu">&#9776;</button>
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

    <div class="listCrop">
        <h2> List Your Produce for Sale</h2>

        <?php if (isset($success_msg)): ?>
            <div class="alert-success">
                ✓ <?php echo $success_msg; ?>
            </div>
            
            <?php if (isset($_SESSION['whatsapp_share'])): ?>
                <div class="whatsapp-share">
                    📱 <a href="https://wa.me/?text=<?php echo $_SESSION['whatsapp_share']; ?>" target="_blank">
                        Share on WhatsApp to reach more buyers!
                    </a>
                </div>
                <?php unset($_SESSION['whatsapp_share']); ?>
            <?php endif; ?>
        <?php endif; ?>

        <?php if (isset($error_msg)): ?>
            <div class="alert-error">
                ✗ <?php echo $error_msg; ?>
            </div>
        <?php endif; ?>

        <form action="sellCrops.php" method="POST" enctype="multipart/form-data"> 
            <label for="farmer_name">Farmer Name</label>
            <input type="text" id="farmer_name" name="farmer_name" 
                   value="<?php echo htmlspecialchars($farmer_name); ?>" readonly>
            <div class="note">Your name is automatically filled from your account.</div>

            <label for="crop_name">Crop Name *</label>
            <input type="text" id="crop_name" name="crop_name" placeholder="e.g., Maize" required>

            <label for="crop_image">Crop Photo *</label>
            <input type="file" id="crop_image" name="crop_image" accept="image/*" required>
            <div class="note"> Max 5MB. Will be optimized for mobile viewing.</div>

            <label for="quantity">Quantity (Kg) *</label>
            <input type="number" id="quantity" name="quantity" step="0.01" min="0.01" 
                   placeholder="e.g., 100.50" required>

            <label for="price">Price (Ksh per Kg) *</label>
            <input type="number" id="price" name="price" step="0.01" min="0" 
                   placeholder="e.g., 80.00" required>

            <label for="region">Region *</label>
            <input type="text" id="region" name="region" 
                   value="<?php echo htmlspecialchars($farmer_location); ?>" 
                   placeholder="e.g., Bungoma" required>

            <label for="contact">Contact Phone *</label>
            <input type="tel" id="contact" name="contact" 
                   value="<?php echo htmlspecialchars($farmer_phone); ?>"
                   pattern="(\+254|0)[17]\d{8}"
                   placeholder="0712345678 or +254712345678" required>
            <div class="note">Your listing will be visible for 30 days.</div>

            <br>
            <button type="submit" class="btn" name="btn" id="btn">Post Crop</button>
        </form>

        <!-- External Market Linkages -->
        <div class="market-links">
               <p><strong> Tip:</strong> Post in multiple places to reach more buyers!</p>
            <h3> Other Places to Sell Your Produce</h3>
            <p>We recommend posting on these trusted platforms too:</p>
            <ul>
                <li> <a href="https://twiga.com" target="_blank">Twiga Foods</a> - Direct to retailers</li>
                <li> <a href="https://zucchini.co.ke/collections/vegetables?srsltid=AfmBOor-Ca-0C8yx1X_MzViu6ePsOz3M_Ttr8j3WUE_mC9KPVxJRQ-TM" target="_blank">Zuchini Food Market</a> - Online marketplace</li>
                <li> <a href="https://www.fmk.co.ke/" target="_blank">Farmers Market Kenya</a> - Farm-to-consumer delivery</li>
                <li> <a href="https://mkulimaonline.org/blog/farmers-online-market-kenya/" target="_blank">Mkulima online</a> - Farmer community & trade</li>
                <li> <strong>Local Markets:</strong> Bungoma Town Market, Chwele Market, Kimilili Market</li>
            </ul>
         
        </div>
    </div>

    <script src="../js/farmers.js"></script>
</body>
</html>