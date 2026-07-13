<?php
// 1. Enable exceptions for MySQLi (required for PHP < 8.1)
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);



try {
    // 2. Attempt the connection
    $conn = new mysqli('localhost', 'root', '', 'crud_d');
    
    // If connection succeeds, you can proceed here
    echo "Connected successfully!";
} 
catch (mysqli_sql_exception $e) {
    // 3. Catch connection errors specifically
    echo "Connection failed: " . $e->getMessage();
}




?>