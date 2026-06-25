import pandas as pd
import numpy as np
import matplotlib.pyplot as plt
import seaborn as sns
import mysql.connector
from sklearn.ensemble import RandomForestClassifier

print("Mengambil data dari database...")
db = mysql.connector.connect(
    host="127.0.0.1", user="root", password="", database="db_skripsi_pangan"
)
query = """
SELECT h.tanggal, k.nama_komoditas, p.nama_provinsi, h.harga 
FROM harga_pangan h
JOIN komoditas k ON h.komoditas_id = k.id
JOIN provinsi p ON h.provinsi_id = p.id
ORDER BY p.nama_provinsi, k.nama_komoditas, h.tanggal
"""
df = pd.read_sql(query, con=db)

# Preprocessing sesuai aslimu
df['tanggal'] = pd.to_datetime(df['tanggal'])
df['harga_kemarin'] = df.groupby(['nama_provinsi', 'nama_komoditas'])['harga'].shift(1)
df['selisih_harga'] = df['harga'] - df['harga_kemarin']
df['persentase_perubahan'] = (df['selisih_harga'] / df['harga_kemarin']) * 100
df['ma_7'] = df.groupby(['nama_provinsi', 'nama_komoditas'])['harga'].transform(lambda x: x.rolling(window=7, min_periods=1).mean())

df['status_lonjakan_hari_ini'] = np.where(df['persentase_perubahan'] > 2.0, 1, 0)
df['target_besok'] = df.groupby(['nama_provinsi', 'nama_komoditas'])['status_lonjakan_hari_ini'].shift(-1)
df.dropna(inplace=True)

# Fitur dan Model
fitur = ['harga', 'harga_kemarin', 'selisih_harga', 'persentase_perubahan', 'ma_7']
X = df[fitur]
y = df['target_besok']

print("Melatih ulang model sebentar untuk ambil bobot fitur...")
rf_model = RandomForestClassifier(n_estimators=100, max_depth=15, class_weight='balanced', random_state=42)
rf_model.fit(X, y)

# Ambil Feature Importance
importances = rf_model.feature_importances_
feature_names = ['Harga Aktual', 'Harga Kemarin', 'Selisih Harga', 'Persentase Perubahan', 'Moving Average (MA-7)']

# Buat DataFrame untuk diurutkan
df_imp = pd.DataFrame({'Fitur': feature_names, 'Bobot': importances * 100})
df_imp = df_imp.sort_values(by='Bobot', ascending=False)

# Cetak angkanya di terminal
print("\n=== HASIL FEATURE IMPORTANCE ===")
for index, row in df_imp.iterrows():
    print(f"{row['Fitur']}: {row['Bobot']:.2f}%")

# Gambar Grafik Bar Chart
plt.figure(figsize=(10, 6))
sns.barplot(x='Bobot', y='Fitur', data=df_imp, palette='viridis')
plt.title('Tingkat Kepentingan Fitur (Feature Importance)\nPrediksi Lonjakan Harga Pangan', fontsize=14, fontweight='bold', pad=15)
plt.xlabel('Tingkat Kontribusi (%)', fontsize=12, fontweight='bold')
plt.ylabel('Variabel Prediktor', fontsize=12, fontweight='bold')

# Tambahkan angka di sebelah bar
for i, v in enumerate(df_imp['Bobot']):
    plt.text(v + 0.5, i, f"{v:.2f}%", color='black', va='center', fontweight='bold')

plt.xlim(0, max(df_imp['Bobot']) + 10)
plt.tight_layout()

nama_gambar = 'feature_importance_jurnal.png'
plt.savefig(nama_gambar, dpi=300)
print(f"\n✅ Selesai! Gambar grafik disimpan sebagai '{nama_gambar}'")