#include <ESP8266WiFi.h>
#include <ESP8266HTTPClient.h>
// #include <WiFiClientSecure.h> // WiFiClient kullanacağımız için bu satırı yoruma alabiliriz veya silebiliriz.
#include <WiFiClient.h>         // WiFiClient ekliyoruz (genellikle ESP8266WiFi.h ile gelir ama açıkça belirtmek iyi olabilir)
#include <ArduinoJson.h>
#include <NTPClient.h>
#include <WiFiUdp.h>
#include <Wire.h>
#include <LiquidCrystal_I2C.h>
#include <PCF8574.h>
#include <time.h>

const char* ssid = "samet";
const char* password = "samet36255";

LiquidCrystal_I2C lcd(0x27, 16, 2);
PCF8574 pcf8574(0x20);

const int kutuLedPinPCF[8] = {0, 1, 2, 3, 4, 5, 6, 7};
const int kutu9LedPin = D5;
const int kutu10LedPin = D6;
const int butonPin = D4;
const int buzzerPin = D7;

// --- DEĞİŞİKLİK 1: Sunucu Adı Güncellendi ---
const char* sunucuAdi = "192.168.78.26:8000";

// --- DEĞİŞİKLİK 2: API URL'leri HTTP olarak Güncellendi ---
String apiIlaclarUrl = "http://" + String(sunucuAdi) + "/api/ilaclar";
String apiAlindiBaseUrl = "http://" + String(sunucuAdi) + "/ilaclar";

const long gmtOffset_sec = 10800;
const int daylightOffset_sec = 0;
WiFiUDP ntpUDP;
NTPClient timeClient(ntpUDP, "pool.ntp.org", gmtOffset_sec, 60000);

struct IlacHatirlatma {
  String id;
  String ad;
  int kutu;
  String dozaj;
  bool ledYanikMi;
  bool kacirildiMi;
};

unsigned long sonApiKontrolZamani = 0;
const unsigned long apiKontrolAraligi = 10000;

const int MAX_AYNI_SAAT_ILAC = 5;
IlacHatirlatma aktifIlacListesi[MAX_AYNI_SAAT_ILAC];
int aktifIlacSayisi = 0;
int gosterilenIlacIndex = 0;

String mevcutLcdIlacId = "";
bool lcdGuncellendiManuel = false;
volatile bool butonBasildi = false;
volatile unsigned long sonButonZamani = 0;
const unsigned long debounceSuresi = 50;
volatile bool ilacAliniyorIslemiDevamEdiyor = false;

unsigned long buzzerPatternLastChangeTime = 0;
bool buzzerShouldBeActiveGlobal = false;
bool isBuzzerCurrentlySounding = false;
const unsigned long buzzerOnDuration = 1000;
const unsigned long buzzerOffInterval = 3000;

int getDayOfWeek() {
  time_t rawTime = timeClient.getEpochTime();
  struct tm * timeInfo = localtime(&rawTime);
  int wday = timeInfo->tm_wday;
  if (wday == 0) wday = 7;
  return wday;
}

void tekLedYak(int kutuNo) {
    if (kutuNo >= 1 && kutuNo <= 8) pcf8574.write(kutuLedPinPCF[kutuNo - 1], HIGH);
    else if (kutuNo == 9) digitalWrite(kutu9LedPin, HIGH);
    else if (kutuNo == 10) digitalWrite(kutu10LedPin, HIGH);
}

void tekLedSondur(int kutuNo) {
    if (kutuNo >= 1 && kutuNo <= 8) pcf8574.write(kutuLedPinPCF[kutuNo - 1], LOW);
    else if (kutuNo == 9) digitalWrite(kutu9LedPin, LOW);
    else if (kutuNo == 10) digitalWrite(kutu10LedPin, LOW);
}

void tumLedleriKapatVeSifirla() {
  Serial.println("Tum LED'ler kapatiliyor ve aktif ilac listesi sifirlaniyor.");
  for (int i = 0; i < 8; i++) pcf8574.write(kutuLedPinPCF[i], LOW);
  digitalWrite(kutu9LedPin, LOW);
  digitalWrite(kutu10LedPin, LOW);

  digitalWrite(buzzerPin, LOW);
  isBuzzerCurrentlySounding = false;
  buzzerShouldBeActiveGlobal = false;

  aktifIlacSayisi = 0;
  gosterilenIlacIndex = 0;
  mevcutLcdIlacId = "";
  lcdGuncellendiManuel = false;
}

void lcdVarsayilanGoster() {
  if (aktifIlacSayisi == 0 && !lcdGuncellendiManuel) {
    lcd.clear();
    String zamanStr = timeClient.getFormattedTime();
    String gunAdiTr[] = {"", "Pzt", "Sal", "Car", "Per", "Cum", "Cmt", "Paz"};
    int bugun = getDayOfWeek();
    lcd.setCursor(0, 0); lcd.print(zamanStr.substring(0, 5));
    lcd.setCursor(7, 0); if (bugun >= 1 && bugun <= 7) lcd.print(gunAdiTr[bugun]);
    lcd.setCursor(0, 1); lcd.print("Bekleniyor...");
  }
}

void lcdIlacGoster(const char* ad, int kutu, const char* dozaj, const String& ilacId, bool kacirildi) {
  lcd.clear();
  lcd.setCursor(0, 0);
  String ilacAdiGoster;
  if (kacirildi) {
    ilacAdiGoster = "(K)" + String(ad);
  } else {
    ilacAdiGoster = "Ilac:" + String(ad);
  }
  if (ilacAdiGoster.length() > 16) ilacAdiGoster = ilacAdiGoster.substring(0, 16);
  lcd.print(ilacAdiGoster);

  lcd.setCursor(0, 1);
  String altSatir = "K:" + String(kutu) + " Doz:" + String(dozaj);
  if (altSatir.length() > 16) altSatir = altSatir.substring(0, 16);
  lcd.print(altSatir);

  mevcutLcdIlacId = ilacId;
  Serial.print("LCD'ye Gosterilen Ilac ID: "); Serial.print(mevcutLcdIlacId);
  if(kacirildi) Serial.print(" (Kacirilmis)");
  Serial.println();
  lcdGuncellendiManuel = false;
}

void ICACHE_RAM_ATTR butonBasmaIsleyici() {
  if ((long)(millis() - sonButonZamani) >= debounceSuresi) {
    butonBasildi = true;
    sonButonZamani = millis();
  }
}

void setup() {
  Serial.begin(115200);
  Wire.begin();
  lcd.begin();
  lcd.setBacklight(1);
  lcd.print("Sistem Basliyor");
  Serial.println("\nSistem Basliyor...");

  pinMode(buzzerPin, OUTPUT);
  digitalWrite(buzzerPin, LOW);

  if (!pcf8574.begin()) {
    Serial.println("PCF8574 baslatilamadi!");
    lcd.clear(); lcd.print("PCF8574 HATA!");
    while (true);
  }
  Serial.println("PCF8574 baslatildi.");
  pcf8574.write8(0);

  pinMode(kutu9LedPin, OUTPUT);
  pinMode(kutu10LedPin, OUTPUT);
  digitalWrite(kutu9LedPin, LOW);
  digitalWrite(kutu10LedPin, LOW);

  pinMode(butonPin, INPUT_PULLUP);
  attachInterrupt(digitalPinToInterrupt(butonPin), butonBasmaIsleyici, FALLING);
  Serial.println("Buton kesmesi aktif.");

  tumLedleriKapatVeSifirla();

  lcd.setCursor(0, 1); lcd.print("WiFi Baglaniyor");
  Serial.print("WiFi'ye baglaniliyor...");
  WiFi.begin(ssid, password);
  int wifiRetryCount = 0;
  while (WiFi.status() != WL_CONNECTED) {
    delay(500); Serial.print("."); lcd.print(".");
    wifiRetryCount++;
    if (wifiRetryCount > 20) {
        Serial.println("WiFi baglantisi kurulamadi, ESP yeniden baslatiliyor.");
        ESP.restart();
    }
  }
  Serial.println("\nWiFi baglandi!"); Serial.print("IP Adresi: "); Serial.println(WiFi.localIP());
  lcd.clear(); lcd.print("WiFi Baglandi"); lcd.setCursor(0,1); lcd.print(WiFi.localIP()); delay(1500);

  timeClient.begin();
  if(timeClient.forceUpdate()){
    Serial.println("Zaman Alindi.");
  } else {
    Serial.println("Zaman alinamadi!");
    lcd.clear(); lcd.print("NTP HATA!"); delay(2000);
  }

  lcd.clear(); lcd.print("Sistem Hazir"); delay(1000);
  lcdVarsayilanGoster();
}

void loop() {
  if (WiFi.status() != WL_CONNECTED) {
    Serial.println("WiFi baglantisi koptu! Yeniden baslatiliyor...");
    ESP.restart();
  }
  timeClient.update();

  if (buzzerShouldBeActiveGlobal) {
    unsigned long currentTime = millis();
    if (isBuzzerCurrentlySounding) {
      if (currentTime - buzzerPatternLastChangeTime >= buzzerOnDuration) {
        digitalWrite(buzzerPin, LOW);
        isBuzzerCurrentlySounding = false;
        buzzerPatternLastChangeTime = currentTime;
        Serial.println("Buzzer KAPALI (desen)");
      }
    } else {
      if (currentTime - buzzerPatternLastChangeTime >= buzzerOffInterval) {
        if (aktifIlacSayisi > 0) {
          digitalWrite(buzzerPin, HIGH);
          isBuzzerCurrentlySounding = true;
          buzzerPatternLastChangeTime = currentTime;
          Serial.println("Buzzer ACIK (desen)");
        } else {
          Serial.println("Buzzer deseni: Aktif ilaç yok, genel buzzer işareti durduruluyor.");
          buzzerShouldBeActiveGlobal = false;
        }
      }
    }
  } else {
    if (isBuzzerCurrentlySounding) {
      digitalWrite(buzzerPin, LOW);
      isBuzzerCurrentlySounding = false;
      Serial.println("Buzzer KAPALI (genel işaret devre dışı)");
    }
  }

  if (butonBasildi) {
    if (!ilacAliniyorIslemiDevamEdiyor) {
      ilacAliniyorIslemiDevamEdiyor = true;
      butonBasildi = false;

      Serial.println(">>> Butona Basildi! 'Alindi' islemi baslatiliyor. <<<");

      if (aktifIlacSayisi > 0 && mevcutLcdIlacId != "" && mevcutLcdIlacId != "0") {
        String islenecekIlacId = mevcutLcdIlacId;

        Serial.print("Aktif LCD Ilac ID: "); Serial.println(islenecekIlacId);
        Serial.println("Alindi istegi gonderiliyor...");
        lcd.clear();
        lcd.print("Gonderiliyor...");
        lcdGuncellendiManuel = true;

        HTTPClient httpUpdate;
        // --- DEĞİŞİKLİK 3: WiFiClientSecure -> WiFiClient ---
        WiFiClient clientUpdate;
        // clientUpdate.setInsecure(); // HTTP için bu satıra gerek yok, kaldırıldı.

        String updateUrl = apiAlindiBaseUrl + "/" + islenecekIlacId + "/alindi";
        Serial.print("Alindi URL: "); Serial.println(updateUrl);

        bool istekBasarili = false;
        // --- DEĞİŞİKLİK 3 (devam): clientUpdate kullanılıyor ---
        if (httpUpdate.begin(clientUpdate, updateUrl)) {
          httpUpdate.addHeader("Content-Type", "application/json");
          httpUpdate.setTimeout(10000);
          int httpCodeUpdate = httpUpdate.sendRequest("PATCH", "");

          if (httpCodeUpdate > 0 && httpCodeUpdate < 400) {
            Serial.printf("Alindi istegi basarili, Kod: %d\n", httpCodeUpdate);
            istekBasarili = true;
          } else {
            Serial.printf("Alindi istegi hatasi, Kod: %d\n", httpCodeUpdate);
            Serial.println("Hata: " + httpUpdate.errorToString(httpCodeUpdate));
            lcd.clear(); lcd.print("Gonderme Hatasi");
            lcd.setCursor(0,1);
            String hataMesaji = "Kod: " + String(httpCodeUpdate);
            if(hataMesaji.length() > 16) hataMesaji = hataMesaji.substring(0,16);
            lcd.print(hataMesaji);
          }
          httpUpdate.end();
        } else {
          // --- DEĞİŞİKLİK 3 (devam): Hata mesajı güncellendi ---
          Serial.println("Alindi istegi icin HTTP baglantisi kurulamadi!");
          lcd.clear(); lcd.print("HTTP Gunc. Yok");
        }

        if (istekBasarili) {
          int bulunanIndex = -1;
          for (int i = 0; i < aktifIlacSayisi; i++) {
            if (aktifIlacListesi[i].id == islenecekIlacId) {
              tekLedSondur(aktifIlacListesi[i].kutu);
              bulunanIndex = i;
              Serial.print("Ilac (ID: "); Serial.print(islenecekIlacId); Serial.println(") alindi olarak isaretlendi, LED sonduruldu.");
              break;
            }
          }

          if (bulunanIndex != -1) {
            for (int i = bulunanIndex; i < aktifIlacSayisi - 1; i++) {
              aktifIlacListesi[i] = aktifIlacListesi[i+1];
            }
            aktifIlacSayisi--;
          }

          if (aktifIlacSayisi == 0) {
            Serial.println("Kalan aktif ilac yok.");
            lcd.clear(); lcd.print("Ilac Alindi :)");
            tumLedleriKapatVeSifirla();
            lcdVarsayilanGoster();
          } else {
            Serial.print(aktifIlacSayisi); Serial.println(" adet ilac kaldi.");
            lcd.clear(); lcd.print("Ilac Alindi");
            lcd.setCursor(0,1); lcd.print("Kalan: " + String(aktifIlacSayisi));
            gosterilenIlacIndex = 0;
            lcdIlacGoster(aktifIlacListesi[gosterilenIlacIndex].ad.c_str(), aktifIlacListesi[gosterilenIlacIndex].kutu, aktifIlacListesi[gosterilenIlacIndex].dozaj.c_str(), aktifIlacListesi[gosterilenIlacIndex].id, aktifIlacListesi[gosterilenIlacIndex].kacirildiMi);
          }
        } else { // istekBasarili false ise
          if(aktifIlacSayisi > 0 && islenecekIlacId != "") {
            bool ilacBulunduEkrandaGosterilecek = false;
            for(int i=0; i < aktifIlacSayisi; ++i){
                if(aktifIlacListesi[i].id == islenecekIlacId && aktifIlacListesi[i].ledYanikMi){
                    gosterilenIlacIndex = i;
                    ilacBulunduEkrandaGosterilecek = true;
                    break;
                }
            }
            if(ilacBulunduEkrandaGosterilecek){
                 lcdIlacGoster(aktifIlacListesi[gosterilenIlacIndex].ad.c_str(), aktifIlacListesi[gosterilenIlacIndex].kutu, aktifIlacListesi[gosterilenIlacIndex].dozaj.c_str(), aktifIlacListesi[gosterilenIlacIndex].id, aktifIlacListesi[gosterilenIlacIndex].kacirildiMi);
            } else if (aktifIlacSayisi > 0) {
                gosterilenIlacIndex = 0; // Hata durumunda ilk ilaca dön
                lcdIlacGoster(aktifIlacListesi[gosterilenIlacIndex].ad.c_str(), aktifIlacListesi[gosterilenIlacIndex].kutu, aktifIlacListesi[gosterilenIlacIndex].dozaj.c_str(), aktifIlacListesi[gosterilenIlacIndex].id, aktifIlacListesi[gosterilenIlacIndex].kacirildiMi);
            } else {
                lcdVarsayilanGoster();
            }
          } else {
            lcdVarsayilanGoster();
          }
        }
      } else {
        Serial.println("Butona basildi ancak aktif (LCD'de gosterilen) ilac yok veya ilac ID gecersiz.");
      }

      lcdGuncellendiManuel = false;
      ilacAliniyorIslemiDevamEdiyor = false;
      Serial.println("'Alindi' islemi tamamladi. Kilit serbest birakildi.");

    } else {
      butonBasildi = false;
      Serial.println("Butona basildi ancak baska bir 'alindi' islemi zaten devam ediyor. Bu basim yoksayildi.");
    }
  }

  if (millis() - sonApiKontrolZamani > apiKontrolAraligi) {
    sonApiKontrolZamani = millis();
    Serial.println("\n------------------------------");
    Serial.print(timeClient.getFormattedTime()); Serial.println(" - API Kontrol Zamani Geldi!");

    if (WiFi.status() == WL_CONNECTED) {
      HTTPClient http;
      // --- DEĞİŞİKLİK 4: WiFiClientSecure -> WiFiClient ---
      WiFiClient client;
      // client.setInsecure(); // HTTP için bu satıra gerek yok, kaldırıldı.

      Serial.print("API URL: "); Serial.println(apiIlaclarUrl);
      // --- DEĞİŞİKLİK 4 (devam): client kullanılıyor ---
      if (http.begin(client, apiIlaclarUrl)) {
        http.setTimeout(15000);
        int httpCode = http.GET();

        if (httpCode > 0) {
          if (httpCode == HTTP_CODE_OK) {
            String payload = http.getString();
            Serial.println("API Yaniti:"); Serial.println(payload);
            DynamicJsonDocument doc(4096);
            DeserializationError error = deserializeJson(doc, payload);

            if (error) {
              Serial.print("deserializeJson() basarisiz: "); Serial.println(error.c_str());
            } else {
              JsonArray ilaclar = doc["ilaclar"].as<JsonArray>();
              int bugun = getDayOfWeek();
              String simdikiSaat = timeClient.getFormattedTime().substring(0, 5);
              Serial.print("Bugun: "); Serial.print(bugun); Serial.print(" - Simdiki Saat: "); Serial.println(simdikiSaat);

              IlacHatirlatma tempTamZamanindaListesi[MAX_AYNI_SAAT_ILAC];
              int tempTamZamanindaSayisi = 0;
              IlacHatirlatma tempKacirilmisListesi[MAX_AYNI_SAAT_ILAC * 2];
              int tempKacirilmisSayisi = 0;

              for (JsonObject ilac_json : ilaclar) {
                bool alindi = ilac_json["alindi"];
                int gun_sira = ilac_json["gun_sira"];

                if (!alindi && gun_sira == bugun) {
                  const char* saat_str = ilac_json["saat"];
                  if (saat_str) {
                    String id_str = String(ilac_json["id"].as<int>());
                    String ad_str = ilac_json["ad"].as<String>();
                    int kutu_int = ilac_json["kutu"];
                    String dozaj_str = ilac_json["dozaj"].as<String>();
                    int saatKarsilastirma = strcmp(saat_str, simdikiSaat.c_str());

                    if (saatKarsilastirma == 0) { // Tam zamanında
                      if (tempTamZamanindaSayisi < MAX_AYNI_SAAT_ILAC) {
                        tempTamZamanindaListesi[tempTamZamanindaSayisi].id = id_str;
                        tempTamZamanindaListesi[tempTamZamanindaSayisi].ad = ad_str;
                        tempTamZamanindaListesi[tempTamZamanindaSayisi].kutu = kutu_int;
                        tempTamZamanindaListesi[tempTamZamanindaSayisi].dozaj = dozaj_str;
                        tempTamZamanindaListesi[tempTamZamanindaSayisi].ledYanikMi = true;
                        tempTamZamanindaListesi[tempTamZamanindaSayisi].kacirildiMi = false;
                        tempTamZamanindaSayisi++;
                      }
                    } else if (saatKarsilastirma < 0) { // Kaçırılmış
                      if (tempKacirilmisSayisi < (MAX_AYNI_SAAT_ILAC * 2) ) {
                        tempKacirilmisListesi[tempKacirilmisSayisi].id = id_str;
                        tempKacirilmisListesi[tempKacirilmisSayisi].ad = ad_str;
                        tempKacirilmisListesi[tempKacirilmisSayisi].kutu = kutu_int;
                        tempKacirilmisListesi[tempKacirilmisSayisi].dozaj = dozaj_str;
                        tempKacirilmisListesi[tempKacirilmisSayisi].ledYanikMi = true;
                        tempKacirilmisListesi[tempKacirilmisSayisi].kacirildiMi = true;
                        tempKacirilmisSayisi++;
                      }
                    }
                  }
                }
              }
              
              IlacHatirlatma newApiBasedActiveList[MAX_AYNI_SAAT_ILAC];
              int newApiBasedActiveCount = 0;

              // Önce tam zamanında olanları, sonra kaçırılmışları ekle (eğer tam zamanında yoksa)
              if (tempTamZamanindaSayisi > 0) {
                  Serial.print(tempTamZamanindaSayisi); Serial.println(" adet tam zamaninda ilac bulundu (API).");
                  for (int i = 0; i < tempTamZamanindaSayisi && newApiBasedActiveCount < MAX_AYNI_SAAT_ILAC; i++) {
                      newApiBasedActiveList[newApiBasedActiveCount++] = tempTamZamanindaListesi[i];
                  }
              } else if (tempKacirilmisSayisi > 0) { // Sadece tam zamanında ilaç yoksa kaçırılmışları ana listeye al
                  Serial.print(tempKacirilmisSayisi); Serial.println(" adet kacirilmis ilac bulundu (API).");
                  for (int i = 0; i < tempKacirilmisSayisi && newApiBasedActiveCount < MAX_AYNI_SAAT_ILAC; i++) {
                      newApiBasedActiveList[newApiBasedActiveCount++] = tempKacirilmisListesi[i];
                  }
              }

              if (newApiBasedActiveCount > 0) {
                  tumLedleriKapatVeSifirla(); // Önce mevcut durumu temizle

                  aktifIlacSayisi = newApiBasedActiveCount;
                  for (int i = 0; i < aktifIlacSayisi; i++) {
                      aktifIlacListesi[i] = newApiBasedActiveList[i];
                      tekLedYak(aktifIlacListesi[i].kutu);
                  }

                  gosterilenIlacIndex = 0;
                  lcdIlacGoster(aktifIlacListesi[gosterilenIlacIndex].ad.c_str(), aktifIlacListesi[gosterilenIlacIndex].kutu, aktifIlacListesi[gosterilenIlacIndex].dozaj.c_str(), aktifIlacListesi[gosterilenIlacIndex].id, aktifIlacListesi[gosterilenIlacIndex].kacirildiMi);
                  
                  Serial.println("API'den yeni/guncel ilac listesi alindi, buzzer deseni baslatiliyor.");
                  buzzerShouldBeActiveGlobal = true;
                  digitalWrite(buzzerPin, HIGH); // Buzzer'ı hemen başlat
                  isBuzzerCurrentlySounding = true;
                  buzzerPatternLastChangeTime = millis();

              } else { // API'den gelen aktif (ne tam zamanında ne de kaçırılmış) ilaç yoksa
                  if (aktifIlacSayisi > 0) { // Ama yerelde hala aktif ilaç varsa (bu durum bir önceki API kontrolünden kalmış olabilir)
                      Serial.println("API'ye gore aktif ilac yok, mevcut yerel aktif ilaclar ve buzzer kapatiliyor.");
                      tumLedleriKapatVeSifirla();
                      lcdVarsayilanGoster();
                  } else {
                      Serial.println("API'den ve yerelden aktif ilac yok.");
                       if (buzzerShouldBeActiveGlobal || isBuzzerCurrentlySounding) { // Ekstra kontrol, buzzer açıksa kapat
                            digitalWrite(buzzerPin, LOW);
                            isBuzzerCurrentlySounding = false;
                            buzzerShouldBeActiveGlobal = false;
                        }
                      lcdVarsayilanGoster();
                  }
              }
            }
          } else {
            Serial.printf("API GET istegi basarisiz, HTTP Kodu: %d\n", httpCode);
            Serial.println("Hata: " + http.errorToString(httpCode));
            if (aktifIlacSayisi == 0) lcdVarsayilanGoster(); // API hatasında da varsayılana dön
          }
        } else {
            Serial.printf("API GET istegi hatasi (baglanti vb.): %s\n", http.errorToString(httpCode).c_str());
            if (aktifIlacSayisi == 0) lcdVarsayilanGoster(); // API hatasında da varsayılana dön
        }
        http.end();
      } else {
        // --- DEĞİŞİKLİK 4 (devam): Hata mesajı güncellendi ---
        Serial.println("API icin HTTP baglantisi kurulamadi!");
        if (aktifIlacSayisi == 0) lcdVarsayilanGoster(); // API hatasında da varsayılana dön
      }
    } else {
      Serial.println("API Kontrolu: WiFi bagli degil!");
      if (aktifIlacSayisi == 0) lcdVarsayilanGoster(); // WiFi yoksa varsayılana dön
    }
    Serial.println("------------------------------\n");
  }

  if (aktifIlacSayisi == 0 && !lcdGuncellendiManuel) {
    lcdVarsayilanGoster();
  }
}