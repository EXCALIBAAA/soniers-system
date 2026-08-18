<!DOCTYPE html>
<html>
<head>
    <title>Database Setup - Sonier's Gym</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; background: #f5f5f5; }
        .container { max-width: 800px; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .btn { background: #007cba; color: white; padding: 12px 24px; border: none; border-radius: 4px; cursor: pointer; font-size: 16px; }
        .btn:hover { background: #005a85; }
        .success { background: #d4edda; color: #155724; padding: 15px; border-radius: 4px; margin: 10px 0; }
        .error { background: #f8d7da; color: #721c24; padding: 15px; border-radius: 4px; margin: 10px 0; }
        .info { background: #d1ecf1; color: #0c5460; padding: 15px; border-radius: 4px; margin: 10px 0; }
        pre { background: #f8f9fa; padding: 15px; border-radius: 4px; overflow-x: auto; }
        h1 { color: #333; }
        h2 { color: #666; margin-top: 30px; }
    </style>
</head>
<body>
    <div class="container">
        <h1>🏋️ Database Setup - Sonier's Fitness Gym</h1>
        
        <?php
        if (isset($_POST['create_db'])) {
            try {
                // Connection without database
                $pdo = new PDO("mysql:host=localhost", "root", "");
                $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                
                // Create database
                $pdo->exec("CREATE DATABASE IF NOT EXISTS soniers_fitness_gym");
                echo '<div class="success">✅ Database "soniers_fitness_gym" created successfully!</div>';
                
                // Select database
                $pdo->exec("USE soniers_fitness_gym");
                
                // Create tables
                $sql = file_get_contents('database_setup.sql');
                if ($sql) {
                    // Remove CREATE DATABASE commands since we already created it
                    $sql = preg_replace('/CREATE DATABASE.*?;/', '', $sql);
                    $sql = preg_replace('/USE .*?;/', '', $sql);
                    
                    // Execute SQL
                    $pdo->exec($sql);
                    echo '<div class="success">✅ All tables created successfully!</div>';
                    
                    // Show created tables
                    $stmt = $pdo->query("SHOW TABLES");
                    $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
                    
                    echo '<div class="info"><strong>📋 Created Tables:</strong><br>';
                    foreach ($tables as $table) {
                        echo "• " . $table . "<br>";
                    }
                    echo '</div>';
                } else {
                    echo '<div class="error">❌ Could not read database_setup.sql file</div>';
                }
                
            } catch(PDOException $e) {
                echo '<div class="error">❌ Error: ' . $e->getMessage() . '</div>';
            }
        }
        
        // Check current status
        try {
            $pdo = new PDO("mysql:host=localhost;dbname=soniers_fitness_gym", "root", "");
            $stmt = $pdo->query("SHOW TABLES");
            $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
            
            if (count($tables) > 0) {
                echo '<div class="success">✅ Database already exists with ' . count($tables) . ' tables!</div>';
                echo '<div class="info"><strong>Existing Tables:</strong><br>';
                foreach ($tables as $table) {
                    echo "• " . $table . "<br>";
                }
                echo '</div>';
                
                echo '<h2>Next Steps:</h2>';
                echo '<div class="info">';
                echo '1. Visit <a href="http://localhost/phpmyadmin" target="_blank">phpMyAdmin</a><br>';
                echo '2. Select "soniers_fitness_gym" database<br>';
                echo '3. Browse your tables and data<br>';
                echo '4. Test your CodeIgniter app: <a href="' . dirname($_SERVER['PHP_SELF']) . '" target="_blank">Open App</a>';
                echo '</div>';
            } else {
                echo '<div class="info">Database exists but is empty. Click button below to create tables.</div>';
                echo '<form method="post"><button type="submit" name="create_db" class="btn">Create Tables</button></form>';
            }
            
        } catch(PDOException $e) {
            if (strpos($e->getMessage(), 'Unknown database') !== false) {
                echo '<div class="info">Database does not exist yet. Click button below to create it.</div>';
                echo '<form method="post"><button type="submit" name="create_db" class="btn">Create Database & Tables</button></form>';
            } else {
                echo '<div class="error">❌ Connection Error: ' . $e->getMessage() . '</div>';
            }
        }
        ?>
        
        <h2>📖 Manual Steps (Alternative)</h2>
        <div class="info">
            <strong>If the button above doesn't work:</strong><br>
            1. Go to <a href="http://localhost/phpmyadmin" target="_blank">http://localhost/phpmyadmin</a><br>
            2. Click "New" → Create database: <code>soniers_fitness_gym</code><br>
            3. Go to SQL tab and paste the content from <code>database_setup.sql</code><br>
            4. Click "Go" to execute
        </div>
        
        <h2>🔧 Database Configuration</h2>
        <div class="info">
            Your <code>.env</code> file is configured with:<br>
            <pre>database.default.hostname = localhost
database.default.database = soniers_fitness_gym  
database.default.username = root
database.default.password = </pre>
        </div>
    </div>
</body>
</html>