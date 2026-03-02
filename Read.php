<?php
require 'db.php';
$stmt = $pdo->query("SELECT * FROM transactions ORDER BY id DESC");
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Transaction List</title>
    <style>
        body {
            font-family: Arial;
            background-color: #1a1a1a;
        }
        .container {
            max-width: 900px;
            margin: 30px auto;
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 0 15px rgba(255, 140, 0, 0.2);
        }
        h2 {
            text-align: center;
            color: #1a1a1a;
            border-bottom: 3px solid #ff8c00;
            padding-bottom: 15px;
        }
        .btn-container {
            text-align: center;
            margin-bottom: 20px;
        }
        .btn {
            background-color: #ff8c00;
            color: white;
            padding: 10px 20px;
            border-radius: 4px;
            text-decoration: none;
            display: inline-block;
            cursor: pointer;
            font-weight: bold;
        }
        .btn:hover {
            background-color: #ff6600;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            border: 1px solid #ff8c00;
        }
        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        th {
            background-color: #1a1a1a;
            color: #ff8c00;
            font-weight: bold;
        }
        tr:hover {
            background-color: #f9f9f9;
        }
        .action-links a {
            padding: 5px 10px;
            margin: 0 5px;
            border-radius: 4px;
            text-decoration: none;
            font-size: 12px;
            font-weight: bold;
        }
        .edit-link {
            background-color: #ff8c00;
            color: white;
        }
        .edit-link:hover {
            background-color: #ff6600;
        }
        .delete-link {
            background-color: #d32f2f;
            color: white;
        }
        .delete-link:hover {
            background-color: #b71c1c;
        }
        .empty-message {
            text-align: center;
            padding: 20px;
            color: #999;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Transaction List</h2>
        
        <div class="btn-container">
            <a href="index.php" class="btn">+ Add New Transaction</a>
        </div>
        
        <?php if (empty($rows)): ?>
            <div class="empty-message">
                <p>No transactions found. <a href="index.php">Add one now</a></p>
            </div>
        <?php else: ?>
            <table>
                <tr>
                    <th>ID</th>
                    <th>Item</th>
                    <th>Price</th>
                    <th>Qty</th>
                    <th>Total</th>
                    <th>Action</th>
                </tr>
                
                <?php foreach ($rows as $row): ?>
                <tr>
                    <td><?= htmlspecialchars($row['id']) ?></td>
                    <td><?= htmlspecialchars($row['item']) ?></td>
                    <td>$<?= number_format($row['price'], 2) ?></td>
                    <td><?= htmlspecialchars($row['qty']) ?></td>
                    <td>$<?= number_format($row['total'], 2) ?></td>
                    <td class="action-links">
                        <a href="update.php?id=<?= $row['id'] ?>" class="edit-link">Edit</a>
                        <a href="delete.php?id=<?= $row['id'] ?>" class="delete-link" onclick="return confirm('Are you sure?')">Delete</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </table>
        <?php endif; ?>
    </div>
</body>
</html>