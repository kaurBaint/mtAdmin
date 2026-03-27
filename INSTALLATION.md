# Installation Guide - Laravel Matka Admin Panel

## Prerequisites
- PHP >= 8.1
- Composer
- MySQL Database
- Web Server (Apache/Nginx) या PHP Built-in Server

## Step-by-Step Installation

### 1. Install Dependencies
```bash
composer install
```

### 2. Environment Configuration
```bash
# Copy environment file
cp .env.example .env

# Generate application key
php artisan key:generate
```

### 3. Database Setup
`.env` file में database credentials update करें:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=u336761313_shreematka
DB_USERNAME=root
DB_PASSWORD=your_password
APP_TIMEZONE=Asia/Kolkata
```

### 4. Database Migration (Optional)
अगर नया database setup कर रहे हैं:
```bash
php artisan migrate
```

**Note:** अगर existing database use कर रहे हैं, तो migrations skip कर सकते हैं।

### 5. Assets Setup
Original project के `assets` folder को `public/assets` में copy करें:

**Windows:**
```cmd
xcopy assets public\assets /E /I
```

**Linux/Mac:**
```bash
cp -r assets public/assets
```

या manually `assets` folder को `public/assets` में copy करें।

### 6. Storage Link
```bash
php artisan storage:link
```

### 7. Permissions (Linux/Mac only)
```bash
chmod -R 775 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
```

### 8. Run Application

**Development Server:**
```bash
php artisan serve
```
Application `http://localhost:8000` पर available होगा।

**Production:**
Web server (Apache/Nginx) configure करें जो `public` directory को serve करे।

## Login Credentials

Database में `admin` table check करें:
```sql
SELECT * FROM admin;
```

Default credentials original project के अनुसार होंगे।

## Troubleshooting

### Issue: Composer not found
**Solution:** Composer install करें: https://getcomposer.org/

### Issue: Database connection error
**Solution:** 
- `.env` file में credentials check करें
- Database server running है या नहीं check करें
- Database exists है या नहीं verify करें

### Issue: Assets not loading
**Solution:** 
- `assets` folder `public/assets` में होना चाहिए
- File permissions check करें
- `APP_URL` in `.env` correct है या नहीं

### Issue: Session not working
**Solution:**
- `storage/framework/sessions` folder writable होना चाहिए
- `SESSION_DRIVER=file` in `.env` check करें

### Issue: Route not found
**Solution:**
```bash
php artisan route:clear
php artisan config:clear
php artisan cache:clear
```

## Next Steps

1. All views convert करें (Blade templates)
2. Database migrations create करें
3. Form validation add करें
4. Security enhancements
5. Testing

## Support

किसी भी issue के लिए:
1. `storage/logs/laravel.log` check करें
2. `php artisan route:list` से routes verify करें
3. Browser console में errors check करें

