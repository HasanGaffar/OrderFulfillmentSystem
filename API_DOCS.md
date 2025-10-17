# API_DOCS

## ENGLISH
### POST /api/orders
- Auth: Bearer token (Sanctum)
- Request:
  {
    "buyer_id": int,
    "items": [{"product_id": int, "quantity": int}]
  }
- Response: 201 Created
  { "order_id": 1, "order_number": "ORD-XXXX" }

### Notes
- Validation errors: 422 with details.
- Policies: buyer may only create for self (recommend to check buyer_id === auth user id).

## বাংলা
### POST /api/orders
- অথরাইজেশন: Sanctum Bearer token
- রিকোয়েস্ট: উপরের মতো
- রেসপন্স: 201 (order_id ও order_number প্রদান করবে)
- নোট: ভ্যালিডেশন এরর হলে 422 রিটার্ন হবে। পলিসি প্রয়োগ করে নিশ্চিত করুন ক্রেতা শুধুমাত্র তার নিজের নামে অর্ডার করে।
