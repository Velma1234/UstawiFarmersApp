# 🌱 Ustawi Farmers App

**An Interactive Farming Advisory Application for Small-Scale Farmers**

Ustawi Farmers App is a web-based farming advisory platform designed to support small-scale farmers in making informed agricultural decisions. The application provides access to essential farming information, including weather updates, planting seasons, crop market prices, agricultural experts, and a platform where farmers can advertise their produce.

The project aims to bridge the information gap faced by small-scale farmers by bringing important agricultural resources together in one accessible platform.

##  Project Objectives

- Provide farmers with accessible and reliable agricultural information.
- Help farmers make informed decisions using weather updates and planting season guidelines.
- Improve access to crop market prices to support better selling decisions.
- Connect farmers with agricultural experts for professional guidance.
- Provide a platform for farmers to advertise and sell their agricultural produce.

##  Key Features

### 1. Farmer Account Management
- Farmer registration and login.
- Secure password hashing and authentication.
- Farmer profile management.

### 2. Weather Information
- Access current weather information.
- Location-based weather updates.
- Weather information to help farmers plan agricultural activities.

### 3. Planting Seasons and Crop Advisory
- Access planting seasons for different crops.
- View crop-specific planting dates and farming guidelines.
- Access relevant crop information.

### 4. Agricultural Market Prices
- View wholesale and retail prices of different agricultural products.
- Access market price information based on available locations.
- Search for specific crops.

### 5. Farmers' Marketplace
- Farmers can advertise their agricultural produce.
- Upload product images and provide descriptions.
- Specify crop quantities, prices, and locations.
- View available products advertised by other farmers.

### 6. Agricultural Experts
- Access information about agricultural experts.
- View their areas of specialization.
- Find contact information for professional agricultural assistance.

### 7. Administrative Dashboard
- Secure administrator authentication.
- Manage farmer accounts.
- Add and update market prices.
- Manage planting season information.
- Add and manage agricultural experts.
- Monitor marketplace listings.

##  Technologies Used

| Technology | Purpose |
|---|---|
| HTML5 | Application structure |
| CSS3 | Styling and user interface |
| JavaScript | Client-side interactivity |
| PHP | Server-side development and application logic |
| MySQL | Database management |
| OpenWeather API | Weather information |
| WAMP Server | Local development environment |
| InfinityFree | Web hosting and deployment |
| Git & GitHub | Version control and source code management |

##  Database

The application uses a MySQL relational database to store and manage information.

The database contains tables for:

- Farmers
- Market prices
- Planting seasons
- Market products
- Agricultural experts
- Administrator accounts

##  Getting Started

Follow these instructions to run the project on your local machine.

### Prerequisites

Ensure you have the following installed:

- [WAMP Server](https://www.wampserver.com/)
- A web browser
- A code editor such as Visual Studio Code
- Git (optional)

### Installation

**1. Clone the repository**

```bash
git clone https://github.com/Velma1234/UstawiFarmersApp.git
```

**2. Move the project**

Copy the downloaded project folder into your WAMP `www` directory.

**3. Start WAMP Server**

Ensure Apache and MySQL services are running.

**4. Set up the database**

- Open phpMyAdmin.
- Create a MySQL database for the application.
- Import the project's database SQL file, if available.

**5. Configure the database connection**

Update the database connection settings in `dbconnect.php` to match your local MySQL configuration.

**6. Configure API credentials**

Add the required OpenWeather API key to the appropriate configuration in the application.

**7. Run the application**

Open your browser and navigate to:

```text
http://localhost/UstawiFarmersApp/
```

##  Live Application

The application is deployed and can be accessed here:

[Ustawi Farmers App](https://ustawifarmers.page.gd/)

##  Future Improvements

The project has room for further development. Planned improvements include:

- **Offline functionality:** Allow farmers to access selected farming information when internet connectivity is unavailable.
- **Multilingual support:** Expand language options to accommodate farmers with different language preferences.
- **Voice guidance:** Introduce voice-based navigation and farming information for improved accessibility.
- **AI-powered farming chatbot:** Provide interactive responses to farmers' agricultural questions.
- **Farmer-to-farmer communication:** Introduce a communication platform where farmers can share experiences and farming knowledge.
- **Enhanced mobile experience:** Further optimize the application for low-end smartphones and limited internet connectivity.

##  Project Background

Ustawi Farmers App was developed as an academic project under the Diploma in Software Engineering programme at Zetech University.

The project focuses on addressing information accessibility challenges experienced by small-scale farmers, particularly in relation to weather patterns, planting seasons, and agricultural market prices.

##  Developer

**Velma Atieno**

Software Engineering | Web Development | UI/UX Design

- GitHub: [@Velma1234](https://github.com/Velma1234)
- Project Repository: [Ustawi Farmers App](https://github.com/Velma1234/UstawiFarmersApp)

---

*Empowering farmers through accessible agricultural information.* 
