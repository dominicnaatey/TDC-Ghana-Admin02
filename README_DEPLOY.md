# Deployment Guide for cPanel

This guide helps you deploy your Laravel Filament application to cPanel.

## Prerequisites

1.  **PHP Version**: Ensure your cPanel is running PHP 8.2 or higher.
2.  **Extensions**: Ensure `ctype`, `curl`, `dom`, `fileinfo`, `filter`, `hash`, `mbstring`, `openssl`, `pcre`, `pdo`, `session`, `tokenizer`, `xml` are enabled.

## Deployment Steps

### 1. File Upload
Upload all files from your project to the cPanel server. You can zip the project (excluding `node_modules` and `vendor`) and unzip it in the `public_html` or a subdirectory.

### 2. Dependencies
If you have SSH access:
```bash
composer install --optimize-autoloader --no-dev
npm install
npm run build
```
If you don't have SSH, run `composer install` and `npm run build` locally, then upload the `vendor` and `public/build` directories.

### 3. Environment Configuration
1.  Copy `.env.example` to `.env`.
2.  Update database credentials (`DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`).
3.  Set `APP_URL` to your domain (e.g., `https://yourdomain.com`).
4.  Set `APP_ENV=production` and `APP_DEBUG=false`.

### 4. Database
1.  Create a database in cPanel.
2.  Import your local database or run migrations if you have SSH:
    ```bash
    php artisan migrate --force
    ```

### 5. Storage Link
The `public/storage` directory must be a symlink to `storage/app/public`.
If you have SSH:
```bash
php artisan storage:link
```
If not, you can create a PHP script in your `public_html` folder named `symlink.php`:
```php
<?php
$target = $_SERVER['DOCUMENT_ROOT'] . '/../storage/app/public';
$link = $_SERVER['DOCUMENT_ROOT'] . '/storage';
if (file_exists($link)) {
    echo "Link already exists";
} else {
    symlink($target, $link);
    echo "Symlink created";
}
?>
```
(Adjust paths as necessary based on your folder structure).

### 6. Public Folder
If your cPanel uses `public_html` as the web root:
1.  Move the contents of `public` to `public_html`.
2.  Update `public_html/index.php` to point to the correct `autoload.php` and `app.php` paths (e.g., `../bootstrap/app.php`).

## Troubleshooting

-   **404 on Assets**: Ensure `npm run build` was successful and `public/build` exists.
-   **500 Error**: Check `storage/logs/laravel.log`.
-   **Permission Denied**: Ensure `storage` and `bootstrap/cache` directories are writable (775).
