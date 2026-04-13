/*
 * ============================================================
 *  ESP32 IoT LED Control — Web Dashboard Project
 *  File: esp32_led_control.ino
 *
 *  WIRING: No external wiring needed!
 *  The ESP32 DevKit has a built-in blue LED on GPIO 2.
 *
 *  HOW IT WORKS:
 *  1. ESP32 connects to your Wi-Fi
 *  2. Every 2 seconds, it polls the PHP server for the
 *     latest LED command stored in MySQL
 *  3. It turns the LED ON or OFF accordingly
 *  4. It also reports its status back to the server
 * ============================================================
 */

#include <WiFi.h>
#include <HTTPClient.h>
#include <ArduinoJson.h>   // Install via Library Manager: "ArduinoJson" by Benoit Blanchon

// ─── CONFIGURE THESE ────────────────────────────────────────
const char* WIFI_SSID     = "Wayne WIFI 5G";       // <-- Change this
const char* WIFI_PASSWORD = "BarBs122624";   // <-- Change this

// Your PHP server URL (local network or hosted server)
// Example local:  "http://192.168.1.100/esp32-led/backend"
// Example hosted: "http://yourdomain.com/backend"
const char* SERVER_URL    = "http://192.168.1.50/esp32-led/backend";
// ─────────────────────────────────────────────────────────────

// Built-in LED pin (GPIO 2 on most ESP32 DevKit boards)
const int LED_PIN = 2;

// How often to check the server (milliseconds)
const int POLL_INTERVAL = 2000;

// Tracks current LED state
bool ledState = false;

// ─── SETUP ──────────────────────────────────────────────────
void setup() {
  Serial.begin(115200);
  pinMode(LED_PIN, OUTPUT);
  digitalWrite(LED_PIN, LOW);

  Serial.println("\n╔════════════════════════════════╗");
  Serial.println("║  ESP32 IoT LED Dashboard       ║");
  Serial.println("╚════════════════════════════════╝");

  connectWiFi();
}

// ─── MAIN LOOP ───────────────────────────────────────────────
void loop() {
  // Reconnect if Wi-Fi dropped
  if (WiFi.status() != WL_CONNECTED) {
    Serial.println("[WiFi] Connection lost. Reconnecting...");
    connectWiFi();
  }

  fetchAndApplyCommand();
  delay(POLL_INTERVAL);
}

// ─── CONNECT TO WI-FI ────────────────────────────────────────
void connectWiFi() {
  Serial.printf("[WiFi] Connecting to: %s\n", WIFI_SSID);
  WiFi.begin(WIFI_SSID, WIFI_PASSWORD);

  int attempts = 0;
  while (WiFi.status() != WL_CONNECTED && attempts < 20) {
    delay(500);
    Serial.print(".");
    attempts++;
  }

  if (WiFi.status() == WL_CONNECTED) {
    Serial.println("\n[WiFi] ✓ Connected!");
    Serial.printf("[WiFi] IP Address: %s\n", WiFi.localIP().toString().c_str());
  } else {
    Serial.println("\n[WiFi] ✗ Failed to connect. Check SSID/Password.");
  }
}

// ─── FETCH COMMAND FROM SERVER & APPLY ───────────────────────
void fetchAndApplyCommand() {
  HTTPClient http;
  String url = String(SERVER_URL) + "/get_status.php";

  http.begin(url);
  http.setTimeout(5000);
  int httpCode = http.GET();

  if (httpCode == HTTP_CODE_OK) {
    String payload = http.getString();
    Serial.printf("[HTTP] Response: %s\n", payload.c_str());

    // Parse JSON response
    StaticJsonDocument<256> doc;
    DeserializationError error = deserializeJson(doc, payload);

    if (!error) {
      const char* command = doc["led_status"];
      bool newState = (strcmp(command, "ON") == 0);

      if (newState != ledState) {
        ledState = newState;
        digitalWrite(LED_PIN, ledState ? HIGH : LOW);
        Serial.printf("[LED] State changed → %s\n", ledState ? "ON 💡" : "OFF");
        reportStatus(ledState);  // Tell server the ESP32 confirmed the change
      } else {
        Serial.printf("[LED] No change. Still %s\n", ledState ? "ON" : "OFF");
      }
    } else {
      Serial.printf("[JSON] Parse error: %s\n", error.c_str());
    }
  } else {
    Serial.printf("[HTTP] Error code: %d\n", httpCode);
  }

  http.end();
}

// ─── REPORT STATUS BACK TO SERVER ────────────────────────────
void reportStatus(bool state) {
  HTTPClient http;
  String url = String(SERVER_URL) + "/update_status.php";

  http.begin(url);
  http.addHeader("Content-Type", "application/x-www-form-urlencoded");

  String postData = "led_status=" + String(state ? "ON" : "OFF")
                  + "&source=ESP32"
                  + "&ip=" + WiFi.localIP().toString();

  int httpCode = http.POST(postData);
  Serial.printf("[HTTP] Status report sent. Response code: %d\n", httpCode);
  http.end();
}
