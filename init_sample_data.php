<?php
include 'config/database.php';

$products = [
    [
        'product_code' => 'MAS-001',
        'product_name' => 'Keripik Singkong Pedas',
        'category' => 'Makanan Ringan',
        'description' => 'Keripik singkong renyah dengan rasa pedas yang menggugah selera',
        'price' => 15000,
        'stock' => 100,
        'stock_min' => 10,
        'barcode' => 'MAS-00000001'
    ],
    [
        'product_code' => 'MAS-002',
        'product_name' => 'Kacang Goreng Gula',
        'category' => 'Makanan Ringan',
        'description' => 'Kacang goreng manis dengan lapisan gula yang gurih',
        'price' => 20000,
        'stock' => 80,
        'stock_min' => 10,
        'barcode' => 'MAS-00000002'
    ],
    [
        'product_code' => 'MAS-003',
        'product_name' => 'Roti Tawar',
        'category' => 'Roti & Pastry',
        'description' => 'Roti tawar putih berkualitas premium',
        'price' => 30000,
        'stock' => 50,
        'stock_min' => 5,
        'barcode' => 'MAS-00000003'
    ],
    [
        'product_code' => 'MAS-004',
        'product_name' => 'Cookies Coklat',
        'category' => 'Kue & Cookies',
        'description' => 'Kue kering coklat lezat dengan topping kacang',
        'price' => 25000,
        'stock' => 60,
        'stock_min' => 10,
        'barcode' => 'MAS-00000004'
    ],
    [
        'product_code' => 'MAS-005',
        'product_name' => 'Dodol Tape',
        'category' => 'Makanan Tradisional',
        'description' => 'Dodol tape tradisional asli Cilegon',
        'price' => 35000,
        'stock' => 40,
        'stock_min' => 5,
        'barcode' => 'MAS-00000005'
    ],
    [
        'product_code' => 'MAS-006',
        'product_name' => 'Martabak Telur',
        'category' => 'Makanan Goreng',
        'description' => 'Martabak goreng isi telur dan daging cincang',
        'price' => 18000,
        'stock' => 75,
        'stock_min' => 10,
        'barcode' => 'MAS-00000006'
    ],
    [
        'product_code' => 'MAS-007',
        'product_name' => 'Tahu Goreng',
        'category' => 'Makanan Goreng',
        'description' => 'Tahu goreng kuning garing dengan bumbu spesial',
        'price' => 12000,
        'stock' => 90,
        'stock_min' => 15,
        'barcode' => 'MAS-00000007'
    ],
    [
        'product_code' => 'MAS-008',
        'product_name' => 'Perkedel',
        'category' => 'Makanan Goreng',
        'description' => 'Perkedel kentang gurih dengan parutan keju',
        'price' => 10000,
        'stock' => 120,
        'stock_min' => 20,
        'barcode' => 'MAS-00000008'
    ],
    [
        'product_code' => 'MAS-009',
        'product_name' => 'Carica Coklat',
        'category' => 'Makanan Ringan',
        'description' => 'Carica buah dengan lapisan coklat premium',
        'price' => 22000,
        'stock' => 55,
        'stock_min' => 10,
        'barcode' => 'MAS-00000009'
    ],
    [
        'product_code' => 'MAS-010',
        'product_name' => 'Bolu Kukus',
        'category' => 'Kue & Cookies',
        'description' => 'Bolu kukus lembut dengan berbagai rasa',
        'price' => 28000,
        'stock' => 45,
        'stock_min' => 8,
        'barcode' => 'MAS-00000010'
    ]
];

$inserted = 0;
foreach ($products as $product) {
    $product_code = $db->real_escape_string($product['product_code']);
    $product_name = $db->real_escape_string($product['product_name']);
    $category = $db->real_escape_string($product['category']);
    $description = $db->real_escape_string($product['description']);
    $price = $product['price'];
    $stock = $product['stock'];
    $stock_min = $product['stock_min'];
    $barcode = $db->real_escape_string($product['barcode']);
    
    $sql = "INSERT IGNORE INTO products (product_code, product_name, category, description, price, stock, stock_min, barcode) 
            VALUES ('$product_code', '$product_name', '$category', '$description', $price, $stock, $stock_min, '$barcode')";
    
    if ($db->query($sql)) {
        $inserted++;
    }
}

echo "<h2>Database Initialization Success!</h2>";
echo "<p>$inserted produk sample telah ditambahkan ke database.</p>";
echo "<p><a href='/toko_mas_FINAL_FIX/login.php'>Klik di sini untuk login</a></p>";

$db->close();
?>
