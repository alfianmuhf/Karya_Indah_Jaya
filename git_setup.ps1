Remove-Item -Recurse -Force .git
git init
git branch -M main

git add artisan bootstrap/ config/ public/ routes/console.php storage/ tests/ vite.config.js package.json composer.json composer.lock .env.example .editorconfig .gitattributes .gitignore README.md
git commit -m "chore: initial laravel 12 project setup"

git add database/
git commit -m "feat: setup database migrations for barang and transaksi"

git add app/Models/
git commit -m "feat: create Barang and Transaksi models with relationships"

git add app/Http/Controllers/
git commit -m "feat: implement logic for Barang and Transaksi controllers"

git add resources/views/layouts/admin.blade.php
git commit -m "feat: create admin dashboard layout and styling"

git add resources/views/admin/
git commit -m "feat: add admin views for CRUD barang and transaksi"

git add resources/views/layouts/app.blade.php resources/views/user/
git add routes/web.php
git commit -m "feat: build user landing page and setup application routing"

git add .
git commit -m "fix: final UI adjustments and transaction calculations"

git remote add origin https://github.com/alfianmuhf/Karya_Indah_Jaya.git
