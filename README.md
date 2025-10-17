# README - Order Fulfillment System (Theen IT Challenge)

## ENGLISH (Installation & Run)

### **Requirements**

* PHP 8.4
* Composer
* Laravel 12
* Database (MySQL / MariaDB; SQLite for local tests)
* Queue driver (sync for local, redis/database for production)

### **Setup**

1. Clone repository:

   ```bash
   git clone <repo-url>
   ```
2. Install dependencies:

   ```bash
   composer install
   ```
3. Copy `.env` and generate app key:

   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
4. Run migrations and seeders:

   ```bash
   php artisan migrate --seed
   ```
5. Start queue worker (if using async queues):

   ```bash
   php artisan queue:work
   ```
6. Run automated tests:

   ```bash
   vendor/bin/phpunit
   ```

### **API Usage**

#### Create Order

```
POST /api/orders
Content-Type: application/json
Authorization: Bearer <token>
```

**Payload Example:**

```json
{
  "buyer_id": 2,
  "items": [
    {"product_id": 10, "quantity": 2},
    {"product_id": 15, "quantity": 1}
  ]
}
```

**Response Example (201 Created):**

```json
{
  "order_id": 1,
  "order_number": "ORD-20251018-0001"
}
```

### **Notes (Laravel 12)**

* Bind repository interfaces in `App\Providers\RepositoryServiceProvider`.
* Register observers like `OrderObserver` in `App\Providers\AppServiceProvider::boot()`.
* Ensure `EventServiceProvider` listeners are queued.
* Use transactions in services to maintain atomic operations.
* Policies ensure buyers can only create or view their own orders.

---

## বাংলা (ইনস্টলেশন এবং চালানো)

### **প্রয়োজনীয়তা**

* PHP 8.4
* Composer
* Laravel 12
* ডাটাবেস (MySQL / MariaDB; টেস্টের জন্য SQLite)
* Queue driver (লোকালে `sync`, প্রোডাকশনে Redis/Database)

### **সেটআপ**

1. রেপো ক্লোন করুন:

   ```bash
   git clone <repo-url>
   ```
2. ডিপেন্ডেন্সি ইনস্টল করুন:

   ```bash
   composer install
   ```
3. `.env` কপি করুন এবং অ্যাপ কি জেনারেট করুন:

   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
4. মাইগ্রেশন এবং সীড রান করুন:

   ```bash
   php artisan migrate --seed
   ```
5. Queue worker চালান (যদি async queues ব্যবহার করেন):

   ```bash
   php artisan queue:work
   ```
6. অটোমেটেড টেস্ট চালান:

   ```bash
   vendor/bin/phpunit
   ```

### **API ব্যবহার**

#### অর্ডার তৈরি

```
POST /api/orders
Content-Type: application/json
Authorization: Bearer <token>
```

**পেইলোড উদাহরণ:**

```json
{
  "buyer_id": 2,
  "items": [
    {"product_id": 10, "quantity": 2},
    {"product_id": 15, "quantity": 1}
  ]
}
```

**রেসপন্স উদাহরণ (201 Created):**

```json
{
  "order_id": 1,
  "order_number": "ORD-20251018-0001"
}
```

### **নোট (Laravel 12)**

* Repository ইন্টারফেসগুলো `RepositoryServiceProvider`-এ বাইন্ড করুন।
* `OrderObserver` `AppServiceProvider::boot()`-এ রেজিস্টার করুন।
* `EventServiceProvider`-এ listeners queued হিসেবে রেজিস্টার করুন।
* সার্ভিসে DB ট্রানজাকশন ব্যবহার করুন, যাতে অর্ডার এবং স্টক হ্রাস এটমিক হয়।
* পলিসি নিশ্চিত করে ক্রেতা শুধুমাত্র নিজের অর্ডার তৈরি বা দেখতে পারবে।
