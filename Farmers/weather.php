<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ustawi Weather</title>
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
    <br>

<!-- Weather Dash board -->
    <div class="weatherDashboard">

    <h1>Weather Updates</h1>

    <form action="" class="searchForm" id="citySearchForm" >
        <input type="text" placeholder="Enter city" id="cityInput"> 

        <button type="submit" class="cityBtn" id="cityBtn">SUBMIT</button>
        
    </form>
    <div class="cityForecast">
       
        <div >
            <h2 id="cityName">Bungoma</h2>
            <p id="WeatherInfo">14/10/2025,18:45:16
                 <br>overcast clouds <br>Humidity:<span>63% </span> Wind<span>2.00m/s</span> 
            </p>
            
        </div >

          <div class="weatherTempSection" >
            <div class="weatherTempIcon" id="weatherTempIcon">☁️</div>
            <div class="weatherTemp" id="weatherTemp">22</div>
            <div class="weatherTempSymbol" id="weatherTempSymbol">°C</div>
          </div>
          </div>
        
          <div class="weatherForecast" id="weatherForecast" >

            <div class="weatherForecastDay" id="weatherForecastDay">
                <div class="weatherForecastDate" id="weatherForecastDate">Mon,13 Oct</div>
                <div class="weatherForecastIcon" id="weatherForecastIcon">☁️</div>
                <div class="weatherForecastTemp" id="weatherForecastTemp"> <strong>12</strong>°C</div>
            </div>
            <div class="weatherForecastDay">
                 <div>tue, 14 Oct</div>
                 <div>☁️</div>
                 <div class="weatherForecastTemp">29°C</div>
                 </div>
            <div class="weatherForecastDay">
                 <div>Wed, 15 Oct</div>
                 <div>☁️</div>
                 <div class="weatherForecastTemp">29°C</div>
                 </div>
            <div class="weatherForecastDay">
                 <div>Thu, 16 Oct</div>
                 <div>🌤️</div>
                 <div class="weatherForecastTemp">30°C</div>
                 </div>
            <div class="weatherForecastDay">
                <div>Fri, 17 Oct</div>
                <div>☁️</div>
                <div class="weatherForecastTemp">29°C</div>
                </div>
            
        </div>
                
    </div>
    
    
   <script src="../js/farmers.js"></script>
    <script src="weather.js"></script>
    
</body>
</html>