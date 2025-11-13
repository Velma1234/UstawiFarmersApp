<?php
require '../dbconnect.php';

//fetching market prices by itializing base query
$marketQuery= "SELECT cropname,wholesaleprice,retailprice,location,updatedAt FROM markets";


//filter when farmer searches for a crop 
$where =[];
if(!empty($_GET['cropname'])){
  $crop =$conn->real_escape_string($_GET['cropname']);
  $where[] = "cropname LIKE'%$crop%'";
}
//filter by region
if (!empty($_GET['region'])) {
  $region = $conn->real_escape_string($_GET['region']);
  $where[] = "location LIKE '%$region%'";
}
// Add WHERE clause if filters exist
if (!empty($where)) {
  $marketQuery .= " WHERE " . implode(" AND ", $where);
}

//  Fetching data for regions dropdown
$regionResult = $conn->query("SELECT DISTINCT location FROM markets ORDER BY location ASC");
if (!$regionResult) {
  die("Error fetching regions: " . $conn->error);
}

//run query
$result =$conn->query($marketQuery);

if (!$result) {
    die("Query failed: " . $conn->error);
}
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Market</title>
    <link rel="stylesheet" href="farmers.css?v=1.0.2">

    <link rel="manifest" href="../manifest.json">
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
 <div class="content">
  <header>
    <h1> Ustawi Market Dashboard</h1>
  </header>
<div class="marketSection">
  <!-- Search Section -->
  <section class="searchSection">
    <form method="get" action="/UstawifarmersApp/Farmers/market.php" id="searchForm">
     <input  type="text" name="cropName" id="cropName"  placeholder="Search for a crop..."  />
       <select name="region" id="region">
         <option value=""> Select region</option>

             <?php
        
        while ($row = $regionResult->fetch_assoc()) {
            
            $selected = (isset($_GET['region']) && $_GET['region'] == $row['location']) ? 'selected' : '';
            echo "<option value=\"" . htmlspecialchars($row['location']) . "\" $selected>" . htmlspecialchars($row['location']) . "</option>";
        }
        ?>

       </select>

      <button type="submit">Search</button>

    </form><br><br>
     
    <div class="marketsGrid">
    <?php
    if ($result && $result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            
            $lastUpdated = !empty($row['updatedAt']) ? date('M d, Y H:i', strtotime($row['updatedAt'])) : 'N/A';

            echo "<div class='marketCard'>";
                echo "<div class='cardHeader'>";
                    echo "<h3><span class='marketCropTitle'>" . htmlspecialchars($row['cropname']) . "</span></h3>";
                echo "</div>";
                echo "<div class='cardBody'>";

                    echo "<div class='marketColumn'>";
                        echo "<h3>Wholesale Price</h3>";
                        echo "<p>" . htmlspecialchars($row['wholesaleprice'])." Ksh" . "</p>";
                    echo "</div>";

                    echo "<div class='marketColumn'>";
                        echo "<h3>Retail Price</h3>";
                        echo "<p>" . htmlspecialchars($row['retailprice'])." Ksh" . "</p>";
                    echo "</div>";

                echo "</div>";

                


                echo "<div class='marketFooter'>";
                    echo "<span>Last updated: $lastUpdated</span>";
                    echo "<span class='marketLocation'>(" . htmlspecialchars($row['location']) . ")</span>";
                echo "</div>";

            echo "</div>";
        }
    } else {
        echo "<p>No market prices found.</p>";
    }
    ?>
</div>

    

  
  </div>

</div>
<div class="market">
    <a href="sellCrops.php" class="floating-bubble" title="list your crops for sale"> 
        Sell</a>
</div>
    
    <script src="../js/farmers.js"></script>
</body>
</html>