import sys
import mysql.connector
import pandas as pd
from sklearn.feature_extraction.text import TfidfVectorizer
from sklearn.metrics.pairwise import cosine_similarity
import json

id_produk = int(sys.argv[1])
id_user = int(sys.argv[2])

db = mysql.connector.connect(
    host="localhost",
    user="root",
    password="",
    database="phpcosinesimilarityskincare"
)
cursor = db.cursor()

# Ambil data produk lengkap
cursor.execute("SELECT idproduk, idkategori, deskripsiproduk, tipe_kulit FROM produk")
produk_data = cursor.fetchall()
df = pd.DataFrame(produk_data, columns=['idproduk', 'idkategori', 'deskripsiproduk', 'tipe_kulit'])

# Ambil wishlist user
cursor.execute(f"SELECT idproduk FROM wishlist WHERE id = {id_user}")
wishlist_data = [row[0] for row in cursor.fetchall()]

# Ambil tipe_kulit user dari tabel akun
cursor.execute(f"SELECT tipekulit FROM pengguna WHERE id = {id_user}")
row = cursor.fetchone()
if not row:
    print(json.dumps([]))
    sys.exit()
tipe_kulit_user = row[0]

# Filter hanya produk dengan tipe_kulit yang cocok dengan user
df_filtered = df[df['tipe_kulit'] == tipe_kulit_user].reset_index(drop=True)

# Cari produk target (harus ada di data yang sudah difilter)
target_row = df_filtered[df_filtered['idproduk'] == id_produk]
if target_row.empty:
    print(json.dumps([]))
    sys.exit()
target_kategori = target_row.iloc[0]['idkategori']

# Hitung TF-IDF dan cosine similarity
tfidf = TfidfVectorizer(stop_words='english')
tfidf_matrix = tfidf.fit_transform(df_filtered['deskripsiproduk'])

idx = df_filtered.index[df_filtered['idproduk'] == id_produk][0]
cos_sim = cosine_similarity(tfidf_matrix, tfidf_matrix)
sim_scores = list(enumerate(cos_sim[idx]))

# Rekomendasi dengan bonus untuk wishlist + kategori sama
results = []
for i, score in sim_scores:
    id_candidate = int(df_filtered.iloc[i]['idproduk'])
    if id_candidate == id_produk:
        continue
    candidate_kategori = df_filtered.iloc[i]['idkategori']
    bonus = 0.1 if (id_candidate in wishlist_data and candidate_kategori == target_kategori) else 0.0
    results.append({
        'idproduk': id_candidate,
        'score': float(score + bonus)
    })

# Urutkan dan ambil top 4
results = sorted(results, key=lambda x: x['score'], reverse=True)[:4]
print(json.dumps(results))
