# API ENDPOINTS DOCUMENTATION

## Barcode API

### Generate Barcode
```
Endpoint: POST /pages/owner/products.php
Form Data:
  - action: generate_barcode
  - product_id: [int]

Response: Barcode format MAS-[00000XXX]
Example: MAS-00000001

```

### Get Product by Barcode
```
Function: getProductByBarcode($barcode, $db)
Returns: Product data (id, name, price, stock, image, etc.)
Example: 
  $product = getProductByBarcode('MAS-00000001', $db);
  // Use in Point of Sale system
```

## Cart API

### Add to Cart
```
Endpoint: POST /api/add_to_cart.php
JSON Body:
{
  "product_id": 1,
  "quantity": 2
}

Response:
{
  "success": true,
  "message": "Produk berhasil ditambahkan ke keranjang"
}
```

### Remove from Cart
```
Endpoint: POST /api/remove_from_cart.php
JSON Body:
{
  "product_id": 1
}

Response:
{
  "success": true,
  "message": "Produk dihapus dari keranjang"
}
```

### Get Cart Count
```
Endpoint: GET /api/get_cart_count.php
Response:
{
  "count": 3
}
```

### Get Cart Items
```
Endpoint: GET /api/get_cart_items.php (custom)
Response:
{
  "items": [
    {
      "id": 1,
      "product_name": "Keripik Singkong",
      "price": 15000,
      "quantity": 2,
      "subtotal": 30000
    }
  ],
  "total": 30000
}
```

## Checkout API

### Checkout
```
Endpoint: POST /api/checkout.php
JSON Body:
{
  "payment_method": "cash" | "transfer" | "kartu"
}

Response:
{
  "success": true,
  "message": "Checkout berhasil",
  "invoice": "INV-20260501120000-1234"
}
```

## Search API

### Search Products
```
Endpoint: GET /api/search_products.php?q=[query]

Example URLs:
- /api/search_products.php?q=keripik
- /api/search_products.php?q=MAS-00000001

Response:
{
  "products": [
    {
      "id": 1,
      "product_code": "MAS-001",
      "product_name": "Keripik Singkong Pedas",
      "category": "Makanan Ringan",
      "price": 15000,
      "stock": 100,
      "barcode": "MAS-00000001",
      "image_path": ""
    }
  ]
}
```

## Authentication API

### Login
```
Endpoint: POST /login.php
Form Data:
  - username: [string]
  - password: [string]

On Success: Redirect to dashboard based on role
On Failure: Error message displayed
```

### Register
```
Endpoint: POST /register.php
Form Data:
  - username: [string]
  - email: [string]
  - password: [string]
  - password_confirm: [string]
  - full_name: [string]
  - phone: [string]

Response: Success message or error message
```

### Forgot Password
```
Endpoint: POST /forgot_password.php
Form Data:
  - email: [string]

Response: Reset link (in demo, displayed on screen)
```

### Reset Password
```
Endpoint: POST /reset_password.php
Form Data:
  - token: [string]
  - password: [string]
  - password_confirm: [string]

Response: Success or error message
```

## Reports API

### Get Sales Report
```
Function: getSalesReport($start_date, $end_date, $db)
Parameters:
  - start_date: YYYY-MM-DD format
  - end_date: YYYY-MM-DD format

Returns: Array of sales data with details
```

### Get Total Sales
```
Function: getTotalSales($start_date, $end_date, $db)
Parameters:
  - start_date: YYYY-MM-DD format
  - end_date: YYYY-MM-DD format

Returns: Total amount (decimal)
```

## Product Management API

### Add Product
```
Function: addProduct($data, $db)
$data array:
{
  'product_code': 'MAS-001',
  'product_name': 'Product Name',
  'category': 'Category',
  'description': 'Description',
  'price': 15000,
  'stock': 100,
  'stock_min': 10,
  'barcode': 'MAS-00000001',
  'image_path': '/uploads/product.jpg'
}

Returns: Boolean (true on success)
```

### Update Product
```
Function: updateProduct($id, $data, $db)
Same $data array format as addProduct

Returns: Boolean (true on success)
```

### Delete Product
```
Function: deleteProduct($id, $db)

Returns: Boolean (true on success)
```

### Get All Products
```
Function: getAllProducts($db)

Returns: Array of all products
```

### Get Product by ID
```
Function: getProductById($id, $db)

Returns: Single product data or null
```

## Stock Management API

### Update Stock
```
Function: updateStock($product_id, $quantity, $type, $db)
Parameters:
  - product_id: [int]
  - quantity: [int]
  - type: 'in' | 'out'

Returns: Boolean (true on success)
```

### Record Stock Movement
```
Automatic when updateStock is called:
- Logs movement in stock_movements table
- Tracks reference type (sale, adjustment, etc.)
```

## User Management API

### Login User
```
Function: loginUser($username, $password, $db)

Returns: Boolean (true on success, sets $_SESSION)
```

### Get User Role
```
Function: getUserRole()

Returns: 'owner' | 'admin' | 'customer' | null
```

### Check if Logged In
```
Function: isUserLoggedIn()

Returns: Boolean
```

### Logout User
```
Function: logoutUser()

Returns: Boolean (true on success, destroys session)
```

## Error Handling

All API endpoints return JSON format:

### Success Response
```json
{
  "success": true,
  "message": "Operation completed",
  "data": {...}
}
```

### Error Response
```json
{
  "success": false,
  "message": "Error description"
}
```

## Authentication

### Required Headers for API Calls
```
Content-Type: application/json
```

### Session-based Authentication
- User must be logged in (session active)
- Check via `isUserLoggedIn()` function
- Role-based access control enforced

### Token-based Reset
- Reset password uses time-limited token
- Token valid for 24 hours
- One-time use only

---

**API Version**: 1.0  
**Last Updated**: 2026
