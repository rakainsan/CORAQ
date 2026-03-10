# CORAQ (Continuous Observation, Remote Analysis, and Quantification)

CORAQ adalah sistem pemantauan limbah cerdas berbasis IoT yang mengintegrasikan pemantauan _real-time_, analisis statistik, dan kecerdasan buatan (Machine Learning) untuk memprediksi volume limbah dan mendeteksi anomali pada kualitas air limbah industri.

## 🚀 Fitur Utama
- **Monitoring Real-time**: Visualisasi data sensor pH, Suhu, dan Kekeruhan (NTU) dari berbagai titik (Bak 1 & Bak 4).
- **Dashboard Status**: Indikator status limbah otomatis (Normal, Waspada, Bahaya) berdasarkan ambang batas baku mutu.
- **Rekomendasi Pintar**: Memberikan saran tindakan konkrit berdasarkan kondisi limbah saat ini.
- **Prediksi Machine Learning**: 
    - **SVR (Support Vector Regression)** untuk meramalkan volume limbah di masa depan.
    - **OCSVM (One-Class SVM)** untuk mendeteksi anomali pada sensor.
- **Grafik Tren**: Visualisasi histori data sensor dengan filter Mingguan, Bulanan, Tahunan, dan Rentang Kustom.
- **Laporan PDF**: Ekspor histori data sensor dan hasil prediksi ke format PDF.

---

## 🛠️ Arsitektur Teknologi

### 1. Web Application (Main)
- **Framework**: Laravel 11.x
- **Database**: MySQL
- **Frontend**: Tailwind CSS, Chart.js, Vite
- **Plugin Grafik**: `chartjs-plugin-annotation` (untuk garis threshold)

### 2. Machine Learning Engine
- **Framework**: Flask (Python)
- **Library**: Scikit-Learn, Pandas, NumPy, Joblib
- **API**: Terintegrasi via REST API ke Laravel

---

## 📡 Prasyarat Instalasi
Pastikan perangkat Anda sudah terinstal:
- PHP >= 8.2
- Composer
- Node.js & NPM
- MySQL
- Python 3.9+ & Pip

---

## ⚙️ Langkah Instalasi

### 1. Persiapan Web (Laravel)
1. Salin file `.env.example` menjadi `.env`:
   ```bash
   cp .env.example .env
   ```
2. Instal dependensi PHP:
   ```bash
   composer install
   ```
3. Instal dependensi Frontend:
   ```bash
   npm install
   ```
4. Generate App Key:
   ```bash
   php artisan key:generate
   ```
5. Konfigurasi Database di `.env`:
   ```env
   DB_DATABASE=nama_db_anda
   DB_USERNAME=root
   DB_PASSWORD=
   
   # Konfigurasi URL API ML (Penting)
   ML_API_URL=http://localhost:5000
   ```
6. Jalankan Migrasi dan Seeding (Opsional):
   ```bash
   php artisan migrate --seed
   ```

### 2. Persiapan ML Engine (Flask)
1. Masuk ke direktori `API-ML`:
   ```bash
   cd API-ML
   ```
2. Instal dependensi Python:
   ```bash
   pip install -r requirements.txt
   ```

---

## 🏃 Cara Menjalankan Aplikasi

Anda perlu menjalankan **tiga terminal** secara bersamaan:

### Terminal 1: Laravel Server
```bash
php artisan serve
```
Aplikasi akan berjalan di: `http://localhost:8000`

### Terminal 2: ML Engine (Flask)
```bash
cd API-ML
python app.py
```
API Machine Learning akan berjalan di: `http://localhost:5000`

### Terminal 3: Vite (Frontend Assets)
```bash
npm run dev
```

---

## 📊 Ambang Batas (Threshold) Baku Mutu
Sistem menggunakan standar berikut untuk penilaian otomatis:
- **pH Air**: Aman di rentang 6 - 9.
- **Suhu**: Maksimal 31°C (Normal), Peringatan di atas 31°C.
- **Kekeruhan**: Maksimal 5 NTU (Jernih).

---

## 📂 Struktur Folder Utama
- `app/Http/Controllers/`: Logika backend dan integrasi API ML.
- `resources/views/`: Tampilan _blade_ (Dashboard, Monitoring, Prediksi).
- `routes/`: Definisi URL web dan API.
- `API-ML/`: Source code pendukung Machine Learning (Python).
- `API-ML/models/`: File model `.joblib` (SVR & OCSVM).

---
**CORAQ System Team @ 2026**
