# Nexus Portal - Backend (Laravel 12)

Projek ni untuk sistem pengurusan dokumen staf. User boleh tengok, upload, dan download dokumen ikut role masing-masing (Admin, Manager, Employee).

## Tech Stack
* **Framework:** Laravel 12 + Sanctum (Auth)
* **Database:** PostgreSQL
* **Roles:** Spatie Permission
* **Testing:** Pest

## Cara Setup Projek
1. **Clone repo & Install:**
   ```bash
   git clone <url-repo-kau>
   cd nexus-document-portal
   composer install
   ```
2. **Setup Environment:**

   Copy .env.example kepada .env

   Masukkan database name, username & password PostgreSQL kau dalam .env.

3. **Run Commands:**

   ```bash
   php artisan key:generate
   php artisan migrate --seed
   php artisan storage:link
   php artisan serve
   ```
   Nota: --seed tu penting supaya akaun admin/manager dah ada siap-siap dalam database.

## Info Akaun Test (Password: password)
* **Admin:** admin@abc.com (Boleh buat semua benda)
* **Manager (HR):** syahirah@abc.com (Akses department sendiri)
* **Employee:** ija@abc.com (Tengok file public saja)

## Role & Permission (Ringkasan)
Sistem ni guna RBAC (Role-Based Access Control) untuk jaga security dokumen:

* **Admin:** Master access. Boleh nampak, upload, edit & delete semua dokumen.
* **Manager:** Boleh upload file untuk department dia saja. Boleh tengok file public & file department sendiri.
* **Employee:** Boleh view & download file Public sahaja. Takde permission untuk upload.

## List API Endpoints
* `POST /api/v1/login` - Untuk login dapat token
* `GET /api/v1/documents` - List file (auto-filter ikut role)
* `POST /api/v1/documents` - Upload file (Admin/Manager sahaja)
* `GET /api/v1/documents/{id}/download` - Download file + increment counter

## Testing
Kalau nak check semua function (upload/filter/delete) berfungsi atau tak:

```bash
php artisan test
```
Pastikan semua status PASS (Hijau).

## Nota
* Kalau fail tak keluar bila download, pastikan dah run `php artisan storage:link`.
* Limit upload file adalah 10MB.
* Guna PostgreSQL sebagai database.

---
Created by [Hairul Fitri] - Final Assignment SEC.