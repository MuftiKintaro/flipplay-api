# Dokumentasi REST API — FlipPlay

- **Base URL**: `http://127.0.0.1:8000/api`
- **Header Wajib**: `Accept: application/json`
- **Header Autentikasi (Protected Routes)**: `Authorization: Bearer <jwt_token>`

## Daftar Endpoint

| Method | Endpoint | Auth | Role | Description |
| :--- | :--- | :--- | :--- | :--- |
| `POST` | `/auth/register` | Public | - | Mendaftarkan akun baru (`name`, `email`, `password`, `role`). |
| `POST` | `/auth/login` | Public | - | Login dan mengembalikan JWT `token` serta data `user`. |
| `POST` | `/auth/logout` | Required | All | Mencabut (invalidate) JWT token aktif. |
| `GET` | `/me` | Required | All | Mengambil profil user yang sedang login. |
| `GET` | `/auth/me` | Required | All | Alias endpoint untuk mengambil profil user yang sedang login. |
| `GET` | `/media` | Public | - | Menampilkan daftar katalog media (mendukung query `?title=` / `?search=` dan pagination). |
| `GET` | `/media/{media}` | Public | - | Menampilkan detail satu media beserta relasi `users`. |
| `GET` | `/users` | Required | All | Menampilkan daftar seluruh user. |
| `GET` | `/users/{user}` | Required | All | Menampilkan detail satu user beserta koleksi medianya. |
| `GET` | `/users/{user}/collection` | Required | All | Menampilkan koleksi media milik user tertentu. |
| `POST` | `/users/{user}/collection` | Required | All | Menambahkan media ke koleksi user (`media_id`). |
| `DELETE` | `/users/{user}/collection/{media}` | Required | All | Menghapus media dari koleksi user. |
| `GET` | `/creator/studio` | Required | `creator` | Mengambil ringkasan dan seluruh konten untuk Creator Studio. |
| `POST` | `/creator/media` | Required | `creator` | Menambahkan media baru (mendukung `multipart/form-data` untuk upload `thumbnail`). |
| `PUT` / `PATCH` | `/creator/media/{media}` | Required | `creator` | Memperbarui data media / mengganti `thumbnail` (gunakan `POST` + `_method=PATCH` jika memakai `form-data`). |
| `DELETE` | `/creator/media/{media}` | Required | `creator` | Menghapus media beserta file thumbnail-nya dari storage. |
