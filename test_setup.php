<?php
// Simple test script to verify the application components

echo "Food Donation Platform - Setup Verification\n";
echo "==========================================\n\n";

// Check if required directories exist
$required_dirs = ['css', 'js', 'images', 'includes', 'admin', 'donor', 'receiver'];
echo "Checking required directories...\n";
foreach ($required_dirs as $dir) {
    if (is_dir($dir)) {
        echo "✓ $dir directory exists\n";
    } else {
        echo "✗ $dir directory missing\n";
    }
}

echo "\n";

// Check if required files exist
$required_files = [
    'index.php',
    'login.php',
    'register.php',
    'includes/db.php',
    'includes/auth.php',
    'css/style.css',
    'js/main.js',
    'admin/index.php',
    'admin/login.php',
    'donor/index.php',
    'receiver/index.php',
    'database_schema.sql'
];

echo "Checking required files...\n";
foreach ($required_files as $file) {
    if (file_exists($file)) {
        echo "✓ $file exists\n";
    } else {
        echo "✗ $file missing\n";
    }
}

echo "\n";

// Test database connection
echo "Testing database connection...\n";
if (file_exists('includes/db.php')) {
    require_once 'includes/db.php';
    
    try {
        $conn = getConnection();
        if ($conn) {
            echo "✓ Database connection successful\n";
            $conn->close();
        } else {
            echo "✗ Database connection failed\n";
        }
    } catch (Exception $e) {
        echo "✗ Database connection failed: " . $e->getMessage() . "\n";
    }
} else {
    echo "✗ Cannot test database connection - db.php not found\n";
}

echo "\n";

// Check database schema
echo "Checking database schema...\n";
if (file_exists('database_schema.sql')) {
    echo "✓ Database schema file exists\n";
    
    $schema_content = file_get_contents('database_schema.sql');
    if (strpos($schema_content, 'food_donation') !== false) {
        echo "✓ Database schema contains food_donation database\n";
    } else {
        echo "✗ Database schema may not be correct\n";
    }
    
    if (strpos($schema_content, 'users') !== false && 
        strpos($schema_content, 'donations') !== false) {
        echo "✓ Database schema contains required tables\n";
    } else {
        echo "✗ Database schema missing required tables\n";
    }
} else {
    echo "✗ Database schema file not found\n";
}

echo "\n";

// Summary
echo "Setup verification complete!\n";
echo "To run the application:\n";
echo "1. Make sure XAMPP (Apache & MySQL) is running\n";
echo "2. Place this folder in your htdocs directory\n";
echo "3. Create/import the database using database_schema.sql\n";
echo "4. Access the application via http://localhost/[folder-name]\n";
echo "\nDefault admin login: admin / [default password in schema]\n";
?>