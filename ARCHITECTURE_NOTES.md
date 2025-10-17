# ARCHITECTURE_NOTES

## ENGLISH
**Overview**
This project implements a modular, event-driven Order Fulfillment System. Key principles:
- Separation of concerns: Controllers -> Services -> Repositories -> Eloquent
- Event-driven side-effects: OrderPlaced event triggers listeners for balance update, audit, email (simulated), and jobs.
- Transactions: Order creation and stock decrement wrapped in DB transaction for atomicity.

**Trade-offs**
- Simplicity vs performance: using single DB transaction simplifies consistency but can be tuned (optimistic locking or per-item tasks) for scale.
- Invoices created via queued jobs to offload heavy IO.

**Why Repository + Service**
- Testing: easier to mock repositories.
- Clear business logic encapsulation in services.

## বাংলা
**সংক্ষিপ্ত বিবরণ**
- ক্লিন লেয়ারিং: Controller → Service → Repository → Eloquent ORM।
- Event-Driven প্যাটার্ন: `OrderPlaced` ইভেন্টে প্রতিটি সার্ভিস-সাইড-অ্যাকশন আলাদা Listener/Job হিসাবে রাখা হয়েছে।
- ট্রানজাকশনাল সেফটি: অর্ডার ক্রিয়েশন, আইটেম সেভ ও স্টক হ্রাস একক DB transaction এ করা হয়েছে।

**ট্রেড-অফ**
- সরলতা বনাম কর্মক্ষমতা: একটি বড় রিলেশনাল transaction সিস্টেমকে সহজভাবে সুরক্ষিত করে; কনকারেন্ট, উচ্চ-লোড সিচুয়েশনে পার্টিশন করা বিবেচ্য।
- ইনভয়েস জেনারেশনকে কিউ করা হয়েছে যাতে শিক্ষানবিস অনুরোধ দ্রুত রেসপন্স পায়।
