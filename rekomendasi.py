import sys
import mysql.connector
import pandas as pd
from sklearn.feature_extraction.text import TfidfVectorizer
from sklearn.metrics.pairwise import cosine_similarity
import json
from Sastrawi.StopWordRemover.StopWordRemoverFactory import StopWordRemoverFactory
from Sastrawi.Stemmer.StemmerFactory import StemmerFactory

# Ambil argumen input
id_produk = int(sys.argv[1])
id_user = int(sys.argv[2])

# Koneksi ke database
db = mysql.connector.connect(
    host="localhost",
    user="root",
    password="",
    database="phpcosinesimilarityskincare"
)
cursor = db.cursor()

# Ambil data produk
cursor.execute("SELECT idproduk, idkategori, deskripsiproduk, tipe_kulit FROM produk")
produk_data = cursor.fetchall()
df = pd.DataFrame(produk_data, columns=['idproduk', 'idkategori', 'deskripsiproduk', 'tipe_kulit'])

# Preprocessing teks bahasa Indonesia
factory_stopwords = StopWordRemoverFactory()
stopwords = factory_stopwords.get_stop_words()

factory_stemmer = StemmerFactory()
stemmer = factory_stemmer.create_stemmer()

def preprocess_text(text):
    # Stemming dan stopwords removal
    text = str(text).lower()
    text = stemmer.stem(text)
    return " ".join([word for word in text.split() if word not in stopwords])

df['deskripsi_processed'] = df['deskripsiproduk'].apply(preprocess_text)

# Ambil wishlist user
cursor.execute(f"SELECT idproduk FROM wishlist WHERE id = {id_user}")
wishlist_data = [row[0] for row in cursor.fetchall()]

# Ambil kategori dari produk di wishlist user
wishlist_kategori = set()
if wishlist_data:
    cursor.execute(f"SELECT idkategori FROM produk WHERE idproduk IN ({','.join(map(str, wishlist_data))})")
    wishlist_kategori = set(row[0] for row in cursor.fetchall())

# Ambil tipe kulit user
cursor.execute(f"SELECT tipekulit FROM pengguna WHERE id = {id_user}")
row = cursor.fetchone()
if not row:
    print(json.dumps([]))
    sys.exit()
tipe_kulit_user = row[0]

# Cari produk target
target_row = df[df['idproduk'] == id_produk]
if target_row.empty:
    print(json.dumps([]))
    sys.exit()

# Hitung cosine similarity dari deskripsi produk
tfidf = TfidfVectorizer()
tfidf_matrix = tfidf.fit_transform(df['deskripsi_processed'])
idx = df.index[df['idproduk'] == id_produk][0]
cos_sim = cosine_similarity(tfidf_matrix, tfidf_matrix)
sim_scores = list(enumerate(cos_sim[idx]))

# Gabungkan skor akhir berdasarkan 3 faktor
results = []
for i, score in sim_scores:
    id_candidate = int(df.iloc[i]['idproduk'])
    if id_candidate == id_produk:
        continue

    # Komponen 1: Cosine similarity deskripsi (33%)
    sim_deskripsi = score

    # Komponen 2: Kecocokan tipe kulit (33%)
    cocok_kulit = 1.0 if df.iloc[i]['tipe_kulit'] == tipe_kulit_user else 0.0

    # Komponen 3: Kecocokan kategori produk dengan kategori wishlist (33%)
    cocok_kategori = 1.0 if df.iloc[i]['idkategori'] in wishlist_kategori else 0.0

    final_score = (sim_deskripsi * 0.33) + (cocok_kulit * 0.33) + (cocok_kategori * 0.34)

    results.append({
        'idproduk': id_candidate,
        'score': round(final_score, 6)
    })

# Ambil top 4
results = sorted(results, key=lambda x: x['score'], reverse=True)[:3]
print(json.dumps(results))