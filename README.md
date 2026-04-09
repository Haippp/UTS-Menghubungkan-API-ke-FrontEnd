# 📦 UTS - Menghubungkan API ke Frontend

Proyek ini merupakan implementasi **CRUD (Create, Read, Update, Delete)** dengan menghubungkan **Frontend (PHP)** ke **REST API (Karyawan)** menggunakan metode HTTP seperti **GET, POST, PUT, DELETE**.

---

## 🚀 Fitur Utama

* ✅ Menampilkan data karyawan dari API (GET)
* ✅ Menambahkan data karyawan (POST)
* ✅ Mengedit data karyawan (PUT)
* ✅ Menghapus data karyawan (DELETE)
* ✅ Validasi form input
* ✅ Integrasi menggunakan cURL (PHP)

---

## 🧱 Struktur Teknologi

* **Frontend**: PHP Native + HTML + Bootstrap
* **Backend API**: PHP (REST API)
* **Database**: MySQL
* **HTTP Client**: cURL

---

## 🔗 Endpoint API

| Method | Endpoint             | Deskripsi                 |
| ------ | -------------------- | ------------------------- |
| GET    | `/api/karyawan`      | Ambil semua data          |
| GET    | `/api/karyawan/{id}` | Ambil data berdasarkan ID |
| POST   | `/api/karyawan`      | Tambah data               |
| PUT    | `/api/karyawan/{id}` | Update data               |
| DELETE | `/api/karyawan/{id}` | Hapus data                |

---

## 📥 Format Data (JSON)

### ➕ Tambah / Update Karyawan

```json
{
  "nama": "John Doe",
  "jabatan": "Programmer",
  "divisi": "IT",
  "gaji": 5000000,
  "alamat": "Jakarta",
  "no_telp": "08123456789"
}
```

---

## ⚙️ Cara Menjalankan Project

### 1. Clone Repository

```bash
git clone https://github.com/Haippp/UTS-Menghubungkan-API-ke-FrontEnd.git
cd UTS-Menghubungkan-API-ke-FrontEnd
```

---

### 2. Jalankan Backend API

* Pastikan server berjalan, bisa gunakan perintah php seperti ini:
```
php -S localhost:8080
```

---

### 3. Jalankan Frontend

* Gunakan XAMPP / Laragon
* Letakkan project di folder:

```
htdocs / www
```

* Akses melalui browser:

```
http://localhost/uts
```

---

## 🧪 Contoh Request (cURL)

### POST

```bash
curl -X POST http://localhost:8080/api/karyawan \
-H "Content-Type: application/json" \
-d '{
  "nama": "Budi",
  "jabatan": "Admin",
  "divisi": "HR",
  "gaji": 4000000,
  "alamat": "Bandung",
  "no_telp": "08123"
}'
```

---

### PUT

```bash
curl -X PUT http://localhost:8080/api/karyawan/1 \
-H "Content-Type: application/json" \
-d '{
  "nama": "Budi Update"
}'
```

---

## ⚠️ Catatan

* Pastikan API berjalan sebelum frontend digunakan
* Gunakan format JSON untuk request body
* Pastikan field sesuai dengan API (nama, jabatan, dll)

---

## 👨‍💻 Author

**Haiper Desain03**

---

## 📄 Lisensi

Project ini dibuat untuk keperluan tugas UTS.
