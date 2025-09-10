# 📦 E-Commerce API (Laravel + Sanctum)

API ini dibuat menggunakan **Laravel 10** dengan autentikasi **Sanctum**.  
Fitur meliputi: manajemen user, produk, kategori, cart, dan order.

---

## 🗄️ Struktur Tabel

### User

| Kolom    | Tipe   | Keterangan                 |
| -------- | ------ | -------------------------- |
| id       | PK     | Auto increment             |
| name     | string | Nama user                  |
| email    | string | Email unik                 |
| password | string | Password (disimpan hash)   |
| role     | enum   | `user` (default) / `admin` |

---

### Product

| Kolom       | Tipe    | Keterangan           |
| ----------- | ------- | -------------------- |
| id          | PK      | Auto increment       |
| name        | string  | Nama produk          |
| description | text    | Deskripsi produk     |
| price       | decimal | Harga produk         |
| stock       | int     | Jumlah stok          |
| category_id | FK      | Relasi ke `Category` |

---

### Cart

| Kolom   | Tipe | Keterangan       |
| ------- | ---- | ---------------- |
| id      | PK   | Auto increment   |
| user_id | FK   | Relasi ke `User` |

---

### CartItem

| Kolom      | Tipe | Keterangan               |
| ---------- | ---- | ------------------------ |
| id         | PK   | Auto increment           |
| cart_id    | FK   | Relasi ke `Cart`         |
| product_id | FK   | Relasi ke `Product`      |
| quantity   | int  | Jumlah item di keranjang |

---

### Order

| Kolom       | Tipe     | Keterangan                                            |
| ----------- | -------- | ----------------------------------------------------- |
| id          | PK       | Auto increment                                        |
| user_id     | FK       | Relasi ke `User`                                      |
| total_price | decimal  | Total harga order                                     |
| status      | enum     | `pending`, `paid`, `shipped`, `canceled`, `completed` |
| created_at  | datetime | Waktu dibuat                                          |

---

### OrderItem

| Kolom      | Tipe    | Keterangan                    |
| ---------- | ------- | ----------------------------- |
| id         | PK      | Auto increment                |
| order_id   | FK      | Relasi ke `Order`             |
| product_id | FK      | Relasi ke `Product`           |
| quantity   | int     | Jumlah item yang dibeli       |
| price      | decimal | Snapshot harga saat pembelian |

---

---

## 📚 Daftar Endpoint

### Auth

-   `POST /register` → Register user baru
-   `POST /login` → Login dan dapatkan token
-   `POST /logout` → Logout (hanya jika login)

### Product

-   `GET /product` → List semua produk
-   `GET /product/{id}` → Detail produk
-   `POST /product` → Tambah produk (admin only)
-   `PUT /product/{id}` → Update produk (admin only)
-   `DELETE /product/{id}` → Hapus produk (admin only)

### Cart (harus login)

-   `POST /cart` → Tambah item ke cart
-   `GET /cart` → Lihat isi cart
-   `PUT /cart/{id}` → Update item cart
-   `DELETE /cart/{id}` → Hapus item cart

### Order

-   `POST /order/beli` → Checkout cart menjadi order
-   `GET /order` → List order milik user login
-   `PUT /order/{id}/status` → Update status order (admin only)
-   `GET /orders` → List semua order (admin only)
-   `GET /order/{id}` → Detail order (admin only)

### Category (admin only)

-   `GET /category` → List semua kategori
-   `GET /category/{id}` → Detail kategori
-   `POST /category` → Tambah kategori
-   `PUT /category/{id}` → Update kategori
-   `DELETE /category/{id}` → Hapus kategori

---

## 🔑 Autentikasi

Semua endpoint (kecuali `POST /register`, `POST /login`, dan `GET /product`, `GET /category`) membutuhkan **Bearer Token** dari Laravel Sanctum.

Token ini diperoleh dari hasil **login**.  
Tambahkan ke dalam header setiap request yang membutuhkan autentikasi.

**Contoh Header**

```http
Authorization: Bearer 1|sdflkjsdlfkj32423lksdfjlsdfj
Accept: application/json
Content-Type: application/json
```

## 📝 Contoh Request & Response

### Register (POST /api/register)

**Request Body:**

```json
{
    "name": "John Doe",
    "email": "john@example.com",
    "password": "password123",
    "role": "user"
}
```

**Success Response (201):**

```json
{
    "message": "Berhasil mendaftar.",
    "data": {
        "id": 1,
        "name": "John Doe",
        "email": "john@example.com",
        "role": "user",
        "created_at": "2024-01-15T10:30:00.000000Z"
    }
}
```

**Error Response (422):**

```json
{
    "message": "The given data was invalid.",
    "errors": {
        "email": ["Email ini sudah terdaftar."],
        "password": ["Password minimal harus 6 karakter."]
    }
}
```

### Login (POST /api/login)

**Request Body:**

```json
{
    {
    "email": "john@example.com",
    "password": "password123"
}
}
```

**Success Response (201):**

```json
{
    {
    "message": "Login berhasil.",
    "access_token": "1|abcdef1234567890",
    "token_type": "Bearer"
}
}
```

**Error Response:**

```json
{
   {
    "message": "Login gagal, email atau password salah."
}
}
```

### Logout (POST /api/logout)

**Request Header:**

```text
Authorization: Bearer 1|abcdef1234567890
```

**Success Response (201):**

```json
{
    "message": "Logout berhasil."
}
```

**Error Response:**

```json
{
    "message": "Unauthenticated."
}
```

### Get Cart (GET /api/cart)

**Request Header:**

```text
Authorization: Bearer 1|abcdef1234567890
```

**Request Body:**

**Success Response (201):**

```json
{
    "cart_id": 1,
    "items": [
        {
            "id": 1,
            "product": "Laptop ASUS",
            "price": 12000000,
            "quantity": 2,
            "subtotal": 24000000
        },
        {
            "id": 2,
            "product": "Mouse Wireless",
            "price": 250000,
            "quantity": 1,
            "subtotal": 250000
        }
    ]
}
```

**Response Empty Cart:**

```json
{
    "message": "Cart kosong",
    "items": []
}
```

### Add to Cart (POST /api/cart)

**Request Header:**

```text
Authorization: Bearer {token}
Content-Type: application/json
```

**Request Body:**

```json
{
    "items": [
        {
            "product_id": 1,
            "quantity": 2
        },
        {
            "product_id": 3,
            "quantity": 1
        }
    ]
}
```

**Success Response (201):**

```json
{
    "message": "Produk berhasil ditambahkan ke cart",
    "items": [
        {
            "id": 1,
            "product_id": 1,
            "quantity": 2
        },
        {
            "id": 2,
            "product_id": 3,
            "quantity": 1
        }
    ]
}
```

**Response Error (422 - Validation Error):**

```json
{
    "message": "The given data was invalid.",
    "errors": {
        "items.0.product_id": ["The selected items.0.product_id is invalid."],
        "items.1.quantity": ["The items.1.quantity must be at least 1."]
    }
}
```

### Update Cart Item (PUT /api/cart/{id})

**Request Header:**

```text
Authorization: Bearer {token}
Content-Type: application/json
```

**Request Body:**

```json
{
    "quantity": 5
}
```

**Success Response (201):**

```json
{
    "message": "Jumlah produk berhasil diupdate",
    "item": {
        "id": 1,
        "cart_id": 1,
        "product_id": 1,
        "quantity": 5,
        "created_at": "2024-01-15T10:30:00.000000Z",
        "updated_at": "2024-01-15T11:45:00.000000Z"
    }
}
```

**Response Error (404 - Not Found):**

```json
{
    "message": "No query results for model [App\\Models\\CartItem] {id}"
}
```

### Delete Cart Item (DELETE /api/cart/{id})

**Request Header:**

```text
Authorization: Bearer {token}
```

**Success Response (201):**

```json
{
    "message": "Item berhasil dihapus dari cart"
}
```

**Response Error (404 - Not Found):**

```json
{
    "message": "No query results for model [App\\Models\\CartItem] {id}"
}
```

### Get All Categories (GET /api/category)

**Request Header:**

```text
Authorization: Bearer {admin_token}
```

**Success Response (201):**

```json
{
    "success": true,
    "message": "List semua kategori",
    "data": [
        {
            "id": 1,
            "name": "Elektronik",
            "created_at": "2024-01-15T10:30:00.000000Z",
            "updated_at": "2024-01-15T10:30:00.000000Z",
            "products": [
                {
                    "id": 1,
                    "name": "Laptop ASUS",
                    "price": 12000000,
                    "category_id": 1,
                    "created_at": "2024-01-15T11:00:00.000000Z",
                    "updated_at": "2024-01-15T11:00:00.000000Z"
                }
            ]
        },
        {
            "id": 2,
            "name": "Fashion",
            "created_at": "2024-01-15T10:35:00.000000Z",
            "updated_at": "2024-01-15T10:35:00.000000Z",
            "products": []
        }
    ]
}
```

**Response Error (404 - Not Found):**

```json
{
    "message": "No query results for model [App\\Models\\CartItem] {id}"
}
```

### Create Category (POST /api/category)

**Request Header:**

```text
Authorization: Bearer {token}
Content-Type: application/json
```

**Request Body:**

```json
{
    "name": "Furniture"
}
```

**Success Response (201):**

```json
{
    "success": true,
    "message": "Kategori berhasil ditambahkan",
    "data": {
        "id": 3,
        "name": "Furniture",
        "created_at": "2024-01-15T12:00:00.000000Z",
        "updated_at": "2024-01-15T12:00:00.000000Z"
    }
}
```

**Response Error (422 - Validation Error):**

```json
{
    "message": "The given data was invalid.",
    "errors": {
        "name": ["The name field is required."]
    }
}
```

### Get Category by ID (GET /api/category/{id})

**Request Header:**

```text
Authorization: Bearer {token}
```

**Success Response (201):**

```json
{
    "success": true,
    "message": "Detail kategori",
    "data": {
        "id": 1,
        "name": "Elektronik",
        "created_at": "2024-01-15T10:30:00.000000Z",
        "updated_at": "2024-01-15T10:30:00.000000Z",
        "products": [
            {
                "id": 1,
                "name": "Laptop ASUS",
                "price": 12000000,
                "category_id": 1,
                "created_at": "2024-01-15T11:00:00.000000Z",
                "updated_at": "2024-01-15T11:00:00.000000Z"
            },
            {
                "id": 2,
                "name": "Smartphone",
                "price": 5000000,
                "category_id": 1,
                "created_at": "2024-01-15T11:30:00.000000Z",
                "updated_at": "2024-01-15T11:30:00.000000Z"
            }
        ]
    }
}
```

**Response Error (404 - Not Found):**

```json
{
    "success": false,
    "message": "Kategori tidak ditemukan"
}
```

### Update Category (PUT /api/category/{id})

**Request Header:**

```text
Authorization: Bearer {token}
Content-Type: application/json
```

**Request Body:**

```json
{
    "name": "Electronics"
}
```

**Success Response (201):**

```json
{
    "success": true,
    "message": "Kategori berhasil diupdate",
    "data": {
        "id": 1,
        "name": "Electronics",
        "created_at": "2024-01-15T10:30:00.000000Z",
        "updated_at": "2024-01-15T12:30:00.000000Z"
    }
}
```

**Response Error (404 - Not Found):**

```json
{
    "success": false,
    "message": "Kategori tidak ditemukan"
}
```

### Delete Category (DELETE /api/category/{id})

**Request Header:**

```text
Authorization: Bearer {token}
Content-Type: application/json
```

**Success Response (201):**

```json
{
    "success": true,
    "message": "Kategori berhasil dihapus"
}
```

**Response Error (404 - Not Found):**

```json
{
    "success": false,
    "message": "Kategori tidak ditemukan"
}
```

### Get User Orders (GET /api/order)

**Request Header:**

```text
Authorization: Bearer {token}
Content-Type: application/json
```

**Success Response (201):**

```json
[
    {
        "id": 1,
        "user_id": 1,
        "total_price": 24500000,
        "status": "completed",
        "created_at": "2024-01-15T10:30:00.000000Z",
        "updated_at": "2024-01-15T12:30:00.000000Z",
        "order_items": [
            {
                "id": 1,
                "order_id": 1,
                "product_id": 1,
                "quantity": 2,
                "price": 12000000,
                "created_at": "2024-01-15T10:30:00.000000Z",
                "updated_at": "2024-01-15T10:30:00.000000Z",
                "product": {
                    "id": 1,
                    "name": "Laptop ASUS",
                    "price": 12000000,
                    "category_id": 1,
                    "created_at": "2024-01-15T11:00:00.000000Z",
                    "updated_at": "2024-01-15T11:00:00.000000Z"
                }
            },
            {
                "id": 2,
                "order_id": 1,
                "product_id": 3,
                "quantity": 1,
                "price": 500000,
                "created_at": "2024-01-15T10:30:00.000000Z",
                "updated_at": "2024-01-15T10:30:00.000000Z",
                "product": {
                    "id": 3,
                    "name": "Mouse Wireless",
                    "price": 500000,
                    "category_id": 1,
                    "created_at": "2024-01-15T11:30:00.000000Z",
                    "updated_at": "2024-01-15T11:30:00.000000Z"
                }
            }
        ]
    }
]
```

### Get All Orders - Admin Only (GET /api/orders)

**Request Header:**

```text
Authorization: Bearer {token}
Content-Type: application/json
```

**Success Response (201):**

```json
[
    {
        "id": 1,
        "user_id": 1,
        "total_price": 24500000,
        "status": "completed",
        "created_at": "2024-01-15T10:30:00.000000Z",
        "updated_at": "2024-01-15T12:30:00.000000Z",
        "order_items": [
            {
                "id": 1,
                "order_id": 1,
                "product_id": 1,
                "quantity": 2,
                "price": 12000000,
                "created_at": "2024-01-15T10:30:00.000000Z",
                "updated_at": "2024-01-15T10:30:00.000000Z",
                "product": {
                    "id": 1,
                    "name": "Laptop ASUS",
                    "price": 12000000,
                    "category_id": 1,
                    "created_at": "2024-01-15T11:00:00.000000Z",
                    "updated_at": "2024-01-15T11:00:00.000000Z"
                }
            }
        ],
        "user": {
            "id": 1,
            "name": "John Doe",
            "email": "john@example.com",
            "role": "user",
            "created_at": "2024-01-15T09:00:00.000000Z",
            "updated_at": "2024-01-15T09:00:00.000000Z"
        }
    },
    {
        "id": 2,
        "user_id": 2,
        "total_price": 5000000,
        "status": "pending",
        "created_at": "2024-01-15T11:00:00.000000Z",
        "updated_at": "2024-01-15T11:00:00.000000Z",
        "order_items": [
            {
                "id": 3,
                "order_id": 2,
                "product_id": 2,
                "quantity": 1,
                "price": 5000000,
                "created_at": "2024-01-15T11:00:00.000000Z",
                "updated_at": "2024-01-15T11:00:00.000000Z",
                "product": {
                    "id": 2,
                    "name": "Smartphone",
                    "price": 5000000,
                    "category_id": 1,
                    "created_at": "2024-01-15T11:30:00.000000Z",
                    "updated_at": "2024-01-15T11:30:00.000000Z"
                }
            }
        ],
        "user": {
            "id": 2,
            "name": "Jane Smith",
            "email": "jane@example.com",
            "role": "user",
            "created_at": "2024-01-15T10:00:00.000000Z",
            "updated_at": "2024-01-15T10:00:00.000000Z"
        }
    }
]
```

### Get Order Detail - Admin Only (GET /api/order/{id})

**Request Header:**

```text
Authorization: Bearer {token}
Content-Type: application/json
```

**Success Response (201):**

```json
{
    "id": 1,
    "user_id": 1,
    "total_price": 24500000,
    "status": "completed",
    "created_at": "2024-01-15T10:30:00.000000Z",
    "updated_at": "2024-01-15T12:30:00.000000Z",
    "order_items": [
        {
            "id": 1,
            "order_id": 1,
            "product_id": 1,
            "quantity": 2,
            "price": 12000000,
            "created_at": "2024-01-15T10:30:00.000000Z",
            "updated_at": "2024-01-15T10:30:00.000000Z",
            "product": {
                "id": 1,
                "name": "Laptop ASUS",
                "price": 12000000,
                "category_id": 1,
                "created_at": "2024-01-15T11:00:00.000000Z",
                "updated_at": "2024-01-15T11:00:00.000000Z"
            }
        },
        {
            "id": 2,
            "order_id": 1,
            "product_id": 3,
            "quantity": 1,
            "price": 500000,
            "created_at": "2024-01-15T10:30:00.000000Z",
            "updated_at": "2024-01-15T10:30:00.000000Z",
            "product": {
                "id": 3,
                "name": "Mouse Wireless",
                "price": 500000,
                "category_id": 1,
                "created_at": "2024-01-15T11:30:00.000000Z",
                "updated_at": "2024-01-15T11:30:00.000000Z"
            }
        }
    ]
}
```

### Update Order Status - Admin Only (PUT /api/order/{id}/status)

**Request Header:**

```text
Authorization: Bearer {token}
Content-Type: application/json
```

**Request Body:**

```json
{
    "status": "shipped"
}
```

**Success Response (201):**

```json
{
    "message": "Status order berhasil diupdate",
    "order": {
        "id": 1,
        "user_id": 1,
        "total_price": 24500000,
        "status": "shipped",
        "created_at": "2024-01-15T10:30:00.000000Z",
        "updated_at": "2024-01-15T13:00:00.000000Z",
        "order_items": [
            {
                "id": 1,
                "order_id": 1,
                "product_id": 1,
                "quantity": 2,
                "price": 12000000,
                "created_at": "2024-01-15T10:30:00.000000Z",
                "updated_at": "2024-01-15T10:30:00.000000Z",
                "product": {
                    "id": 1,
                    "name": "Laptop ASUS",
                    "price": 12000000,
                    "category_id": 1,
                    "created_at": "2024-01-15T11:00:00.000000Z",
                    "updated_at": "2024-01-15T11:00:00.000000Z"
                }
            }
        ]
    }
}
```

**Response Error (422 - Validation Error):**

```json
{
    "message": "The given data was invalid.",
    "errors": {
        "status": ["The selected status is invalid."]
    }
}
```

### Checkout (POST /api/order/beli)

**Request Header:**

```text
Authorization: Bearer {token}
Content-Type: application/json
```

**Success Response (201):**

```json
{
    "message": "Checkout berhasil",
    "order": {
        "id": 3,
        "user_id": 1,
        "total_price": 12500000,
        "status": "pending",
        "created_at": "2024-01-15T14:00:00.000000Z",
        "updated_at": "2024-01-15T14:00:00.000000Z",
        "order_items": [
            {
                "id": 4,
                "order_id": 3,
                "product_id": 1,
                "quantity": 1,
                "price": 12000000,
                "created_at": "2024-01-15T14:00:00.000000Z",
                "updated_at": "2024-01-15T14:00:00.000000Z",
                "product": {
                    "id": 1,
                    "name": "Laptop ASUS",
                    "price": 12000000,
                    "category_id": 1,
                    "created_at": "2024-01-15T11:00:00.000000Z",
                    "updated_at": "2024-01-15T11:00:00.000000Z"
                }
            },
            {
                "id": 5,
                "order_id": 3,
                "product_id": 3,
                "quantity": 1,
                "price": 500000,
                "created_at": "2024-01-15T14:00:00.000000Z",
                "updated_at": "2024-01-15T14:00:00.000000Z",
                "product": {
                    "id": 3,
                    "name": "Mouse Wireless",
                    "price": 500000,
                    "category_id": 1,
                    "created_at": "2024-01-15T11:30:00.000000Z",
                    "updated_at": "2024-01-15T11:30:00.000000Z"
                }
            }
        ]
    }
}
```

**Response Error (400 - Empty Cart):**

```json
{
    "message": "Cart kosong"
}
```

**Response Error (Stock Insufficient):**

```json
{
    "message": "Stok produk Laptop ASUS tidak cukup"
}
```

### Get All Products (GET /api/product)

**Success Response (201):**

```json
{
    "message": "Daftar product",
    "data": {
        "current_page": 1,
        "data": [
            {
                "id": 1,
                "name": "Laptop ASUS",
                "description": "Laptop ASUS ROG dengan spesifikasi tinggi",
                "price": 12000000,
                "stock": 15,
                "category_id": 1,
                "created_at": "2024-01-15T10:30:00.000000Z",
                "updated_at": "2024-01-15T10:30:00.000000Z",
                "category": {
                    "id": 1,
                    "name": "Elektronik",
                    "created_at": "2024-01-15T09:00:00.000000Z",
                    "updated_at": "2024-01-15T09:00:00.000000Z"
                }
            },
            {
                "id": 2,
                "name": "Smartphone",
                "description": "Smartphone flagship dengan kamera terbaik",
                "price": 5000000,
                "stock": 30,
                "category_id": 1,
                "created_at": "2024-01-15T11:00:00.000000Z",
                "updated_at": "2024-01-15T11:00:00.000000Z",
                "category": {
                    "id": 1,
                    "name": "Elektronik",
                    "created_at": "2024-01-15T09:00:00.000000Z",
                    "updated_at": "2024-01-15T09:00:00.000000Z"
                }
            }
        ],
        "first_page_url": "http://localhost:8000/api/product?page=1",
        "from": 1,
        "last_page": 2,
        "last_page_url": "http://localhost:8000/api/product?page=2",
        "links": [
            {
                "url": null,
                "label": "&laquo; Previous",
                "active": false
            },
            {
                "url": "http://localhost:8000/api/product?page=1",
                "label": "1",
                "active": true
            },
            {
                "url": "http://localhost:8000/api/product?page=2",
                "label": "2",
                "active": false
            },
            {
                "url": "http://localhost:8000/api/product?page=2",
                "label": "Next &raquo;",
                "active": false
            }
        ],
        "next_page_url": "http://localhost:8000/api/product?page=2",
        "path": "http://localhost:8000/api/product",
        "per_page": 10,
        "prev_page_url": null,
        "to": 10,
        "total": 15
    }
}
```

### Get Product by ID (GET /api/product/{id})

**Success Response (201):**

```json
{
    "message": "Detail product",
    "data": {
        "id": 1,
        "name": "Laptop ASUS",
        "description": "Laptop ASUS ROG dengan spesifikasi tinggi",
        "price": 12000000,
        "stock": 15,
        "category_id": 1,
        "created_at": "2024-01-15T10:30:00.000000Z",
        "updated_at": "2024-01-15T10:30:00.000000Z",
        "category": {
            "id": 1,
            "name": "Elektronik",
            "created_at": "2024-01-15T09:00:00.000000Z",
            "updated_at": "2024-01-15T09:00:00.000000Z"
        }
    }
}
```

**Response Error (404 - Not Found):**

```json
{
    "message": "Product tidak ditemukan"
}
```

### Create Product - Admin Only (POST /api/product)

**Request Header:**

```text
Authorization: Bearer {token}
Content-Type: application/json
```

**Request Body:**

```json
{
    "name": "Headphone Wireless",
    "description": "Headphone Bluetooth dengan noise cancellation",
    "price": 1500000,
    "stock": 25,
    "category_id": 1
}
```

**Success Response (201):**

```json
{
    "message": "Product berhasil ditambahkan",
    "data": {
        "id": 3,
        "name": "Headphone Wireless",
        "description": "Headphone Bluetooth dengan noise cancellation",
        "price": 1500000,
        "stock": 25,
        "category_id": 1,
        "created_at": "2024-01-15T12:00:00.000000Z",
        "updated_at": "2024-01-15T12:00:00.000000Z",
        "category": {
            "id": 1,
            "name": "Elektronik",
            "created_at": "2024-01-15T09:00:00.000000Z",
            "updated_at": "2024-01-15T09:00:00.000000Z"
        }
    }
}
```

**Response Error (422 - Validation Error):**

```json
{
    "message": "The given data was invalid.",
    "errors": {
        "name": ["Kolom name wajib diisi."],
        "price": ["Kolom price harus berupa angka."],
        "category_id": ["Kategori yang dipilih tidak valid."]
    }
}
```

### Update Product - Admin Only (PUT /api/product/{id})

**Request Header:**

```text
Authorization: Bearer {token}
Content-Type: application/json
```

**Request Body:**

```json
{
    "name": "Laptop ASUS ROG",
    "price": 12500000,
    "stock": 20
}
```

**Success Response (201):**

```json
{
    "message": "Product berhasil diupdate",
    "data": {
        "id": 1,
        "name": "Laptop ASUS ROG",
        "description": "Laptop ASUS ROG dengan spesifikasi tinggi",
        "price": 12500000,
        "stock": 20,
        "category_id": 1,
        "created_at": "2024-01-15T10:30:00.000000Z",
        "updated_at": "2024-01-15T12:30:00.000000Z",
        "category": {
            "id": 1,
            "name": "Elektronik",
            "created_at": "2024-01-15T09:00:00.000000Z",
            "updated_at": "2024-01-15T09:00:00.000000Z"
        }
    }
}
```

**Response Error (404 - Not Found):**

```json
{
    "message": "Product tidak ditemukan"
}
```

### Delete Product - Admin Only (DELETE /api/product/{id})

**Request Header:**

```text
Authorization: Bearer {token}
Content-Type: application/json
```

**Success Response (201):**

```json
{
    "message": "Product berhasil dihapus"
}
```

**Response Error (404 - Not Found):**

```json
{
    "message": "Product tidak ditemukan"
}
```

## 👨‍💻 Author

Dibuat oleh [fathirizkyy](https://github.com/fathirizkyy)
