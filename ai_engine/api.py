from flask import Flask, request, jsonify
from flask_cors import CORS
import joblib
import pandas as pd

app = Flask(__name__)
CORS(app) # Biar Laravel bisa akses tanpa diblokir sistem keamanan browser

print("Memuat Model Random Forest...")
# Load otak AI yang tadi sudah kita training
rf_model = joblib.load('model_random_forest.joblib')
print("Model berhasil dimuat! Server API siap menerima request.")

@app.route('/predict', methods=['POST'])
def predict_lonjakan():
    try:
        # 1. Terima data (JSON) yang dikirim dari Laravel
        data = request.get_json()
        
        # 2. Susun data menjadi format yang dikenali oleh Model kita tadi
        input_data = pd.DataFrame([{
            'harga': data['harga'],
            'harga_kemarin': data['harga_kemarin'],
            'selisih_harga': data['selisih_harga'],
            'persentase_perubahan': data['persentase_perubahan'],
            'ma_7': data['ma_7']
        }])
        
        # 3. Lakukan prediksi!
        hasil_prediksi = rf_model.predict(input_data)[0]
        
        # 4. Kirim balik jawabannya ke Laravel
        return jsonify({
            'status': 'success',
            'pesan': 'Prediksi berhasil',
            'prediksi_lonjakan': int(hasil_prediksi) # 1 = Lonjakan, 0 = Aman
        })

    except Exception as e:
        return jsonify({
            'status': 'error',
            'pesan': str(e)
        }), 400

if __name__ == '__main__':
    # Jalankan server mini Flask di port 5000
    app.run(host='127.0.0.1', port=5000, debug=True)