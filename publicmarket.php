<?php
session_start();
require('dbconnect.php');

$sql = "SELECT * FROM market_products ORDER BY   posted_date  DESC";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Marketplace | Ustawi Farmers</title>
    <link rel="stylesheet" href="HPstyle.css?v=1.0.3">
<style>
    
    h1 {
        text-align: center;
        color: #2e7d32;
        margin-bottom: 30px;
    }
    .marketContainer {
        width: fit-content;
        display: flex;
        justify-content:space-between;

        
        gap: 10px;
    }
    .marketCard {
        background: #fff;
        border-radius: 10px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        overflow: hidden;
        transition: transform 0.2s;
    }
    .marketCard:hover { transform: translateY(-5px); }
    .marketHeader {
        position: relative;
    }
    .cropImage {
        width: 100%;
        height: 180px;
        object-fit: cover;
        background: #eee;
    }
    .marketBody {
        padding: 15px;
    }
    .cropTitle {
        font-size: 18px;
        font-weight: bold;
        color: #2e7d32;
        margin-bottom: 8px;
    }
    .price {
        font-weight: bold;
        color: #388e3c;
        margin: 5px 0;
    }
    .info {
        font-size: 14px;
        color: #555;
        margin: 3px 0;
    }
    .contactLinks {
        display: flex;
        flex-direction:column;
        gap: 8px;
        margin-top: 10px;
        width: 200px;
    }
    .contactLinks a {
        flex: 1;
        text-align: center;
        text-decoration: none;
        padding: 8px;
        border-radius: 5px;
        color: white;
        font-size: 13px;
    }
    .whatsapp { background-color: #25D366; }
    .call { background-color: #2e7d32; }
    .sms { background-color: #0077cc; }
    .posted {
        font-size: 12px;
        color: #777;
        margin-top: 8px;
    }
</style>
    
</head>

 
<body>
    <!-- Navigation -->
    <div class="navSection">
        <div><img src="images/logo.png" alt="Logo"></div>
        <div><h2>Ustawi Farmers</h2></div>
        <div>
            <nav>
                <button class="hamburger" aria-label="Menu">&#9776;
                </button>
                    <div class="menu">
                <ul>
                    <li><a href="homepage.php">Home</a></li>
                    <li><a href="publicmarket.php">Market</a></li>
                    <li><a href="Farmers/register.php">Register/Login</a></li>
                    
                    
                </ul>
                </div>
            </nav>
        </div>
    </div>
     <h1>Public Farmers Market</h1>

  <div class="marketContainer">
<?php
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
       
        $phone = htmlspecialchars($row['contact']);
        $whatsappLink = "https://wa.me/$phone?text=Hello!%20I%20saw%20your%20{$row['crop_name']}%20on%20Ustawi%20Farmers%20Market.";
        $callLink = "tel:$phone";
        $smsLink = "sms:$phone?body=Hello,%20I%20am%20interested%20in%20your%20{$row['crop_name']}.";
        
        echo "<div class='marketCard'>";
        
        echo "<div class='marketHeader'>";
        
        echo "</div>";
        echo "<div class='marketBody'>";
        echo "<div class='cropTitle'>" . htmlspecialchars($row['crop_name']) . "</div>";
        echo "<div class='price'>KES " . number_format($row['price'], 2) .' /kg'. "</div>";
        echo "<div class='info'><strong>Farmer:</strong> " . htmlspecialchars($row['farmer_name']) . "</div>";
        echo "<div class='info'><strong>Region:</strong> " . htmlspecialchars($row['region']) . "</div>";
        echo "<div class='info'><strong>Quantity:</strong> " . htmlspecialchars($row['quantity']).' kilograms' . "</div>";
        echo "<div class='contactLinks'>
                <a href='$whatsappLink' target='_blank' class='whatsapp'>WhatsApp</a>
                <a href='$callLink' class='call'>Call</a>
                <a href='$smsLink' class='sms'>SMS</a>
              </div>";
        echo "<div class='posted'>Posted on: " . htmlspecialchars($row['posted_date']) . "</div>";
        echo "</div>";
        echo "</div>";
    }
} else {
    echo "<p style='text-align:center; color:#666;'>No market listings yet.</p>";
}
$conn->close();
?>
</div>

    <script src="js/farmers.js"></script>
</body>
</html>
