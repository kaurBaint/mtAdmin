# Matka Admin Panel - Laravel Version

यह project को Laravel framework में convert किया गया है।

## Installation Steps

### 1. Composer Install
```bash
composer install
```

### 2. Environment Setup
```bash
cp .env.example .env
php artisan key:generate
```

`.env` file में database credentials update करें:
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=u336761313_shreematka
DB_USERNAME=root
DB_PASSWORD=
APP_TIMEZONE=Asia/Kolkata
```

### 3. Database Migrations
```bash
php artisan migrate
```

Note: अगर existing database use कर रहे हैं, तो migrations skip कर सकते हैं।

### 4. Assets Setup
Existing `assets` folder को `public/assets` में copy करें:
```bash
# Windows
xcopy assets public\assets /E /I

# Linux/Mac
cp -r assets public/assets
```

### 5. Storage Link
```bash
php artisan storage:link
```

### 6. Run Server
```bash
php artisan serve
```

Application `http://localhost:8000` पर available होगा।

## Project Structure

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── Api/
│   │   │   └── AjaxController.php
│   │   ├── AuthController.php
│   │   ├── DashboardController.php
│   │   ├── GameController.php
│   │   ├── ResultController.php
│   │   ├── SettingsController.php
│   │   ├── UserController.php
│   │   ├── WalletController.php
│   │   └── ReportController.php
│   └── Middleware/
│       └── AuthenticateAdmin.php
├── Models/
│   ├── Admin.php
│   ├── AdminSettings.php
│   ├── GameRates.php
│   ├── GameTime.php
│   ├── ResultChart.php
│   ├── UserAutoDeposite.php
│   ├── UserBidHistory.php
│   ├── UserFundRequest.php
│   ├── UserInfo.php
│   ├── UserWithdrawRequest.php
│   └── WalletHistory.php
routes/
├── web.php (Main routes)
└── api.php (AJAX endpoints)
resources/
└── views/
    ├── layouts/
    │   ├── app.blade.php
    │   ├── header.blade.php
    │   ├── sidebar.blade.php
    │   └── footer.blade.php
    ├── auth/
    │   └── login.blade.php
    ├── dashboard/
    │   └── index.blade.php
    └── ...
```

## Key Features Converted

✅ Authentication System
✅ Dashboard with Statistics
✅ User Management
✅ Game Management
✅ Result Declaration
✅ Wallet Management
✅ Reports
✅ Settings
✅ AJAX Endpoints

## Routes

### Web Routes
- `/login` - Login page
- `/` - Dashboard
- `/user-management` - User list
- `/game-name` - Game management
- `/declare-result` - Result declaration
- `/fund-request-management` - Fund requests
- `/withdraw-request-management` - Withdrawal requests
- `/main-settings` - Settings

### API Routes (AJAX)
- `/ajax/get-bid-detail` - Get bid details
- `/ajax/get-bids` - Get bids by digit
- `/ajax/get-game` - Get games by date
- `/ajax/get-result-form` - Get result form
- `/ajax/get-winner` - Get winners list
- `/ajax/get-result` - Get result history

## Middleware

`admin` middleware automatically check करता है कि user logged in है या नहीं।

## Next Steps

1. **Views Convert करें**: सभी PHP views को Blade templates में convert करें
2. **Migrations Create करें**: Database tables के लिए migrations create करें
3. **Validation Add करें**: Form validation improve करें
4. **Security Enhance करें**: Password hashing, CSRF protection, etc.
5. **Testing**: Unit tests और feature tests add करें

## Important Notes

- Session-based authentication use हो रहा है (original project की तरह)
- Database structure same रखा गया है
- Assets folder `public/assets` में होना चाहिए
- Timezone `Asia/Kolkata` set है

## Support

किसी भी issue के लिए, project structure check करें या Laravel documentation refer करें।

