<?php
// Database connection
require '../dbconnect.php';

// Count total farmers
$totalFarmersQuery = "SELECT COUNT(*) AS totalFarmers FROM farmers";
$totalFarmersResult = $conn->query($totalFarmersQuery);
$totalFarmers = ($totalFarmersResult->num_rows > 0) ? $totalFarmersResult->fetch_assoc()['totalFarmers'] : 0;

// Last farmer added
$lastUpdateQuery = "SELECT MAX(createdAt) AS lastUpdate FROM farmers";
$lastUpdateResult = $conn->query($lastUpdateQuery);
$lastUpdate = ($lastUpdateResult->num_rows > 0) ? $lastUpdateResult->fetch_assoc()['lastUpdate'] : "N/A";

// Count active farmers
$activeFarmersQuery = "SELECT COUNT(*) AS activeFarmers FROM farmers WHERE status='active'";
$activeFarmersResult = $conn->query($activeFarmersQuery);
$activeFarmers = ($activeFarmersResult->num_rows > 0) ? $activeFarmersResult->fetch_assoc()['activeFarmers'] : 0;

//Inactive farmers
$inactiveFarmersQuery = "SELECT COUNT(*) AS inactiveFarmers FROM farmers WHERE status='inactive'";
$inactiveFarmersResult = $conn->query($inactiveFarmersQuery);
$inactiveFarmers = ($inactiveFarmersResult->num_rows > 0) ? $inactiveFarmersResult->fetch_assoc()['inactiveFarmers'] : 0;

// Active vs Inactive farmers
$statusQuery = "SELECT status, COUNT(*) AS count FROM farmers GROUP BY status";
$statusResult = $conn->query($statusQuery);

//analytics
$statuses = [];
$statusCounts = [];

if ($statusResult && $statusResult->num_rows > 0)
 {
    while ($row = $statusResult->fetch_assoc()) 
    {
        $statuses[] = ucfirst($row['status']);
        $statusCounts[] = $row['count'];
    }
} 
else 
{
    echo "No farmer status data found or query failed: " . $conn->error . "<br>";
}

// Monthly registrations (based on createdAt)
$monthQuery = "
    SELECT 
    DATE_FORMAT(MIN(createdAt), '%M %Y') AS month, 
    COUNT(*) AS registrations
FROM farmers
GROUP BY YEAR(createdAt), MONTH(createdAt)
ORDER BY YEAR(createdAt), MONTH(createdAt)

";

$monthResult = $conn->query($monthQuery);

// Ensuring query is succeeded before using result
if (!$monthResult) 
{
    die("Month query failed: " . $conn->error);
}

$months = [];
$registrations = [];

while ($row = $monthResult->fetch_assoc()) {
    $months[] = $row['month'];
    $registrations[] = $row['registrations'];
}


// CSV Export Functionality 

if (isset($_GET['export']) && $_GET['export'] === 'excel') {
    require '../dbconnect.php';

    //  headers to tell the browser to download a CSV file
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename=FarmersData.csv');

    // Open output stream
    $output = fopen('php://output', 'w');

    // Column headers
    fputcsv($output, ['Farmer ID', 'Full Name', 'Email', 'Status', 'Registered On']);

    // Query farmers data
    $query = "SELECT farmerID, firstname, lastname, email, status, createdAt FROM farmers";
    $result = $conn->query($query);

    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            
            fputcsv($output, [
                $row['farmerID'],
                $row['firstname'] . ' ' . $row['lastname'],
                $row['email'],
                ucfirst($row['status']),
                $row['createdAt']
            ]);
        }
    } else {
        fputcsv($output, ['No data available']);
    }

    fclose($output);
    exit; // Stop normal page rendering after download
}



$conn->close();



?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ustawi Admin</title>
    <link rel="stylesheet" href="admin.css">
     <style>
        p{
            font-size:2rem;
            color:green;
        }
        button{
            display: inline-block;
            background-color: #27ae60;
            color: white;
            text-decoration: none;
            padding: 10px 18px;
            border-radius: 5px;
            font-weight: bold;
            cursor: pointer;
        }
        .UsersData{
            padding:20px;
            background-color:#fff;
        }
        .UsersData h2{
            color:green;
        }
     </style>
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
                           <a href="addExperts.php">Experts</a></li>
                           <li><a href="adminlogout.php">Profile</a></li> 
                            <li> 
                        </ul>
                    </div>
        </nav>
        </div>

    </div>
    <br><br>

    <div class="adminDashboard" >
        
        
       <div class="dashboard">
        <h2>SYSTEM ANALYTICS</h2>
            <div class="card">
                <h3>NO. OF FARMERS</h3>
                <p><?php echo $totalFarmers; ?></p>
            </div>
         

            <div class="card">
                <h3>LAST UPDATE</h3>
                <p><?php echo $lastUpdate; ?></p>
            </div>
         

    
            <div class="card">
                <h3>SYSTEM USAGE</h3>
                <p><?php echo $activeFarmers; ?> active users</p>
            </div>
    
             <!-- Analytics Chart -->
             <div class="analyticsSection" id="analyticsReport" >
                <h2>Farmers Status Overview</h2>
                
            
                <div class="card">
                        <h3>Active farmers</h3>
    

                        <canvas id="farmersChart"></canvas>

                        <p></p>
                </div>
                <br>
                    <div class="card">
                        <h3>Monthly activities</h3>
                        <canvas id="monthChart"></canvas>
                        <p></p>
                </div> 
                <br>
                    <button id="downloadPDF">DOWNLOAD PDF</button>
            </div>


           </div>
        <br>
        

        
    </div>
  <div class="UsersData" >
                   <h2>Registered Farmers</h2>
                   <br>
                   <p>download all the farmers data ---<button id="downloadCSV">DOWNLOAD CSV</button></p> <br><br>

                    <table border="1" cellspacing="0" cellpadding="5" width="100%">
                    <tr>
                        <th>ID</th>
                        <th>Full Name</th>
                        <th>Email</th>
                        <th>Status</th>
                        <th>Registered On</th>
                    </tr>
                   <?php
                    $conn = new mysqli($servername, $username, $password, $dbname);
                    $farmerQuery = "SELECT farmerID, firstname, lastname, email, status, createdAt FROM farmers";
                    $farmerResult = $conn->query($farmerQuery);

                    if ($farmerResult->num_rows > 0) {
                        while ($row = $farmerResult->fetch_assoc()) {
                            echo "<tr>
                                    <td>{$row['farmerID']}</td>
                                    <td>{$row['firstname']} {$row['lastname']}</td>
                                    <td>{$row['email']}</td>
                                    <td>{$row['status']}</td>
                                    <td>{$row['createdAt']}</td>
                                </tr>";
                        }
                    } else {
                        echo "<tr><td colspan='5'>No farmers found</td></tr>";
                    }
                    $conn->close();
                    ?>
                   </table>
                </div>
    

<script>
    document.addEventListener("DOMContentLoaded", function() {
     // Get PHP variables into JavaScript
    const activeFarmers = <?php echo $activeFarmers; ?>;
    const inactiveFarmers = <?php echo $inactiveFarmers; ?>;

        // Chart.js pie chart
    const ctx = document.getElementById('farmersChart');
        new Chart(ctx, {
        type: 'pie',
        data: {
        labels: ['Active Farmers', 'Inactive Farmers'],
            datasets: [{
                data: [activeFarmers, inactiveFarmers],
                backgroundColor: ['#2ecc70ac', '#e74c3c'],
                borderColor: ['#fff', '#fff'],
                borderWidth: 2
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            font: { size: 14 }
                        }
                    },
                    title: {
                        display: true,
                        text: 'Active vs Inactive Farmers',
                        font: { size: 18 }
                    }
                }
            }
        });

    
    // Monthly Registrations Line Chart
    const ctx2 = document.getElementById('monthChart').getContext('2d');
    new Chart(ctx2, {
        type: 'line',
        data: {
            labels: <?php echo json_encode($months); ?>,
            datasets: [{
                label: 'Registrations',
                data: <?php echo json_encode($registrations); ?>,
                borderColor: '#2c3e50',
                backgroundColor: 'rgba(39, 174, 96, 0.3)',
                borderWidth: 2,
                fill: true,
                tension: 0.3
            }]
        },
        options: {
            scales: {
                y: { beginAtZero: true }
            }
        }
    });

    // handling pdf download
     document.getElementById("downloadPDF").addEventListener("click", function() {
        const { jsPDF } = window.jspdf;
        const report = document.getElementById("analyticsReport");

    html2canvas(report, { scale: 2 }).then(canvas => {
        const imgData = canvas.toDataURL("image/png");
        const pdf = new jsPDF("p", "mm", "a4");

        // Title header
        pdf.setFontSize(18);
        pdf.text("Ustawi Farmers  Analytics Report", 10, 15);

        // Date
        const date = new Date().toLocaleString();
        pdf.setFontSize(10);
        pdf.text("Generated on: " + date, 10, 22);

        // Add the captured image
        const imgWidth = 190;
        const pageHeight = 295;
        const imgHeight = canvas.height * imgWidth / canvas.width;
        let heightLeft = imgHeight;
        let position = 30;

        pdf.addImage(imgData, "PNG", 10, position, imgWidth, imgHeight);
        heightLeft -= (pageHeight - position);

        // Handle multi-page if content overflows
        while (heightLeft > 0) {
            position = heightLeft - imgHeight + 30;
            pdf.addPage();
            pdf.addImage(imgData, "PNG", 10, position, imgWidth, imgHeight);
            heightLeft -= pageHeight;
        }

        pdf.save("Ustawi_Analytics_Report.pdf");
     });
   });
    });
    </script>

    <!-- script to handle farmers data download -->
    <script>
document.getElementById("downloadCSV").addEventListener("click", function () {
    let table = document.querySelector("table");
    let rows = table.querySelectorAll("tr");
    let csvContent = "";

    rows.forEach(row => {
        let cols = row.querySelectorAll("td, th");
        let rowData = [];
        cols.forEach(col => {
            // Escape commas and quotes for CSV safety
            let data = col.innerText.replace(/"/g, '""');
            rowData.push(`"${data}"`);
        });
        csvContent += rowData.join(",") + "\n";
    });

    // Create a downloadable CSV file
    let blob = new Blob([csvContent], { type: "text/csv;charset=utf-8;" });
    let url = URL.createObjectURL(blob);
    let link = document.createElement("a");
    link.href = url;
    link.download = "FarmersData.csv"; // 
    link.click();
});
</script>

<script src="../js/farmers.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>


</body>
</html>