# 02. Panduan Instalasi & Pengaturan Lingkungan (Installation and Setup)

Panduan ini berisi instruksi terperinci untuk mengonfigurasi dan menjalankan ketiga service **SPOT** di lingkungan lokal pengembangan (*development*) maupun server produksi (*production*).

---

## 1. Prasyarat Perangkat Lunak

Pastikan perangkat Anda memenuhi spesifikasi minimum:
- **PHP**: `^8.3` dengan ekstensi `pdo`, `mbstring`, `openssl`, `curl`, `sqlite3`, `fileinfo`.
- **Composer**: `^2.7`
- **Node.js**: `^22.x` (LTS) & **npm**: `^10.x`
- **Python**: `^3.11` atau `^3.12` dengan package manager `pip` dan modul `venv`.
- **Database**: SQLite (default lokal) atau MySQL `>= 8.0` / PostgreSQL `>= 15`.
- **Git**: `>= 2.30`

---

## 2. Instalasi Cepat (Quick Setup via Makefile)

Kami menyediakan `Makefile` di root proyek untuk mengotomasi seluruh tahapan instalasi:

```bash
# 1. Kloning repositori
git clone https://github.com/spot-razen/spot-razen.git
cd spot-razen

# 2. Siapkan seluruh file konfigurasi lingkungan
cp fullstack/.env.example fullstack/.env
cp api/.env.example api/.env
cp wa-service/.env.example wa-service/.env

# 3. Eksekusi penginstalan dependensi semua service sekaligus
make install

# 4. Generate Application Key Laravel
cd fullstack && php artisan key:generate && cd ..

# 5. Jalankan migrasi skema database
make migrate

# 6. Masukkan data seeder (pengguna, role, produk contoh)
make seed

# 7. Jalankan seluruh service (Laravel:8000, AI:8001, WA:8002, Vite:5173)
make dev-all
```

---

## 3. Kamus Lengkap Variabel Lingkungan (`.env`)

### A. Konfigurasi `fullstack/.env`
| Variabel | Tipe | Contoh / Default | Deskripsi |
|:---|:---:|:---|:---|
| `APP_NAME` | String | `SPOT` | Nama aplikasi |
| `APP_ENV` | String | `local` | Lingkungan runtime (`local`, `staging`, `production`) |
| `APP_KEY` | String | `base64:...` | Kunci enkripsi enkripsi data & sesi Laravel |
| `APP_URL` | String | `http://localhost:8000` | URL basis aplikasi core |
| `DB_CONNECTION` | String | `sqlite` | Driver basis data (`sqlite`, `mysql`, `pgsql`) |
| `QUEUE_CONNECTION` | String | `database` | Driver antrean background worker |
| `AI_SERVICE_URL` | String | `http://127.0.0.1:8001` | URL akses internal AI microservice |
| `AI_SERVICE_SECRET_KEY` | String | `razen_secret_...` | Token autentikasi Bearer ke AI microservice |
| `WA_SERVICE_URL` | String | `http://127.0.0.1:8002` | URL akses internal WhatsApp Gateway |
| `WA_SERVICE_API_KEY` | String | `razen_wa_...` | API key proteksi WhatsApp Gateway |
| `SERPER_API_KEY` | String | `sk-...` | Kunci API Serper.dev untuk discovery Google Maps |
| `DUITKU_MERCHANT_CODE` | String | `D1234` | Merchant Code akun Duitku Payment Gateway |
| `DUITKU_API_KEY` | String | `key-...` | Secret API Key Duitku |

### B. Konfigurasi `api/.env`
| Variabel | Tipe | Contoh / Default | Deskripsi |
|:---|:---:|:---|:---|
| `PORT` | Number | `8001` | Port listen server FastAPI |
| `AI_SERVICE_SECRET_KEY` | String | `razen_secret_...` | Shared secret untuk memverifikasi request dari Laravel |
| `DEFAULT_FAST_MODEL` | String | `gemini/gemini-1.5-flash` | Model LLM respon cepat (chat CS & routing) |
| `DEFAULT_REASONING_MODEL`| String | `gemini/gemini-1.5-flash` | Model penalaran kompleks (riset ICP & proposal) |
| `GEMINI_API_KEY` | String | `AIza...` | Kunci API Google AI Studio / Vertex AI |
| `OPENAI_API_KEY` | String | `sk-...` | Kunci API OpenAI (opsional/cadangan) |
| `QDRANT_LOCAL_PATH` | String | `./data/qdrant_storage` | Direktori file vector database lokal Qdrant |
| `EMBEDDING_MODEL` | String | `text-embedding-3-small` | Model vektorisasi dokumen knowledge base |

### C. Konfigurasi `wa-service/.env`
| Variabel | Tipe | Contoh / Default | Deskripsi |
|:---|:---:|:---|:---|
| `SERVER_PORT` | Number | `8002` | Port listen Express Gateway |
| `AUTHENTICATION_API_KEY` | String | `razen_wa_...` | Proteksi Bearer token endpoint REST WA |
| `WEBHOOK_GLOBAL_URL` | String | `http://localhost:8000/api/webhook/whatsapp` | Endpoint penerima pesan masuk di Laravel |
| `SESSIONS_DIR` | String | `./sessions` | Folder penyimpanan sesi autentikasi Baileys |

---

## 4. Akun Bawaan (Default Credentials)

Setelah menjalankan `make seed`, sistem secara otomatis membuat pengguna uji coba untuk setiap peran:

| Peran Pengguna | Alamat Email | Catatan |
|:---|:---|:---|
| **Super Admin** | `superadmin@razen.co.id` | Memiliki otoritas penuh di seluruh modul |
| **Manajer Pemasaran** | `manajer@razen.co.id` | Mengelola kampanye, budget ads, dan strategi |
| **Staf CS & Sales** | `cs@razen.co.id` | Mengelola inbox omnichannel dan kualifikasi prospek |
| **Staf Riset & Data** | `riset@razen.co.id` | Menjalankan lead discovery dan audit ICP |
| **Desainer & Konten** | `desainer@razen.co.id` | Mengelola aset visual, landing page, dan proposal |

> [!WARNING]
> Segera perbarui password seluruh akun bawaan ini sebelum melakukan uji coba pada jaringan yang dapat diakses publik!
