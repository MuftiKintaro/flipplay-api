# FlipPlay — Full-Stack Media Catalog & Creator Studio

Aplikasi web full-stack untuk mengelola katalog konten (Anime, Manga, Film, dll.) dengan arsitektur terpisah antara **Backend REST API (Laravel 12)** dan **Frontend (HTML, CSS, Vanilla JavaScript)**.

## Teknologi yang Digunakan
- **Backend (`flipplay-api`)**: Laravel 12, PHP, MySQL, `tymon/jwt-auth` (JWT Authentication), Role-Based Access Control (RBAC), CORS, File Upload (`public` disk).
- **Frontend (`flipplay-frontend`)**: HTML5, CSS3, Vanilla JavaScript (`fetch` API, `FormData`, `localStorage`).
- **Tools**: Laragon, VS Code (Live Server), Postman.

## Struktur Proyek
```text
flipplay-project/
├── flipplay-api/         # Backend Laravel REST API
└── flipplay-frontend/    # Frontend statis HTML/CSS/JS
    ├── config.js         # Konfigurasi API_BASE_URL terpusat & helper JWT
    ├── style.css         # Styling antarmuka
    ├── index.html        # Halaman katalog publik & navbar adaptif role
    ├── login.html        # Halaman login (JWT)
    ├── register.html     # Halaman registrasi akun (user / creator)
    └── studio.html       # Halaman Creator Studio (khusus role creator)
