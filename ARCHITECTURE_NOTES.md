# ARCHITECTURE_NOTES

## **ENGLISH**

### **Overview**

This project implements a **modular, event-driven Order Fulfillment System**.
Key architectural principles:

* **Separation of concerns:**
  Controllers → Services → Repositories → Eloquent Models.
  Controllers handle HTTP/API requests, Services encapsulate business logic, and Repositories abstract database access.

* **Event-driven side-effects:**
  The `OrderPlaced` event triggers multiple listeners:

  * `UpdateSellerBalanceListener` → updates seller balances
  * `AuditTrailListener` → logs structured JSON to `storage/logs/orders.log`
  * `SendOrderConfirmationListener` → simulates sending emails
  * Queued jobs (e.g., `GenerateInvoiceJob`) handle heavier tasks asynchronously

* **Transaction safety:**
  Order creation, OrderItems insertion, and stock decrement happen **inside a DB transaction** for atomicity.

---

### **Trade-offs**

* **Simplicity vs performance:**
  Using a single DB transaction ensures consistency and simplifies rollback logic. For high concurrency scenarios, per-item tasks or optimistic locking could improve scalability.

* **Queued jobs for I/O-heavy operations:**
  Invoice generation is queued to avoid blocking API responses and to maintain responsiveness.

* **Event-driven decoupling:**
  Listeners can be modified or extended without touching core order logic.

---

### **Why Repository + Service**

* **Testability:** Repositories can be mocked for unit testing.
* **Clean business logic:** Services encapsulate all domain-specific operations, making code easier to maintain and extend.

---

## **বাংলা**

### **সংক্ষিপ্ত বিবরণ**

এই প্রোজেক্টটি একটি **মডুলার, ইভেন্ট-ড্রিভেন অর্ডার ফ্লফিলমেন্ট সিস্টেম** বাস্তবায়ন করে।
মূল আর্কিটেকচারাল নীতিসমূহ:

* **কাজের বিভাজন (Separation of Concerns):**
  Controller → Service → Repository → Eloquent Model
  Controller শুধুমাত্র HTTP/API রিকোয়েস্ট হ্যান্ডেল করে, Service ব্যবসায়িক লজিক রাখে, Repository ডাটাবেস অ্যাকসেস অ্যাবস্ট্র্যাক্ট করে।

* **ইভেন্ট-ড্রিভেন সাইড-এফেক্ট:**
  `OrderPlaced` ইভেন্টে নিম্নলিখিত Listener/Job ট্রিগার হয়:

  * `UpdateSellerBalanceListener` → বিক্রেতার ব্যালান্স আপডেট
  * `AuditTrailListener` → `storage/logs/orders.log` ফাইলে JSON লগ সংরক্ষণ
  * `SendOrderConfirmationListener` → ইমেইল পাঠানোর সিমুলেশন
  * কিউড জব (যেমন `GenerateInvoiceJob`) ভারী কাজগুলো অ্যাসিঙ্ক্রোনাসভাবে হ্যান্ডেল করে

* **ট্রানজাকশনাল সেফটি:**
  অর্ডার ক্রিয়েশন, অর্ডার আইটেম সেভ এবং স্টক হ্রাস **একটি DB ট্রানজাকশনের মধ্যে** করা হয়েছে, যা এটমিক এবং রোলব্যাক সক্ষম।

---

### **ট্রেড-অফ**

* **সরলতা বনাম কর্মক্ষমতা:**
  একটি বড় ট্রানজাকশন সহজে ডেটা কনসিস্টেন্সি নিশ্চিত করে এবং রোলব্যাক লজিক সরল করে। উচ্চ-লোড বা কনকারেন্ট কেসে পার্টিশন করা বা অপটিমিস্টিক লকিং বিবেচনা করা যেতে পারে।

* **I/O-হেভি অপারেশন কিউ করা:**
  ইনভয়েস জেনারেশন কিউ করা হয়েছে যাতে API দ্রুত রেসপন্স দিতে পারে এবং ব্যবহারকারীর অভিজ্ঞতা বজায় থাকে।

* **ইভেন্ট-ড্রিভেন ডিসকাপলিং:**
  Listener/Job আলাদা রাখা হয়েছে যাতে মূল অর্ডার লজিক পরিবর্তন না করেও নতুন ফিচার যোগ করা যায়।

---

### **কেন Repository + Service**

* **টেস্টেবল কোড:** Repository সহজে Mock করা যায় Unit Testing-এর জন্য।
* **পরিচ্ছন্ন ব্যবসায়িক লজিক:** Service-এ সমস্ত ডোমেইন স্পেসিফিক অপারেশন রাখা হয়েছে, যা কোড রক্ষণাবেক্ষণ ও এক্সটেনশন সহজ করে।

