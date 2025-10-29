<?php
require 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_product'])) {
    $name = $_POST['product_name'];
    $category = $_POST['category'];
    $supplier = $_POST['supplier'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];
    
    $sql = "INSERT INTO products (name, category, price, stock, supplier, description, created_at) 
            VALUES (:name, :category, :price, :stock, :supplier, :description, NOW())";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':name' => $name,
        ':category' => $category,
        ':price' => $price,
        ':stock' => $stock,
        ':supplier' => $supplier,
        ':description' => $description
    ]);
    
    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}

$sql = "SELECT * FROM products ORDER BY created_at ASC";
$stmt = $pdo->query($sql);
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products List</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: Arial, sans-serif;
            padding: 20px;
            color: white;
            background: url(https://cdn.wallpapersafari.com/47/38/Tslirv.jpg);
            background-size: cover;
        }
        
        h1 {
            text-align: center;
            color: black;
            margin-bottom: 30px;
            text-shadow: 0 2px 4px rgba(0,0,0,0.5);
        }
        
        .form-container {
            background: #2d2d2d;
            padding: 30px;
            border-radius: 8px;
            border: 2px solid #444;
            max-width: 800px;
            margin: 0 auto 30px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.3);
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        label {
            display: block;
            margin-bottom: 5px;
            color: #e0e0e0;
            font-weight: bold;
        }
        
        input[type="text"],
        input[type="number"],
        select,
        textarea {
            width: 100%;
            padding: 10px;
            border: 2px solid #555;
            border-radius: 4px;
            font-size: 14px;
            background-color: #1a1a1a;
            color: #e0e0e0;
            transition: border-color 0.3s;
        }
        
        input[type="text"]:focus,
        input[type="number"]:focus,
        select:focus,
        textarea:focus {
            outline: none;
            border-color: #2196F3;
        }
        
        select {
            cursor: pointer;
        }
        
        textarea {
            min-height: 80px;
            resize: vertical;
        }
        
        .btn {
            background-color: #2196F3;
            color: white;
            padding: 12px 30px;
            border: 2px solid #1976D2;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
            width: 100%;
            margin-top: 10px;
            transition: all 0.3s;
        }
        
        .btn:hover {
            background-color: #1976D2;
            border-color: #0d47a1;
            box-shadow: 0 4px 8px rgba(33, 150, 243, 0.3);
        }
        
        table {
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
            background: #2d2d2d;
            border-collapse: collapse;
            box-shadow: 0 4px 8px rgba(0,0,0,0.3);
            border-radius: 8px;
            overflow: hidden;
            border: 2px solid #444;
        }
        
        thead {
            background-color: #2196F3;
            color: white;
        }
        
        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #444;
            border-right: 1px solid #444;
        }
        
        th:last-child,
        td:last-child {
            border-right: none;
        }
        
        th {
            font-weight: bold;
        }
        
        tbody tr {
            background-color: #2d2d2d;
            transition: background-color 0.2s;
        }
        
        tbody tr:hover {
            background-color: #3a3a3a;
        }
        
        tbody tr:last-child td {
            border-bottom: none;
        }

        .logout-btn {
            display: block;
            width: 200px;
            margin: 30px auto;
            text-align: center;
            background-color: #f44336;
            color: white;
            padding: 12px 30px;
            border-radius: 4px;
            text-decoration: none;
            font-weight: bold;
            border: 2px solid #d32f2f;
            transition: all 0.3s;
        }

        .logout-btn:hover {
            background-color: #d32f2f;
            box-shadow: 0 4px 8px rgba(244, 67, 54, 0.3);
        }
    </style>
</head>
<body>
    <h1>Products List</h1>
    
    <div class="form-container">
        <form method="POST" action="">
            <div class="form-group">
                <label for="product_name">Product Name:</label>
                <input type="text" id="product_name" name="product_name" required>
            </div>
            
            <div class="form-group">
                <label for="category">Category:</label>
                <select id="category" name="category" required>
                    <option value="">Select a category</option>
                    <option value="Electronics">Electronics</option>
                    <option value="Clothing">Clothing</option>
                    <option value="Home & Kitchen">Home & Kitchen</option>
                    <option value="Sports">Sports</option>
                    <option value="Books">Books</option>
                </select>
            </div>
            
            <div class="form-group">
                <label for="price">Price:</label>
                <input type="number" id="price" name="price" step="0.01" required>
            </div>
            
            <div class="form-group">
                <label for="stock">Stock:</label>
                <input type="number" id="stock" name="stock" required>
            </div>
            
            <div class="form-group">
                <label for="supplier">Supplier:</label>
                <input type="text" id="supplier" name="supplier" required>
            </div>
            
            <div class="form-group">
                <label for="description">Description:</label>
                <textarea id="description" name="description" required></textarea>
            </div>
            
            <button type="submit" name="add_product" class="btn">Add Product</button>
        </form>
    </div>
    
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Category</th>
                <th>Price</th>
                <th>Stock</th>
                <th>Supplier</th>
                <th>Description</th>
                <th>Created At</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($products) > 0): ?>
                <?php foreach ($products as $product): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($product['ID']); ?></td>
                        <td><?php echo htmlspecialchars($product['Name']); ?></td>
                        <td><?php echo htmlspecialchars($product['Category']); ?></td>
                        <td><?php echo htmlspecialchars($product['Price']); ?></td>
                        <td><?php echo htmlspecialchars($product['Stock']); ?></td>
                        <td><?php echo htmlspecialchars($product['Supplier']); ?></td>
                        <td><?php echo htmlspecialchars($product['Description']); ?></td>
                        <td><?php echo htmlspecialchars($product['Created_at']); ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="8" style="text-align: center;">No products found</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <a href="logout.php" class="logout-btn">Logout</a>

</body>
</html>
