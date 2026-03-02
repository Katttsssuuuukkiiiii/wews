<?php
require 'db.php';
require 'functions.php';

$id = $_GET['id'] ?? '';
$errors = [];


$stmt = $pdo->prepare("SELECT * FROM transactions WHERE id = :id");
$stmt->execute([':id' => $id]);
$data = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$data) {
    die("Record not found!");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $item = $_POST['item'] ?? '';
    $price = $_POST['price'] ?? '';
    $qty = $_POST['qty'] ?? '';
    
    
    if (empty($item)) {
        $errors[] = "Item name is required";
    }
    
    if (!validateNumber($price)) {
        $errors[] = "Price must be a positive number";
    }
    
    if (!validateNumber($qty)) {
        $errors[] = "Quantity must be a positive number";
    }
    
    
    if (empty($errors)) {
        $total = computeTotal($price, $qty);
        
        $sql = "UPDATE transactions 
                SET item=:item, price=:price, qty=:qty, total=:total
                WHERE id=:id";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':item' => $item,
            ':price' => $price,
            ':qty' => $qty,
            ':total' => $total,
            ':id' => $id
        ]);
        
        redirectPage("read.php");
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Update Transaction</title>
    <style>
        body {
            font-family: Arial;
            background-color: #1a1a1a;
        }
        .container {
            width: 400px;
            margin: 50px auto;
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(223, 104, 8, 0.3);
        }
        h2 {
            color: #1a1a1a;
            border-bottom: 3px solid #ff8c00;
            padding-bottom: 15px;
        }
        .error {
            color: #d32f2f;
            margin-bottom: 15px;
            padding: 10px;
            background-color: #ffebee;
            border: 2px solid #d32f2f;
            border-radius: 4px;
        }
        button {
            width: 100%;
            padding: 10px;
            background-color: #ff8c00;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
            font-weight: bold;
        }
        button:hover {
            background-color: #ff6600;
        }
        input {
            width: 100%;
            padding: 8px;
            margin: 5px 0 15px 0;
            border: 2px solid #ff8c00;
            border-radius: 4px;
            box-sizing: border-box;
        }
        input:focus {
            outline: none;
            border-color: #ff6600;
            box-shadow: 0 0 5px rgba(255, 140, 0, 0.3);
        }
        label {
            display: block;
            font-weight: bold;
            margin-top: 10px;
            color: #1a1a1a;
        }
        a {
            color: #ff8c00;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Update Transaction</h2>
        
        <?php
        foreach ($errors as $error) {
            echo "<div class='error'>$error</div>";
        }
        ?>
        
        <form method="post">
            <label>Item:</label>
            <input type="text" name="item" value="<?php echo htmlspecialchars($_POST['item'] ?? $data['item']); ?>" required>
            
            <label>Price:</label>
            <input type="number" name="price" step="0.01" value="<?php echo htmlspecialchars($_POST['price'] ?? $data['price']); ?>" required>
            
            <label>Quantity:</label>
            <input type="number" name="qty" value="<?php echo htmlspecialchars($_POST['qty'] ?? $data['qty']); ?>" required>
            
            <button type="submit">Update Transaction</button>
        </form>
        
        <a href="read.php" style="display:inline-block; margin-top: 15px; color: #007bff; text-decoration: none;">← Back to List</a>
    </div>
</body>
</html>