//Transmitter Code

#include <SPI.h>
#include <nRF24L01.h>
#include <SPI.h>
#include <nRF24L01.h>
#include <RF24.h>
#include <Wire.h>
#include <Adafruit_Sensor.h>
#include <Adafruit_BME280.h>
#include <LiquidCrystal_I2C.h>
#include <SoftwareSerial.h>
/*
// NRF24L01
#define CE_PIN 7
#define CSN_PIN 8
RF24 radio(CE_PIN, CSN_PIN);
const byte address[6] = "00001";


char text[] = "HELLO";

bool success = radio.write(&text, sizeof(text));

if(success)
 {
    Serial.println("HELLO SENT");
 }
else
 {
    Serial.println("SEND FAILED");
 }
 */
// ========== HARDWARE CONFIGURATION ==========
// LCD Setup
LiquidCrystal_I2C lcd(0x27, 16, 2);

// NRF24L01
#define CE_PIN 7
#define CSN_PIN 8
RF24 radio(CE_PIN, CSN_PIN);
const byte sensorPipe[6] = "00001";
const byte predictionPipe[6] = "00002";
// BME280
Adafruit_BME280 bme;
#define BME_ADDRESS 0x76

// MH-Z19B CO2 Sensor - CORRECTED WIRING
// Green wire (TX) → D2 DIRECTLY (NO voltage divider needed)
// Blue wire (RX)  → D3 THROUGH voltage divider (10K series, 20K to ground)
#define MHZ19_RX 2  // Arduino RX pin (D2) - Connect to MH-Z19B TX (Green) DIRECTLY
#define MHZ19_TX 3  // Arduino TX pin (D3) - Connect to MH-Z19B RX (Blue) THROUGH 10K resistor
SoftwareSerial co2Serial(MHZ19_RX, MHZ19_TX); // RX, TX

// MQ Sensor Pins
#define MQ4_PIN A0     // CH4
#define MQ135_PIN A1   // Air Quality
#define MQ7_PIN A2     // CO
#define MQ136_PIN A3   // H2S
#define GREEN_LED 5
#define YELLOW_LED 6
#define RED_LED 4
// ========== DATA STRUCTURE ==========
struct SensorData {

  float temperature;
  float humidity;
  float pressure;
  int co2;           // From MH-Z19B
  float ch4_ppm;
  float airq_ppm;
  float co_ppm;
  float h2s_ppm;
  bool calibrated;
};
struct PredictionPacket
{
    uint8_t risk;
};
SensorData txData;
PredictionPacket predictionPacket;
// ========== CALIBRATION VALUES ==========
// ** UPDATED with YOUR actual calibration values from outdoor test **
float R0_MQ4 = 2257.00;      // YOUR value from calibration
float R0_MQ135 = 15994.45;   // YOUR value from calibration
float R0_MQ7 = 1603.48;      // YOUR value from calibration
float R0_MQ136 = 688.93;     // YOUR value from calibration

bool sensorsCalibrated = true;  // CHANGED to true (using pre-calibrated values)
int displayPage = 0;
const int maxPages = 3;
unsigned long lastDisplayUpdate = 0;
const long displayInterval = 3000;
bool headerPrinted = false;

unsigned long lastSendTime = 0;        // ← ADD THIS
const unsigned long sendInterval = 3000; // ← ADD THIS
// Function to disable ABC calibration on MH-Z19B
void disableABCCalibration() {
  // Command to turn OFF automatic calibration
  byte cmdOff[9] = {0xFF, 0x01, 0x79, 0xA0, 0x00, 0x00, 0x00, 0x00, 0xE6};
  
  co2Serial.write(cmdOff, 9);
  delay(500);
  
  Serial.println("ABC calibration disabled");
  
  // Verify ABC is off (optional)
  byte cmdRead[9] = {0xFF, 0x01, 0x7B, 0x00, 0x00, 0x00, 0x00, 0x00, 0x84};
  co2Serial.write(cmdRead, 9);
  delay(500);
}

void setup() {
  Serial.begin(9600);
  
  // Initialize LCD
  lcd.init();
  lcd.backlight();
  lcd.clear();
  lcd.setCursor(0, 0);
  lcd.print("Gas Monitor TX");
  lcd.setCursor(0, 1);
  lcd.print("Initializing...");
 
  // Initialize BME280
  delay(1000);
  lcd.clear();
  lcd.print("BME280...");
  
  if (!bme.begin(BME_ADDRESS)) {
    lcd.setCursor(0, 1);
    lcd.print("Failed 0x76");
    delay(1000);
    if (!bme.begin(0x77)) {
      lcd.clear();
      lcd.print("BME280 FAILED!");
      delay(2000);
    } else {
      lcd.clear();
      lcd.print("BME280 OK 0x77");
      delay(1000);
    }
  } else {
    lcd.clear();
    lcd.print("BME280 OK 0x76");
    delay(1000);
  }
  
  // Initialize MH-Z19B CO2 Sensor
  lcd.clear();
  lcd.print("MH-Z19B CO2...");
  co2Serial.begin(9600);
  
  // Wait for sensor to be ready
  delay(1000);
  
  // DISABLE ABC CALIBRATION - THIS FIXES THE 5000ppm LOCK
  disableABCCalibration();
  
  // Warm up the sensor (3 minutes for stable readings)
  lcd.setCursor(0, 1);
  lcd.print("Warming 1min...");
  delay(30000);  // 1 minute warm-up
  
  // Test CO2 reading
  lcd.clear();
  lcd.print("Testing CO2...");
  int co2Test = readCO2();
  lcd.setCursor(0, 1);
  if (co2Test > 0 && co2Test < 5000) {
    lcd.print("OK: ");
    lcd.print(co2Test);
    lcd.print("ppm");
  } else {
    lcd.print("Check wiring!");
    delay(1000);
    co2Test = readCO2Alternative();
    if (co2Test > 0 && co2Test < 5000) {
      lcd.clear();
      lcd.print("MH-Z19B OK!");
      lcd.setCursor(0, 1);
      lcd.print("CO2: ");
      lcd.print(co2Test);
      lcd.print("ppm");
    }
  }
  delay(2000);
  
  // Initialize NRF24
  lcd.clear();
  lcd.print("NRF24L01...");
  lcd.setCursor(0, 1);
  
  if (!radio.begin()) {

    lcd.print("FAILED!");
    while(1);
} else {
    lcd.print("OK");

    Serial.print("Radio Connected: ");
    Serial.println(radio.isChipConnected());
}
pinMode(GREEN_LED, OUTPUT);
pinMode(YELLOW_LED, OUTPUT);
pinMode(RED_LED, OUTPUT);
radio.setAutoAck(false);
radio.openWritingPipe(sensorPipe);
radio.openReadingPipe(1, predictionPipe);

radio.setPALevel(RF24_PA_MAX);
radio.setDataRate(RF24_250KBPS);
radio.stopListening();

delay(1000);
  // ========== CALIBRATION DISABLED FOR MINE TEST ==========
  // Using pre-calibrated R0 values from outdoor clean air test
  // calibrateSensors();  // COMMENTED OUT - Do NOT run calibration in mine!
  
  // Print confirmation of pre-calibrated values
  Serial.println("=== USING PRE-CALIBRATED VALUES ===");
  Serial.print("R0_MQ4 = "); Serial.println(R0_MQ4);
  Serial.print("R0_MQ135 = "); Serial.println(R0_MQ135);
  Serial.print("R0_MQ7 = "); Serial.println(R0_MQ7);
  Serial.print("R0_MQ136 = "); Serial.println(R0_MQ136);
  Serial.println("===================================");
  Serial.print("Struct Size = ");
Serial.println(sizeof(txData));
  // Print CSV header for CoolTerm
  Serial.println("Temperature(C),Humidity(%),Pressure(hPa),CO2(ppm),Methane(CH4),AirQuality,CO(CarbonMonoxide),H2S,Calibrated");
  Serial.println("================================================================================================================");
  
  lcd.clear();
  lcd.print("Pre-Calibrated!");
  lcd.setCursor(0, 1);
  lcd.print("Ready for Mine");
  delay(2000);
  
  lcd.clear();
  lcd.print("System Ready!");
  lcd.setCursor(0, 1);
  lcd.print("Transmitting...");
  delay(2000);
}

float getRs(int pin) {
  int raw = analogRead(pin);
  if (raw == 0) raw = 1;
  float VRL = raw * (5.0 / 1023.0);
  return (5.0 - VRL) / VRL * 10000.0; // RL = 10KΩ
}

int readCO2() {
  byte cmd[9] = {0xFF, 0x01, 0x86, 0x00, 0x00, 0x00, 0x00, 0x00, 0x79};
  byte response[9] = {0};
  
  // Clear serial buffer
  while (co2Serial.available()) {
    co2Serial.read();
  }
  
  // Send command
  co2Serial.write(cmd, 9);
  delay(100);
  
  // Read response
  if (co2Serial.available() >= 9) {
    co2Serial.readBytes(response, 9);
    
    // Calculate checksum
    byte checksum = 0;
    for (int i = 1; i < 8; i++) {
      checksum += response[i];
    }
    checksum = 0xFF - checksum + 1;
    
    // Verify checksum
    if (response[8] == checksum) {
      int co2Value = (response[2] << 8) | response[3];
      return co2Value;
    }
  }
  return -1; // Error
}

int readCO2Alternative() {
  byte cmd[9] = {0xFF, 0x01, 0x86, 0x00, 0x00, 0x00, 0x00, 0x00, 0x79};
  
  co2Serial.write(cmd, 9);
  delay(200);
  
  if (co2Serial.available() >= 9) {
    byte response[9];
    co2Serial.readBytes(response, 9);
    
    if (response[0] == 0xFF && response[1] == 0x86) {
      int co2Value = (response[2] << 8) | response[3];
      return co2Value;
    }
  }
  return -1;
}

void calibrateSensors() {
  // This function is kept but NOT called in setup for mine test
  // It remains here in case you need to re-calibrate in clean air later
  
  lcd.clear();
  lcd.print("Calibrating...");
  lcd.setCursor(0, 1);
  lcd.print("Clean air 30s");
  
  // Countdown on LCD
  for (int i = 30; i > 0; i--) {
    lcd.setCursor(12, 1);
    lcd.print(i);
    lcd.print("s");
    delay(1000);
  }
  
  lcd.clear();
  lcd.print("Measuring...");
  
  // Take baseline readings
  float mq4_rs = 0, mq135_rs = 0, mq7_rs = 0, mq136_rs = 0;
  int samples = 10;
  
  for (int i = 0; i < samples; i++) {
    mq4_rs += getRs(MQ4_PIN);
    mq135_rs += getRs(MQ135_PIN);
    mq7_rs += getRs(MQ7_PIN);
    mq136_rs += getRs(MQ136_PIN);
    
    lcd.setCursor(0, 1);
    lcd.print("Reading ");
    lcd.print(i+1);
    lcd.print("/");
    lcd.print(samples);
    delay(500);
  }
  
  mq4_rs /= samples;
  mq135_rs /= samples;
  mq7_rs /= samples;
  mq136_rs /= samples;
  
  // Calculate R0
  R0_MQ4 = mq4_rs / 4.4;
  R0_MQ135 = mq135_rs / 3.6;
  R0_MQ7 = mq7_rs / 3.6;
  R0_MQ136 = mq136_rs / 9.8;
  
  sensorsCalibrated = true;
  
  lcd.clear();
  lcd.print("Calibration");
  lcd.setCursor(0, 1);
  lcd.print("COMPLETE!");
  delay(2000);
  
  // Print R0 values to Serial for logging
  Serial.println("=== CALIBRATION RESULTS ===");
  Serial.print("R0_MQ4 = "); Serial.println(R0_MQ4);
  Serial.print("R0_MQ135 = "); Serial.println(R0_MQ135);
  Serial.print("R0_MQ7 = "); Serial.println(R0_MQ7);
  Serial.print("R0_MQ136 = "); Serial.println(R0_MQ136);
  Serial.println("===========================");
}

void readAllSensors() {
  // Read BME280
  txData.temperature = bme.readTemperature();
  txData.humidity = bme.readHumidity();
  txData.pressure = bme.readPressure() / 100.0;
  
  // Read MH-Z19B CO2
  txData.co2 = readCO2();
  if (txData.co2 <= 0 || txData.co2 >= 5000) {
    // Try alternative method if first fails or returns 5000
    txData.co2 = readCO2Alternative();
  }
  
  // Read MQ sensors
  float mq4_rs = getRs(MQ4_PIN);
  float mq135_rs = getRs(MQ135_PIN);
  float mq7_rs = getRs(MQ7_PIN);
  float mq136_rs = getRs(MQ136_PIN);
  
  // Calculate PPM values using YOUR calibrated R0 values
  txData.ch4_ppm = 1000.0 * pow(mq4_rs / R0_MQ4, -2.366);
  txData.airq_ppm = 116.602 * pow(mq135_rs / R0_MQ135, -2.769);
  txData.co_ppm = 146.15 * pow(mq7_rs / R0_MQ7, -2.445);
  txData.h2s_ppm = 1000.0 * pow(mq136_rs / R0_MQ136, -2.056);
  
  txData.calibrated = sensorsCalibrated;
  

}

void updateTransmitterDisplay() {
  lcd.clear();
  
  switch (displayPage) {
    case 0:
      // Page 1: Environment + CO2
      lcd.setCursor(0, 0);
      lcd.print("T:");
      lcd.print(txData.temperature, 1);
      lcd.print("C H:");
      lcd.print(txData.humidity, 0);
      lcd.print("%");
      
      lcd.setCursor(0, 1);
      if (txData.co2 > 0 && txData.co2 < 5000) {
        lcd.print("CO2:");
        lcd.print(txData.co2);
        lcd.print("ppm P:");
        lcd.print(txData.pressure, 0);
      } else {
        lcd.print("CO2:ERROR");
      }
      break;
      
    case 1:
      // Page 2: Gases
      lcd.setCursor(0, 0);
      lcd.print("CH4:");
      lcd.print(txData.ch4_ppm, 1);
      lcd.print(" CO:");
      lcd.print(txData.co_ppm, 1);
      
      lcd.setCursor(0, 1);
      lcd.print("H2S:");
      lcd.print(txData.h2s_ppm, 2);
      lcd.print(" AQ:");
      lcd.print(txData.airq_ppm, 0);
      break;
      
    case 2:
      // Page 3: Status
      lcd.setCursor(0, 0);
      lcd.print("Cal:");
      lcd.print(sensorsCalibrated ? "YES" : "NO");
      
      lcd.setCursor(8, 0);
      lcd.print("RF:TX");
      
      lcd.setCursor(0, 1);
      lcd.print("Time:");
     
      lcd.print("s ");
      
      if (txData.co2 > 0 && txData.co2 < 5000) {
        lcd.print(txData.co2);
        lcd.print("ppm");
      }
      break;
  }
}

void printCSVData() {
  // Print CSV header only once
  if (!headerPrinted) {
    Serial.println("Time(ms),Temperature(C),Humidity(%),Pressure(hPa),CO2(ppm),Methane(CH4),AirQuality,CO(CarbonMonoxide),H2S,Calibrated");
    headerPrinted = true;
  }
  
  // Print data row - FORMAT UNCHANGED for Excel compatibility
 
  Serial.print(txData.temperature, 1); Serial.print(",");
  Serial.print(txData.humidity, 0); Serial.print(",");
  Serial.print(txData.pressure, 0); Serial.print(",");
  
  // Print CO2 (handle error case)
  if (txData.co2 > 0 && txData.co2 < 5000) {
    Serial.print(txData.co2);
  } else {
    Serial.print("ERROR");
  }
  Serial.print(",");
  
  Serial.print(txData.ch4_ppm, 1); Serial.print(",");
  Serial.print(txData.airq_ppm, 0); Serial.print(",");
  Serial.print(txData.co_ppm, 1); Serial.print(",");
  Serial.print(txData.h2s_ppm, 2); Serial.print(",");
  Serial.print(txData.calibrated ? "YES" : "NO");
  Serial.println();
}


  void loop()
{
    if (millis() - lastSendTime >= sendInterval)
    {
        lastSendTime = millis();

        // Read all sensors
        readAllSensors();

        // Send NRF packet
        bool success = radio.write(&txData, sizeof(txData));
        radio.startListening();

unsigned long start = millis();

while(millis() - start < 500)
{
    if(radio.available())
    {
        radio.read(&predictionPacket,
                   sizeof(predictionPacket));

        Serial.print("Prediction: ");
        Serial.println(predictionPacket.risk);

        if(predictionPacket.risk == 0)
        {
            digitalWrite(GREEN_LED,HIGH);
            digitalWrite(YELLOW_LED,LOW);
            digitalWrite(RED_LED,LOW);
        }

        else if(predictionPacket.risk == 1)
        {
            digitalWrite(GREEN_LED,LOW);
            digitalWrite(YELLOW_LED,HIGH);
            digitalWrite(RED_LED,LOW);
        }

        else if(predictionPacket.risk == 2)
        {
            digitalWrite(GREEN_LED,LOW);
            digitalWrite(YELLOW_LED,LOW);
            digitalWrite(RED_LED,HIGH);
        }

        break;
    }
}

radio.stopListening();
        if(success)
        {
            Serial.println("NRF SEND SUCCESS");
        }
        else
        {
            Serial.println("NRF SEND FAILED");
        }

        // Print sensor data
        printCSVData();

        // Update LCD
        updateTransmitterDisplay();
    }

    // Change LCD page every 3 seconds
    if (millis() - lastDisplayUpdate >= displayInterval)
    {
        lastDisplayUpdate = millis();
        displayPage = (displayPage + 1) % maxPages;
    }
}