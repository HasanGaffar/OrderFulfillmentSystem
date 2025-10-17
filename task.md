নিম্নে **“Theen IT – Senior Laravel Architecture Challenge (v3)”** ডকুমেন্টটির পূর্ণাঙ্গ বাংলা অনুবাদ দেওয়া হলো —

---

### 🎯 **লক্ষ্য (Goal)**

একটি **মডুলার, ইভেন্ট-ড্রিভেন “Order Fulfillment System”** ডিজাইন ও ইমপ্লিমেন্ট করুন।
মূল মূল্যায়ন হবে আপনার আর্কিটেকচারাল দক্ষতা, চিন্তাধারা ও লজিকাল স্ট্রাকচারের ওপর।
কোড কত দ্রুত লিখলেন তা নয়, বরং কীভাবে **Clean Architecture** অনুসরণ করে কাজ করেছেন — সেটিই গুরুত্বপূর্ণ।
ফ্রন্টএন্ড ডেভেলপমেন্টে বেশি সময় ব্যয় করবেন না।

---

### 🧩 **মূল দৃশ্যপট (Core Scenario)**

এই সিস্টেমটি একটি **মাল্টি-ভেন্ডর কমার্স প্ল্যাটফর্মের** ব্যাকএন্ড।
যখন কোনো কাস্টমার একাধিক বিক্রেতার পণ্য অর্ডার করে, তখনঃ

1. অর্ডার ও আইটেমগুলো **একসাথে সংরক্ষিত হবে (atomic transaction)**; কোনো ব্যর্থতা ঘটলে **রোলব্যাক** হবে।
2. অ্যাপ্লিকেশনটি **ডোমেইন ইভেন্ট ও অবজারভার** ট্রিগার করবে।
3. **স্বাধীন লিসেনারগুলো** বিক্রেতার ব্যালান্স আপডেট করবে, **অডিট লগ সংরক্ষণ করবে**, এবং **অ্যাসিঙ্ক্রোনাস জবগুলো** কিউ করবে।

---

### ⚙️ **ফাংশনাল রিকোয়্যারমেন্টস (Functional Requirements)**

#### **১️⃣ মূল মডেল ও সম্পর্ক (Key Entities)**

| মডেল          | সম্পর্ক                              | গুরুত্বপূর্ণ ফিল্ড                            |
| ------------- | ------------------------------------ | --------------------------------------------- |
| **User**      | –                                    | id · name · email · role ('buyer' / 'seller') |
| **Product**   | belongsTo User (seller)              | name · price · stock_quantity                 |
| **Order**     | belongsTo Buyer · hasMany OrderItems | total_amount · status                         |
| **OrderItem** | belongsTo Order · belongsTo Product  | seller_id · quantity · price                  |

---

#### **২️⃣ ডিজাইন প্যাটার্ন ও আর্কিটেকচার (Patterns & Architecture)**

```
app/
 ├── Http/Controllers/Api/OrderController.php
 ├── Services/OrderService.php
 ├── Repositories/
 │    ├── OrderRepository.php
 │    └── ProductRepository.php
 ├── Observers/OrderObserver.php
 ├── Events/OrderPlaced.php
 ├── Listeners/
 │    ├── UpdateSellerBalanceListener.php
 │    ├── SendOrderConfirmationListener.php
 │    └── AuditTrailListener.php
 ├── Jobs/GenerateInvoiceJob.php
 ├── Policies/
 └── Models/
```

**নিয়মাবলীঃ**

* Controller → Service → Repository → Eloquent ক্রমানুসারে কাজ করবে
* Controller-এর ভেতরে **সরাসরি DB কল নয়**
* **Dependency Injection** ব্যবহার করুন
* সমস্ত ব্যবসায়িক লজিক **Service** এর মধ্যে রাখুন

---

#### **৩️⃣ অর্ডার প্লেসমেন্ট ফ্লো (Order Placement Flow)**

**API Endpoint:**
`POST /api/orders`

**Payload উদাহরণঃ**

```json
{
  "buyer_id": 2,
  "items": [
    {"product_id": 10, "quantity": 2},
    {"product_id": 15, "quantity": 1}
  ]
}
```

*(প্রতিটি ফাইলের নিচে আপনার নাম ও cutoff date মন্তব্য আকারে লিখতে হবে)*

**OrderService::createOrder() এর মধ্যে (Transactional):**

1. স্টক যাচাই ও মোট মূল্য গণনা
2. Order ও OrderItems একসাথে **DB ট্রানজাকশনের মধ্যে তৈরি**
3. স্টক হ্রাস করা
4. **OrderPlaced ইভেন্ট ট্রিগার করা**

---

#### **৪️⃣ ইভেন্ট ও অবজারভার বিহেভিয়ার (Event & Observer Behaviour)**

| মেকানিজম                                   | কাজ                                                               |
| ------------------------------------------ | ----------------------------------------------------------------- |
| **OrderObserver**                          | সেভের আগে অর্ডার নম্বর অ্যাসাইন করবে                              |
| **OrderPlaced Event**                      | ডোমেইন পরিবর্তন ব্রডকাস্ট করবে                                    |
| **UpdateSellerBalanceListener (Queued)**   | প্রত্যেক বিক্রেতার ব্যালান্স আপডেট করবে                           |
| **SendOrderConfirmationListener (Queued)** | ইমেইল পাঠানোর সিমুলেশন করবে                                       |
| **AuditTrailListener**                     | `storage/logs/orders.log` ফাইলে স্ট্রাকচার্ড JSON লগ সংরক্ষণ করবে |

---

#### **৫️⃣ ইনভয়েস জেনারেশন কমান্ড (Invoice Generation Command)**

একটি Artisan কমান্ড তৈরি করুনঃ
`orders:process-invoices`

**যা দৈনিক চালু হয়ে করবে—**

* **পেইড কিন্তু ইনভয়েসহীন অর্ডার খুঁজে বের করবে**
* প্রতিটি অর্ডারের জন্য **GenerateInvoiceJob** কিউ করবে,
  যা `storage/app/invoices/` ফোল্ডারে একটি টেক্সট ইনভয়েস তৈরি করবে।

---

#### **৬️⃣ ত্রুটি ও ট্রানজাকশন সুরক্ষা (Error & Transaction Safety)**

* কোনো ধাপে ব্যর্থ হলে **সমস্ত অপারেশন রোলব্যাক** হবে
* Jobs গুলো **গ্রেসফুলি রিট্রাই** করবে
* একাধিক রিট্রাইয়ের পরও ডেটা **সঙ্গতিপূর্ণ (consistent)** থাকতে হবে

---

#### **৭️⃣ নিরাপত্তা ও অ্যাক্সেস (Security and Access)**

* **Laravel Sanctum** দিয়ে API Authentication
* **Policies / Gates** ব্যবহার করে নিশ্চিত করুন:

  * ক্রেতা শুধুমাত্র তার নিজের অর্ডার দেখতে পারবে
  * বিক্রেতা শুধুমাত্র তার বিক্রয় দেখতে পারবে

---

#### **৮️⃣ কমিট ও রিভিউ রিকোয়্যারমেন্টস (Commit & Review Requirements)**

1. Repository ও Service Pattern **অবশ্যই থাকতে হবে**
2. কমপক্ষে **৫টি অর্থবহ কমিট** দিতে হবে ব্যাখ্যামূলক মেসেজসহ
3. প্রতিটি PHP ফাইলের উপরে মন্তব্যে নিজের নাম ও পর্যালোচনার তারিখ দিন:

   ```php
   // Developer: আপনার নাম | Reviewed: 2025-10-15
   ```
4. প্রতিটি Service মেথডে **PHPDoc** দিয়ে উদ্দেশ্য ও যুক্তি ব্যাখ্যা করুন
5. **ARCHITECTURE_NOTES.md** ফাইলে ১–২ পৃষ্ঠায় ডিজাইন চয়েস ও ট্রেড-অফ ব্যাখ্যা করুন

---

### 🧾 **ডেলিভারেবলস (Deliverables)**

1. পূর্ণ সোর্স কোডসহ **GitHub Repository**
2. **README.md** যেখানে থাকবে:

   * ইনস্টলেশন ও রান নির্দেশনা
   * ফ্লো ডায়াগ্রাম বা বুলেট সারাংশ
   * ইভেন্ট / অবজারভার / রেপোজিটরি ব্যাখ্যা
3. **ARCHITECTURE_NOTES.md (১–২ পৃষ্ঠা)**
4. **Sample API Request** (Postman বা cURL)

**জমাদানের ইমেইল:** 📧 `farhan.malik@theen.com`
**Subject:** Senior Laravel Architecture Challenge
**সময়সীমা:** ডকুমেন্ট পাওয়ার ৪৮ ঘণ্টার মধ্যে।

---

### ⚖️ **মূল্যায়ন মানদণ্ড (Evaluation Criteria) – ১০০ পয়েন্ট**

| ক্ষেত্র                                | ওজন | ফোকাস                              |
| -------------------------------------- | --- | ---------------------------------- |
| Architecture (Repositories + Services) | 25  | ক্লিন লেয়ারিং, DI, টেস্টযোগ্যতা   |
| Event / Observer Design                | 20  | বাস্তব ইভেন্ট ফ্লো ইমপ্লিমেন্টেশন  |
| Transaction & Error Handling           | 15  | রোলব্যাক ও এটমিক অপারেশন           |
| Code Quality & Standards               | 10  | PSR-12, রিডেবিলিটি, ডক-ব্লক        |
| Reasoning Docs & Commit History        | 15  | চিন্তাভাবনা ও রিভিউ অভ্যাস         |
| Advanced Laravel Features              | 10  | কিউ, কমান্ড, পলিসি ইত্যাদি         |
| Overall Completeness                   | 5   | সম্পূর্ণ রান করে ও সিডেড ডেটা থাকে |

---

আপনি কি চান আমি এখন এই ডকুমেন্ট অনুযায়ী **একটি বাস্তব Laravel ফোল্ডার স্ট্রাকচার ও নমুনা কোড** (Service, Event, Listener ইত্যাদি সহ) তৈরি করে দিই?
