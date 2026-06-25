import sys
import os
import pandas as pd
import numpy as np
import mysql.connector
from sklearn.ensemble import RandomForestClassifier
from sklearn.model_selection import train_test_split
from sklearn.metrics import accuracy_score, precision_score, recall_score, confusion_matrix
import joblib
import matplotlib.pyplot as plt
import seaborn as sns
import json
import warnings
from datetime import datetime

warnings.filterwarnings('ignore')

def log_progress(pesan):
    print(pesan, flush=True)

try:
    log_progress("1. Membangun koneksi otomatis ke basis data MySQL...")
    db = mysql.connector.connect(
        host="127.0.0.1",
        user="root",
        password="",
        database="db_skripsi_pangan"
    )

    query = """
    SELECT h.tanggal, k.nama_komoditas, p.nama_provinsi, h.harga 
    FROM harga_pangan h
    JOIN komoditas k ON h.komoditas_id = k.id
    JOIN provinsi p ON h.provinsi_id = p.id
    ORDER BY p.nama_provinsi, k.nama_komoditas, h.tanggal
    """
    df = pd.read_sql(query, con=db)

    if df.empty:
        log_progress("Dataset kosong. Otomatisasi pelatihan dibatalkan.")
        sys.exit(1)

    log_progress("2. Mengeksekusi Feature Engineering dan perhitungan pergerakan...")
    df['tanggal'] = pd.to_datetime(df['tanggal'])
    df['harga_kemarin'] = df.groupby(['nama_provinsi', 'nama_komoditas'])['harga'].shift(1)
    df['selisih_harga'] = df['harga'] - df['harga_kemarin']
    df['persentase_perubahan'] = (df['selisih_harga'] / df['harga_kemarin']) * 100
    df['ma_7'] = df.groupby(['nama_provinsi', 'nama_komoditas'])['harga'].transform(lambda x: x.rolling(window=7, min_periods=1).mean())

    THRESHOLD = 2.0
    df['status_lonjakan_hari_ini'] = np.where(df['persentase_perubahan'] > THRESHOLD, 1, 0)
    df['target_besok'] = df.groupby(['nama_provinsi', 'nama_komoditas'])['status_lonjakan_hari_ini'].shift(-1)

    df.dropna(inplace=True)
    df = df.sort_values(by='tanggal').reset_index(drop=True)

    log_progress("3. Memisahkan struktur data untuk tahap komputasi dan pengujian...")
    X = df[['harga', 'harga_kemarin', 'selisih_harga', 'persentase_perubahan', 'ma_7']]
    y = df['target_besok']
    X_train, X_test, y_train, y_test = train_test_split(X, y, test_size=0.2, shuffle=False)
    
    jumlah_uji = len(X_test)
    log_progress(f"Jumlah data yang dialokasikan untuk pengujian: {jumlah_uji} baris.")

    log_progress("4. Memulai otomatisasi pelatihan algoritma Random Forest...")
    rf_model = RandomForestClassifier(n_estimators=100, max_depth=15, class_weight='balanced', random_state=42)
    rf_model.fit(X_train, y_train)

    log_progress("5. Mengalkulasi metrik akurasi dan presisi model...")
    y_pred = rf_model.predict(X_test)
    acc = accuracy_score(y_test, y_pred) * 100
    prec = precision_score(y_test, y_pred, zero_division=0) * 100
    rec = recall_score(y_test, y_pred, zero_division=0) * 100

    waktu_sekarang = datetime.now()
    format_waktu = waktu_sekarang.strftime("%Y%m%d_%H%M%S")
    nama_file_model = f'model_rf_{format_waktu}.joblib'
    nama_file_gambar = f'cm_{format_waktu}.png'

    log_progress("6. Mengekspor otak buatan ke dalam berkas sistem yang unik...")
    model_path = os.path.join(os.path.dirname(__file__), nama_file_model)
    joblib.dump(rf_model, model_path)

    log_progress("7. Membangun visualisasi matriks evaluasi secara seketika...")
    cm = confusion_matrix(y_test, y_pred)
    labels = ['Harga Stabil (0)', 'Lonjakan (1)']

    plt.figure(figsize=(8, 6))
    sns.heatmap(cm, annot=True, fmt='d', cmap='Blues', xticklabels=labels, yticklabels=labels, annot_kws={"size": 14, "weight": "bold"})
    plt.title('Confusion Matrix - Random Forest', fontsize=16, pad=20, fontweight='bold')
    plt.xlabel('Prediksi Sistem', fontsize=12, labelpad=15, fontweight='bold')
    plt.ylabel('Kondisi Aktual', fontsize=12, labelpad=15, fontweight='bold')

    image_dir = os.path.join(os.path.dirname(__file__), '../public/images')
    os.makedirs(image_dir, exist_ok=True)
    jalur_simpan_gambar = os.path.join(image_dir, nama_file_gambar)
    plt.savefig(jalur_simpan_gambar, dpi=300, bbox_inches='tight')

    log_progress("8. Menyimpan riwayat pelatihan ke dalam basis data...")
    kursor = db.cursor()
    kueri_simpan = "INSERT INTO riwayat_pelatihan (waktu_pelatihan, akurasi, presisi, recall, jumlah_data_uji, file_model, file_gambar) VALUES (%s, %s, %s, %s, %s, %s, %s)"
    nilai_simpan = (waktu_sekarang, round(acc, 2), round(prec, 2), round(rec, 2), jumlah_uji, nama_file_model, nama_file_gambar)
    kursor.execute(kueri_simpan, nilai_simpan)
    db.commit()
    kursor.close()
    db.close()

    hasil_akhir = {
        "status": "success",
        "accuracy": round(acc, 2),
        "precision": round(prec, 2),
        "recall": round(rec, 2)
    }

    log_progress("Proses pelatihan dan pencatatan riwayat berhasil diselesaikan secara paripurna.")
    print("###HASIL_EVALUASI###", flush=True)
    print(json.dumps(hasil_akhir), flush=True)

except Exception as e:
    log_progress(f"Terjadi interupsi pada sistem komputasi: {str(e)}")
    sys.exit(1)