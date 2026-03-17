# 🌱 Smart Agriculture Monitoring System using ESP32

## 📌 Overview

The Smart Agriculture Monitoring System is an IoT-based solution designed to monitor environmental and soil conditions in real-time. This system helps farmers make data-driven decisions to improve crop productivity and optimize water usage.

It integrates sensors, a microcontroller (ESP32), and a web-based dashboard to provide live data monitoring and basic automation.

---

## 🎯 Objective

* To develop a low-cost and efficient smart farming system
* To monitor soil moisture, temperature, and humidity in real-time
* To automate irrigation and control mechanisms using sensor data
* To assist farmers in improving crop yield and reducing manual effort

---

## 🛠️ Tech Stack

### 🔌 Hardware Components

* ESP32 Microcontroller
* Soil Moisture Sensor
* Temperature & Humidity Sensor (DHT11/DHT22)
* Servo Motors (MG90S / MG996R / MG106)

### 💻 Software & Tools

* Arduino IDE
* XAMPP (Apache Server + MySQL Database)
* HTML, CSS, PHP (Web Dashboard)

---

## ⚙️ System Architecture

1. Sensors collect real-time data (soil moisture, temperature, humidity)
2. ESP32 processes the sensor data
3. Data is sent to the local server (XAMPP) using HTTP requests
4. Data is stored in MySQL database
5. Web dashboard displays the data in real-time
6. Servo motors are controlled based on sensor thresholds

---

## 🔄 Project Flow

* Soil Moisture Sensor detects soil condition
* Temperature & Humidity sensor captures environmental data
* ESP32 reads and processes all sensor inputs
* Data is transmitted to the server using WiFi
* PHP scripts store data into MySQL database
* Dashboard displays live data to the user
* Servo motors automate irrigation/control system

---

## 📁 Project Structure

```
smart-agriculture-iot/
│── README.md
│── .gitignore
│
├── esp32_code/
│   └── main.ino
│
├── web/
│   ├── index.php
│   ├── style.css
│   ├── db_connect.php
│   ├── insert_data.php
│
├── database/
│   └── agriculture.sql
│
├── images/
│   ├── setup.jpg
│   ├── dashboard.png
│
└── docs/
    └── project_report.pdf
```

---

## 🔌 Circuit Connections

### Soil Moisture Sensor → ESP32

* VCC → 3.3V
* GND → GND
* OUT → GPIO 34

### DHT Sensor → ESP32

* VCC → 3.3V
* GND → GND
* DATA → GPIO 4

### Servo Motor → ESP32

* VCC → 5V
* GND → GND
* Signal → GPIO 13

---

## 🗄️ Database Setup (XAMPP)

1. Start Apache and MySQL in XAMPP
2. Open phpMyAdmin
3. Create database: `agriculture`
4. Create table:

```sql
CREATE TABLE sensor_data (
    id INT AUTO_INCREMENT PRIMARY KEY,
    temperature FLOAT,
    humidity FLOAT,
    soil_moisture INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

---

## 🌐 Web Dashboard Features

* Real-time sensor data display
* Data stored in MySQL database
* Simple and responsive UI using HTML & CSS
* Backend integration using PHP

---

## 📷 Output

<img width="1024" height="1536" alt="ChatGPT Image Mar 17, 2026, 07_34_24 PM" src="https://github.com/user-attachments/assets/2cb8c711-5bc4-4f28-a73f-fc4581bc0a0e" />

---

## 🚀 Future Enhancements

* Mobile app integration
* AI-based crop prediction
* Automatic irrigation system using relay module
* Cloud integration (Firebase / AWS IoT)
* SMS/Email alerts for farmers

---

## 📚 Applications

* Smart Farming
* Precision Agriculture
* Greenhouse Monitoring
* Irrigation Automation

---

## 👨‍💻 Author

**Samarth Gayake**
gayakesamarth@gmail.com


---

## ⭐ Conclusion

This project demonstrates the integration of IoT, embedded systems, and web technologies to build a smart agriculture solution. It provides an efficient and scalable approach to modern farming challenges.
