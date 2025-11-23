<?php

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get product details from the request
    $productName = $_POST['product_name'] ?? '';
    $productPrice = $_POST['product_price'] ?? '';

    if ($productName && $productPrice) {
        // Database connection
        $host = 'localhost';
        $db = 'cafe_db';
        $user = 'root';
        $pass = '';

        $conn = new mysqli($host, $user, $pass, $db);

        // Check connection
        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }

        // Insert product into the cart table
        $stmt = $conn->prepare("INSERT INTO cart (product_name, product_price) VALUES (?, ?)");
        $stmt->bind_param("sd", $productName, $productPrice);

        if ($stmt->execute()) {
            echo "Product added to cart successfully.";
        } else {
            echo "Error: " . $stmt->error;
        }

        $stmt->close();
        $conn->close();
    } else {
        echo "Invalid product details.";
    }
} else {
    echo "Invalid request method.";
}

?>
