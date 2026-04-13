# 🔵 ESP32 IoT LED Dashboard
### Control your ESP32's built-in LED from a Web Browser with Database Logging

---

## 📁 Project Structure

```
esp32-led-dashboard/
│
├── index.html                  ← Web Dashboard (open this in browser)
│
├── backend/
│   ├── config.php              ← Database connection settings
│   ├── get_status.php          ← API: Read LED status + history
│   ├── update_status.php       ← API: Change LED state
│   └── database_setup.sql      ← Run this ONCE to create the database
│
└── esp32/
    └── esp32_led_control.ino   ← Upload this to your ESP32
```

---

## 🧰 What You Need

| Item | Details |
|------|---------|
| ESP32 DevKit | Any variant — has built-in LED on **GPIO 2** |
| Computer | Windows / Mac / Linux |
| XAMPP | Free local server (Apache + MySQL + PHP) |
| Arduino IDE | For uploading code to ESP32 |
| Wi-Fi Router | ESP32 and computer on same network |

---

## ⚡ How It Works

```
[Web Dashboard] ──POST──► [PHP Server] ──WRITE──► [MySQL DB]
                                                       │
[ESP32] ──────────────────GET every 2s──────────────► [MySQL DB]
   │
   └──► Controls Built-in LED (GPIO 2)
```

1. You click **"Turn ON"** on the dashboard
2. Dashboard sends a POST request to `update_status.php`
3. PHP writes `"ON"` to MySQL database
4. ESP32 polls `get_status.php` every 2 seconds
5. ESP32 reads `"ON"` and turns its LED on
6. Dashboard also polls every 3 seconds and shows the updated state

---

## 🚀 Setup Guide (Step by Step)

### STEP 1 — Install XAMPP
1. Download from: https://www.apachefriends.org
2. Install and open **XAMPP Control Panel**
3. Click **Start** next to **Apache** and **MySQL**

### STEP 2 — Copy Project Files
1. Find your XAMPP installation folder:
   - Windows: `C:\xampp\htdocs\`
   - Mac/Linux: `/Applications/XAMPP/htdocs/`
2. Copy the **entire `esp32-led-dashboard` folder** there

### STEP 3 — Create the Database
1. Open your browser and go to: `http://localhost/phpmyadmin`
2. Click the **"SQL"** tab at the top
3. Open the file `backend/database_setup.sql` in a text editor
4. Copy ALL its contents and paste into phpMyAdmin's SQL box
5. Click **"Go"** — you should see "Database setup complete!"

### STEP 4 — Configure the Backend
Open `backend/config.php` and update if needed:
```php
define('DB_HOST', 'localhost');   // Usually stays 'localhost'
define('DB_USER', 'root');        // XAMPP default username
define('DB_PASS', '');            // XAMPP default is blank
define('DB_NAME', 'esp32_led_db');
```

### STEP 5 — Set Up Arduino IDE for ESP32
1. Open Arduino IDE
2. Go to **File → Preferences**
3. In "Additional boards manager URLs" add:
   ```
   https://raw.githubusercontent.com/espressif/arduino-esp32/gh-pages/package_esp32_index.json
   ```
4. Go to **Tools → Board → Boards Manager**
5. Search "esp32" and install **"esp32 by Espressif Systems"**

### STEP 6 — Install Required Libraries
In Arduino IDE, go to **Sketch → Include Library → Manage Libraries**:
- Search and install: **ArduinoJson** (by Benoit Blanchon)
- *(WiFi and HTTPClient are built into the ESP32 core)*

### STEP 7 — Configure and Upload ESP32 Code
Open `esp32/esp32_led_control.ino` and change:
```cpp
const char* WIFI_SSID     = "YOUR_WIFI_NAME";       // Your Wi-Fi name
const char* WIFI_PASSWORD = "YOUR_WIFI_PASSWORD";   // Your Wi-Fi password
const char* SERVER_URL    = "http://192.168.1.XXX/esp32-led-dashboard/backend";
//                                          ^^^
//                        Replace with your computer's IP address
//                        Find it: Windows → ipconfig | Mac → ifconfig
```

> 💡 **Finding your computer's IP:**
> - Windows: Open CMD and type `ipconfig` → look for "IPv4 Address"
> - Mac/Linux: Open Terminal and type `ifconfig` → look for `inet`

Then:
1. Connect ESP32 via USB
2. Select **Tools → Board → ESP32 Arduino → ESP32 Dev Module**
3. Select the correct **Port** (COMx on Windows, /dev/tty.xxx on Mac)
4. Click **Upload** (▶)
5. Open **Serial Monitor** (115200 baud) to see debug output

### STEP 8 — Open the Dashboard
Go to: `http://localhost/esp32-led-dashboard/index.html`

---

## 🎛️ Dashboard Features

| Feature | Description |
|---------|-------------|
| **Live Status** | Shows current LED state (ON/OFF) with visual indicator |
| **LED Animation** | Glowing bulb animation when LED is ON |
| **ON/OFF Buttons** | Instantly send commands to the database |
| **Session Stats** | Count of total actions, ON/OFF counts, and DB polls |
| **History Log** | Scrollable list of last 20 actions with timestamp, source & IP |
| **Auto-refresh** | Dashboard polls server every 3 seconds automatically |
| **Toast Notifications** | Pop-up confirmations for every button click |
| **Connection Status** | Live indicator showing if server is reachable |

---

## 🔧 Troubleshooting

| Problem | Solution |
|---------|----------|
| Dashboard shows "Disconnected" | Make sure Apache & MySQL are running in XAMPP |
| ESP32 won't connect to Wi-Fi | Double-check SSID and password (case-sensitive) |
| ESP32 gets HTTP error | Make sure SERVER_URL has the correct IP and path |
| Database error | Re-run `database_setup.sql` in phpMyAdmin |
| LED not responding | Check Serial Monitor; make sure GPIO 2 is your board's LED pin |
| "Access denied" in phpMyAdmin | Change DB_USER/DB_PASS in config.php |

---

## 📖 Key Concepts for Students

### Why polling instead of WebSockets?
This project uses **polling** (ESP32 checks every 2 seconds) because:
- It's simpler to understand and implement
- Works with standard HTTP — no special server needed
- Perfect for non-time-critical IoT applications

### Database Design
- `led_control` — Only **1 row** ever. Always holds the latest desired state.
- `led_history` — Grows over time. One row per action = a complete audit trail.

### Security Note
This project is designed for **local networks / learning**. For production:
- Add authentication to PHP endpoints
- Use HTTPS instead of HTTP
- Sanitize and validate all inputs (already done with PDO prepared statements!)

---

## 🎓 Extensions to Try

- [ ] Add a **temperature sensor** and display readings on the dashboard
- [ ] Add **multiple LEDs** with individual controls
- [ ] Send an **email alert** when LED state changes
- [ ] Add **user login** to the dashboard
- [ ] Use **WebSockets** for true real-time control
- [ ] Deploy to a **real web server** so you can control from anywhere

---

*Built with ❤️ for students learning IoT development*
