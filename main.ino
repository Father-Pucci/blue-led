#include <Arduino.h>
#include <WiFi.h>
#include <Firebase.h>
#include <addons/TokenHelper.h>

#define WIFI_SSID      "Lag kayo"
#define WIFI_PASSWORD  "Encrypted_password@2000"

#define FIREBASE_HOST    "https://traffic-simulation-b4fc7-default-rtdb.asia-southeast1.firebasedatabase.app/"
#define FIREBASE_API_KEY "AIzaSyDhzUpYkEkAt3NP28cX7fr421EiG4u-x5M"

#define USER_EMAIL    "rasonabe.mark2405@gmail.com"
#define USER_PASSWORD "password123"

#define LED_PIN   2
#define LED_PATH  "/led/state"

FirebaseData fbdo;
FirebaseAuth auth;
FirebaseConfig config;

unsigned long lastCheck = 0;
const unsigned long CHECK_INTERVAL_MS = 500;

void setup() {
  Serial.begin(115200);
  pinMode(LED_PIN, OUTPUT);
  digitalWrite(LED_PIN, LOW);

  WiFi.begin(WIFI_SSID, WIFI_PASSWORD);
  Serial.print("Connecting to WiFi");
  while (WiFi.status() != WL_CONNECTED) {
    delay(500);
    Serial.print(".");
  }
  Serial.println("\nWiFi connected! IP: " + WiFi.localIP().toString());

  config.api_key      = FIREBASE_API_KEY;
  config.database_url = FIREBASE_HOST;
  config.token_status_callback = tokenStatusCallback;

  auth.user.email    = USER_EMAIL;
  auth.user.password = USER_PASSWORD;

  Firebase.begin(&config, &auth);
  Firebase.reconnectWiFi(true);

  Serial.println("Firebase ready!");
}

void loop() {
  if (millis() - lastCheck < CHECK_INTERVAL_MS) return;
  lastCheck = millis();

  if (!Firebase.ready()) return;

  if (Firebase.getBool(fbdo, LED_PATH)) {
    bool ledOn = fbdo.boolData();
    digitalWrite(LED_PIN, ledOn ? HIGH : LOW);
    Serial.printf("LED %s\n", ledOn ? "ON" : "OFF");
  } else {
    Serial.println("Error: " + fbdo.errorReason());
  }
}