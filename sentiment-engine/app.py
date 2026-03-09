from flask import Flask, request, jsonify
import pickle
from preprocessing import clean_text

app = Flask(__name__)

# Load model SVM yang sudah dilatih (contoh: model.pkl)
# Di sini kita buat model dummy untuk demonstrasi.
# Sebenarnya Anda perlu melatih model dengan data dan menyimpannya.
# Untuk contoh, kita buat fungsi sederhana berdasarkan kata kunci.

def dummy_sentiment(text):
    text = clean_text(text)
    if 'bagus' in text or 'puas' in text or 'mantap' in text:
        return 'positif'
    elif 'jelek' in text or 'kecewa' in text or 'buruk' in text:
        return 'negatif'
    else:
        return 'netral'

@app.route('/predict', methods=['POST'])
def predict():
    data = request.get_json()
    text = data['text']
    sentiment = dummy_sentiment(text)  # Ganti dengan model.predict jika ada
    return jsonify({'sentiment': sentiment})

if __name__ == '__main__':
    app.run(port=5000, debug=True)