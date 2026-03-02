<?php
$host = "localhost";
$username = "root";
$password = "";

try {
    
    $pdo = new PDO(
        "mysql:host=$host",
        $username,
        $password
    );
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    
    $pdo->exec("CREATE DATABASE IF NOT EXISTS pdo_transactions");
    
    
    $pdo = new PDO(
        "mysql:host=$host;dbname=pdo_transactions",
        $username,
        $password
    );
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    
    $sql = "CREATE TABLE IF NOT EXISTS transactions (
        id INT AUTO_INCREMENT PRIMARY KEY,
        item VARCHAR(100) NOT NULL,
        price DECIMAL(10, 2) NOT NULL,
        qty INT NOT NULL,
        total DECIMAL(10, 2) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    
    $pdo->exec($sql);
    
    echo "<html>";
    echo "<head><title>Setup Successful</title>";
    echo "<style>";
    echo "body { font-family: Arial; background-color: #1a1a1a; }";
    echo ".container { width: 500px; margin: 50px auto; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 0 15px rgba(255, 140, 0, 0.2); }";
    echo "h2 { color: #1a1a1a; border-bottom: 3px solid #ff8c00; padding-bottom: 15px; }";
    echo ".success { color: #2e7d32; padding: 15px; background-color: #e8f5e9; border: 2px solid #4caf50; border-radius: 4px; margin-bottom: 20px; }";
    echo "a { background-color: #ff8c00; color: white; padding: 10px 20px; border-radius: 4px; text-decoration: none; display: inline-block; font-weight: bold; }";
    echo "a:hover { background-color: #ff6600; }";
    echo "</style>";
    echo "</head>";
    echo "<body>";
    echo "<div class='container'>";
    echo "<h2>Database Setup Complete!</h2>";
    echo "<div class='success'>";
    echo "<strong>✓ Database 'pdo_transactions' created successfully</strong><br>";
    echo "<strong>✓ Table 'transactions' created successfully</strong><br><br>";
    echo "You can now use the application. Go ahead and use it!";
    echo "</div>";
    echo "<a href='index.php'>Go to Application →</a>";
    echo "</div>";
    echo "</body>";
    echo "</html>";
    
} catch (PDOException $e) {
    echo "<html>";
    echo "<head><title>Setup Error</title>";
    echo "<style>";
    echo "body { font-family: Arial; background-color: #1a1a1a; }";
    echo ".container { width: 500px; margin: 50px auto; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 0 15px rgba(255, 140, 0, 0.2); }";
    echo "h2 { color: #1a1a1a; border-bottom: 3px solid #ff8c00; padding-bottom: 15px; }";
    echo ".error { color: #d32f2f; padding: 15px; background-color: #ffebee; border: 2px solid #d32f2f; border-radius: 4px; }";
    echo "</style>";
    echo "</head>";
    echo "<body>";
    echo "<div class='container'>";
    echo "<h2>Setup Failed</h2>";
    echo "<div class='error'>";
    echo "<strong>Error:</strong> " . htmlspecialchars($e->getMessage());
    echo "</div>";
    echo "<p>Make sure XAMPP MySQL is running and try again.</p>";
    echo "</div>";
    echo "</body>";
    echo "</html>";
}
?>
