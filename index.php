<!DOCTYPE html>
<html>
<head>
    <title>Transaction Form</title>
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
            box-shadow: 0 0 10px rgba(0,0,0,0.3);
        }
        h2 {
            text-align: center;
            color: #1a1a1a;
            border-bottom: 3px solid #ff8c00;
            padding-bottom: 15px;
        }
        .form-group {
            margin-bottom: 15px;
        }
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
            color: #1a1a1a;
        }
        input {
            width: 100%;
            padding: 8px;
            border: 2px solid #ff8c00;
            border-radius: 4px;
            box-sizing: border-box;
        }
        input:focus {
            outline: none;
            border-color: #ff6600;
            box-shadow: 0 0 5px rgba(255, 140, 0, 0.3);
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
        .error {
            color: red;
            margin-bottom: 15px;
        }
        .link-container {
            text-align: center;
            margin-top: 20px;
        }
        .link-container a {
            background-color: #ff8c00;
            color: white;
            padding: 10px 20px;
            border-radius: 4px;
            text-decoration: none;
            display: inline-block;
        }
        .link-container a:hover {
            background-color: #ff6600;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Add Transaction</h2>
        
        <form method="post" action="create.php">
            <div class="form-group">
                <label for="item">Item:</label>
                <input type="text" id="item" name="item" required>
            </div>
            
            <div class="form-group">
                <label for="price">Price:</label>
                <input type="number" id="price" name="price" step="0.01" required>
            </div>
            
            <div class="form-group">
                <label for="qty">Quantity:</label>
                <input type="number" id="qty" name="qty" required>
            </div>
            
            <button type="submit">Save</button>
        </form>
        
        <div class="link-container">
            <a href="read.php">View Transactions</a>
        </div>
    </div>
</body>
</html>