# API_DOCS (ENGLISH)

### 1️⃣ Create Order

**POST /api/orders**

* Auth: Bearer token (Sanctum)
* Request Body:

```json
{
  "buyer_id": 2,
  "items": [
    {"product_id": 10, "quantity": 2},
    {"product_id": 15, "quantity": 1}
  ]
}
```

* Response: 201 Created

```json
{
  "order_id": 1,
  "order_number": "ORD-0001"
}
```

* Notes:

  * Validation errors: 422 Unprocessable Entity with details.
  * Policies: buyer may only create orders for self (ensure `buyer_id === authenticated user id`).

---

### 2️⃣ Get Order Details

**GET /api/orders/{order_id}**

* Auth: Bearer token (Sanctum)
* Response: 200 OK

```json
{
  "data": {
    "id": 1,
    "order_number": "ORD-0001",
    "buyer_id": 2,
    "total_amount": 1200,
    "status": "pending",
    "invoiced_at": null,
    "items": [
      {"product_id": 10, "seller_id": 5, "quantity": 2, "price": 500},
      {"product_id": 15, "seller_id": 8, "quantity": 1, "price": 200}
    ]
  }
}
```

---

### 3️⃣ Mark Order as Paid

**POST /api/orders/{order_id}/pay**

* Auth: Bearer token (Sanctum)
* Request Body:

```json
{
  "amount_paid": 1200
}
```

* Response: 200 OK

```json
{
  "order_id": 1,
  "status": "paid",
  "invoiced_at": "2025-10-17T21:00:00Z"
}
```

* Notes:

  * Validation error if `amount_paid < total_amount` → 422 Unprocessable Entity.
  * Triggers invoice generation job and queued listeners.

---

### 4️⃣ Validation Errors

* 422 Unprocessable Entity with details like:

```json
{
  "message": "The given data was invalid.",
  "errors": {
    "buyer_id": ["The buyer id field is required."],
    "items.0.quantity": ["The quantity must be at least 1."]
  }
}
```

---

### 5️⃣ Policies / Authorization

* Buyer can only create orders for themselves.
* Only authorized users can mark orders as paid.

