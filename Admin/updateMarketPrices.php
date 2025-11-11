<?php
// connecting to Database 
require '../dbconnect.php';

//updating market prices

if($_SERVER["REQUEST_METHOD"] == "POST" && isset ($_POST['submit'])){
  $cropname = $_POST['cropname'];
  $wholesaleprice = $_POST['wholesaleprice'];
  $retailprice = $_POST['retailprice'];
  $location = $_POST['location'];

//inseting data into the database
$marketPrices = $conn->prepare(
"INSERT INTO  markets (cropname,wholesaleprice,retailprice,location)
VALUES(?,?,?,?)"
);

$marketPrices -> bind_param("ssss",$cropname,$wholesaleprice,$retailprice,$location);



if($marketPrices -> execute()){
  echo" <script>alert('Data added successfully') </script>";
 // Redirect to this page to prevent form resubmission on reload
        header("Location: updateMarketPrices.php");
        exit;

} else{
  $error = "error".$marketPrices -> error;
}
$marketPrices->close();
}
//fetching data for the table 
$sql = "SELECT cropname, wholesaleprice,retailprice, location, updatedAt FROM markets ORDER BY updatedAt DESC";
$result = $conn->query($sql); 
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
<style>
  table{
    background-color:#E6FFE6;
    border-radius:5px;
  }
  
  table ,th , td{
    border:1px solid #001A00;
  }

</style>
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
    <br><br>

<div class="adminDashboard" >

    

    <div class="adminMarket">
  <h1>UPDATE MARKET PRICES</h1>
  
    <form action="updateMarketPrices.php" method="post">
        <label for="">Crop Name</label>
        <input type="text" name="cropname" id="cropname" required > <br><br>

        <label for="">Wholesale Price</label>
        <input type="number" name="wholesaleprice" id="wholesaleprice" required > <br><br>

        <label for="">Retail Price</label>
        <input type="number" name="retailprice" id="retailprice" required > <br><br>

        <label for="">Location</label>
        <input type="text" name="location" id="location" required > <br><br>

        <button type="submit" name="submit">Save Price</button>

    </form>
    </div>
<br>
<br>
<div class="dataSection">
  <h2>Current Market Data</h2>
  <table>
    <tr>
          <th>Crop</th>
          <th>Wholesale Price (ksh /kg)</th>
          <th>Retail Price (ksh /kg)</th>
          <th>Location/Market</th>
          <th>Last Updated</th>
        </tr>
      <?php

    // Loop through data and output rows
    if($result && $result->num_rows > 0){
        while($row = $result->fetch_assoc()){
            echo "<tr>
                    <td>".$row['cropname']."</td>
                    <td>".$row['wholesaleprice']."</td>
                    <td>".$row['retailprice']."</td>
                    <td>".$row['location']."</td>
                    <td>".$row['updatedAt']."</td>
                  </tr>";
        }
    }
?>  
   </table> 
</div>
  </div>
</body>
<script src="../js/farmers.js"></script>

</html>

<?php
$conn->close();
?>