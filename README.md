# README - Order Fulfillment System (Theen IT Challenge)

## ENGLISH (Installation & Run)
### Requirements
- PHP 8.4
- Composer
- Laravel 12
- Database (MySQL / MariaDB / SQLite for tests)
- Queue driver (sync for local, redis/database for production)

### Setup
1. Clone repo:
   git clone <repo-url>
2. Install composer dependencies:
   composer install
3. Copy env and set DB:
   cp .env.example .env
   php artisan key:generate
4. Migrate & seed:
   php artisan migrate --seed
5. Start queue worker (if not using sync):
   php artisan queue:work
6. Run tests:
   vendor/bin/phpunit

### API
POST /api/orders
Payload:
{
  "buyer_id": 2,
  "items": [{"product_id": 10, "quantity": 2}]
}

### Notes (Laravel 12)
- Bind repositories in `App\Providers\RepositoryServiceProvider`.
- Register observers in `AppServiceProvider::boot()`.
- Ensure EventServiceProvider has listeners queued.

---

## বাংলা (ইনস্টলেশন এবং চালানো)
### প্রয়োজনীয়তা
- PHP 8.4
- Composer
- Laravel 12
- ডাটাবেজ (MySQL / MariaDB, টেস্টে SQLite)
- Queue driver (লোকালে `sync`, প্রোডাকশনে Redis/Database)

### সেটআপ
1. রেপো ক্লোন করুন:
   git clone <repo-url>
2. কম্পোজার ইনস্টল:
   composer install
3. `.env` কপি ও কনফিগার:
   cp .env.example .env
   php artisan key:generate
4. মাইগ্রেশন ও সীড:
   php artisan migrate --seed
5. Queue worker চালান (যদি sync না রাখেন):
   php artisan queue:work
6. টেস্ট চালান:
   vendor/bin/phpunit

### API
`POST /api/orders` — পেইলোড যেমন উপরের ইংরেজি সেকশনে আছে।

### নোট (Laravel 12)
- RepositoryServiceProvider-এ ইন্টারফেস-বাইন্ডিং যোগ করুন।
- OrderObserver `AppServiceProvider::boot()`-এ রেজিস্টার করুন।
- EventServiceProvider-এ listeners queued হিসেবে রেজিস্টার করুন।
