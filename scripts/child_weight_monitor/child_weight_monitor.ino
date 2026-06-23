#include <ESP8266WiFi.h>
#include <ESP8266HTTPClient.h>
#include <HX711.h>
#include <Wire.h>
#include <LiquidCrystal_I2C.h>

// =====================================
// WIFI SETTINGS
// =====================================
const char* ssid = "12345678";
const char* password = "darius@123";

// =====================================
// LARAVEL API URL
// =====================================
const char* serverURL =
"http://11.220.160.249:8000/api/device/weight";

// =====================================
// DEVICE SETTINGS
// =====================================
String serialNumber = "68C63AD1A1A4";

// ⚠️ IMPORTANT: This must be the NUMERIC child ID from the database (auto-increment ID),
//    NOT the unique_id string like "CHD-HBAUSDVF".
//    To find the correct ID: check the "children" table in phpMyAdmin or MySQL,
//    look at the "id" column for the child you want to weigh.
//    Example: if the child has id=3 in the database, set childID = "3";
String childID = "3";

// =====================================
// HX711 PINS
// =====================================
#define LOADCELL_DOUT_PIN D5
#define LOADCELL_SCK_PIN  D6

HX711 scale;

// =====================================
// LCD I2C
// =====================================
LiquidCrystal_I2C lcd(0x27, 16, 2);

// =====================================
// CALIBRATION FACTOR
// Adjust according to your scale
// =====================================
float calibration_factor = -420.0;

// =====================================
// TIMING
// =====================================
unsigned long lastUploadTime = 0;
const unsigned long uploadInterval = 10000; // 10 seconds

// =====================================
// CONNECT WIFI
// =====================================
void connectWiFi()
{
    Serial.println();
    Serial.println("Connecting to WiFi...");

    lcd.clear();
    lcd.setCursor(0, 0);
    lcd.print("Connecting WiFi");

    WiFi.begin(ssid, password);

    while (WiFi.status() != WL_CONNECTED)
    {
        delay(500);
        Serial.print(".");
    }

    Serial.println();
    Serial.println("WiFi Connected");

    Serial.print("IP Address: ");
    Serial.println(WiFi.localIP());

    lcd.clear();
    lcd.setCursor(0, 0);
    lcd.print("WiFi Connected");

    delay(2000);
}

// =====================================
// SEND DATA TO SERVER
// =====================================
void uploadWeight(float weight)
{
    if (WiFi.status() != WL_CONNECTED)
    {
        Serial.println("WiFi Lost!");
        connectWiFi();
        return;
    }

    WiFiClient client;
    HTTPClient http;

    http.begin(client, serverURL);
    http.addHeader("Content-Type", "application/json");

    String jsonData =
    "{"
    "\"serial_number\":\"" + serialNumber + "\","
    "\"child_id\":" + childID + ","  // NOTE: No quotes around child_id value — it must be integer
    "\"weight_kg\":" + String(weight, 2) +
    "}";

    Serial.println("Sending Data:");
    Serial.println(jsonData);

    int httpCode = http.POST(jsonData);

    Serial.print("Response Code: ");
    Serial.println(httpCode);

    if (httpCode > 0)
    {
        String response = http.getString();

        Serial.println("Server Response:");
        Serial.println(response);
    }
    else
    {
        Serial.println("Upload Failed");
        Serial.print("HTTP error: ");
        Serial.println(http.errorToString(httpCode).c_str());
    }

    http.end();
}

// =====================================
// READ WEIGHT
// =====================================
float getWeight()
{
    float weight = scale.get_units(10);

    if (weight < 0)
    {
        weight = 0;
    }

    return weight;
}

// =====================================
// SETUP
// =====================================
void setup()
{
    Serial.begin(115200);

    // LCD
    lcd.init();
    lcd.backlight();

    lcd.clear();
    lcd.setCursor(0, 0);
    lcd.print("Child Monitor");

    // HX711
    scale.begin(LOADCELL_DOUT_PIN, LOADCELL_SCK_PIN);

    scale.set_scale(calibration_factor);

    scale.tare();

    Serial.println("Scale Ready");

    lcd.setCursor(0, 1);
    lcd.print("Scale Ready");

    delay(2000);

    connectWiFi();

    Serial.println("DEVICE SERIAL NUMBER:");
    Serial.println(serialNumber);
    
    Serial.println("CHILD ID (numeric):");
    Serial.println(childID);
}

// =====================================
// LOOP
// =====================================
void loop()
{
    float weight = getWeight();

    // LCD Display
    lcd.clear();

    lcd.setCursor(0, 0);
    lcd.print("Weight:");

    lcd.setCursor(0, 1);
    lcd.print(weight, 2);
    lcd.print(" KG");

    // Serial Display
    Serial.print("Weight: ");
    Serial.print(weight, 2);
    Serial.println(" KG");

    // Upload every 10 sec
    if (millis() - lastUploadTime >= uploadInterval)
    {
        uploadWeight(weight);
        lastUploadTime = millis();
    }

    delay(1000);
}