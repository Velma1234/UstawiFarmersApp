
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


    <div class="Content">


    <div>
        
    </div>
    
    <div class="intro">
        <div>
            <img src="../Images/ustawimage.png" alt="Ustawi img">
        </div>
        <div class="desc">
            <p data-translate="welcome">
               Welcome to Ustawi Farmers App, your trusted farming companion! This is where you’ll find everything you need to make informed farming decisions 
            </p>
        </div>
    </div>
     
     <!-- weather welcome -->
      <h2>☀️ Weather Forecast</h2>

      <!-- <h3>Welcome </h3> -->
    <div class="intro2">
       
        <div class="desc2">
            <p>
               This is where you’ll check the daily and weekly weather updates for your location
            </p>
        </div>
     <div class="info">
        <div class="card"> <h3>see temperature trends</h3></div>
        <div class="card"> <h3>rainfall predictions</h3></div>
        <div class="card"> <h3>make farming easier and more predictable</h3></div>

     </div>

    </div>

    <!-- market prices -->
     <h2>💰 Market Prices</h2>
    <div class="intro">
        <div>
            <img src="../Images/marketpricesimg.png" alt="Ustawi img">
        </div>
        <div class="desc">
            <p>
                Here, you’ll find the latest crop prices from nearby markets.
You can compare rates, spot trends, and choose the best place to sell your produce. You can even download a simple report to keep track of prices anytime!
            </p>
        </div>
    </div>
    
<!-- planting season -->
 <h2>🌱 Planting Guides</h2>
 <div class="intro">
        
        <div class="desc">
            <p>
                This section helps you know what to plant and when to plant it.
You’ll find easy-to-follow guides on planting seasons and best practices so you can grow healthy crops and increase your harvest.
            </p>
        </div>
        <div>
            <img src="../Images/planting.png" alt="Ustawi img">
        </div>
    </div>

</div>
<div class="expert">
    <a href="experts.php" class="floating-bubble" title="Talk to an Expert"> 
        💬</a>
</div>


<script src="../js/farmers.js"></script>

</body>

</html>