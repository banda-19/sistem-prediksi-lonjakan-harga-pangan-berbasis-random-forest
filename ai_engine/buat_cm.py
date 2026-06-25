import matplotlib.pyplot as plt
import seaborn as sns
import numpy as np

# 1. Masukkan angka asli dari hasil perhitungan evaluasimu
# Format: [[True Negative, False Positive], [False Negative, True Positive]]
cm = np.array([[81258, 27086], 
               [2123, 2702]])

# 2. Siapkan label untuk sumbu X dan Y
labels = ['Harga Stabil (0)', 'Lonjakan (1)']

# 3. Menggambar Heatmap yang elegan untuk Jurnal
plt.figure(figsize=(8, 6))
sns.heatmap(cm, annot=True, fmt='d', cmap='Blues', 
            xticklabels=labels, yticklabels=labels,
            annot_kws={"size": 14, "weight": "bold"}) # Memperbesar angka

# 4. Merapikan Judul dan Label Sumbu
plt.title('Confusion Matrix - Random Forest\n(Early Warning System)', fontsize=16, pad=20, fontweight='bold')
plt.xlabel('Prediksi Sistem (Predicted Label)', fontsize=12, labelpad=15, fontweight='bold')
plt.ylabel('Kondisi Aktual (True Label)', fontsize=12, labelpad=15, fontweight='bold')

# 5. Simpan ke dalam format gambar resolusi tinggi (PNG)
nama_file = 'confusion_matrix_jurnal.png'
plt.savefig(nama_file, dpi=300, bbox_inches='tight')
print(f"✅ Selesai! Gambar berhasil disimpan sebagai '{nama_file}'")

# (Opsional) Jika kamu pakai Jupyter Notebook, ini akan menampilkannya
plt.show()