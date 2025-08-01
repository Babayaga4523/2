from flask import Flask, request, jsonify
import your_rekomendasi_script as rekom  # misalnya pisahkan fungsinya ke file lain

app = Flask(rekomendasi.py)

@app.route('/recommend', methods=['GET'])
def recommend():
    id_produk = int(request.args.get('id_produk'))
    id_user = int(request.args.get('id_user'))
    hasil = rekom.get_rekomendasi(id_produk, id_user)  # pisahkan fungsinya
    return jsonify(hasil)

if __name__ == '__main__':
    app.run(debug=True)
