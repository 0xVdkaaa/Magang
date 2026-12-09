#!/bin/sh
# Entrypoint runtime: migrate + seed (sekali, kalau users masih kosong),
# lalu jalankan Apache. Seed di sini — bukan di build — supaya env Render
# (APP_KEY, DB_*, ADMIN_PASSWORD) sudah tersedia saat seed jalan.
set -e

cd /var/www/html

# Pastikan file SQLite ada.
touch database/database.sqlite

# Link storage publik (abaikan kalau sudah ada).
php artisan storage:link || true

# Migrasi (aman diulang).
php artisan migrate --force

# Seed hanya kalau tabel users masih kosong — biar restart/redeploy
# tidak bikin duplikat (seeder pakai User::create biasa).
USER_COUNT=$(php artisan tinker --execute='echo App\Models\User::count();' 2>/dev/null | tr -dc '0-9')
if [ "$USER_COUNT" = "0" ] || [ -z "$USER_COUNT" ]; then
    echo "Seeding database (users kosong)..."
    php artisan db:seed --force
else
    echo "Skip seed: users sudah ada ($USER_COUNT)."
fi

# Jalankan dengan PHP built-in server (SATU proses), bukan Apache.
# Apache prefork spawn banyak worker yang masing-masing memuat PHP+Laravel
# sehingga total RAM melewati batas 512 MB di Render Free dan service
# di-kill ("Ran out of memory") 2 detik setelah start. Satu proses
# artisan serve cukup untuk aplikasi demo ini dan jauh di bawah 512 MB.
exec php artisan serve --host=0.0.0.0 --port="${PORT:-8000}"
