<?php
require_once 'connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $sql = "INSERT INTO exam_hotels (hotel_name, price, city_id) VALUES (?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$_POST['hotel_name'], $_POST['price'], $_POST['city_id']]);
        $stmt = null;
        $pdo = null;
        header('Location: index.php');
        exit;
    } catch (PDOException $e) {
        $error = "Error: " . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add New City</title>
    <link rel="stylesheet" href="style.css"> 
</head>
<body>
    <h1>Add New City</h1>
    <p><a href="index.php">Back</a></p>

    <?php if (!empty($error)) echo "<p>" . htmlspecialchars($error) . "</p>"; ?>

    <form method="POST">
        Hotel Name: <input type="text" name="hotel_name" required><br>
        Price    :<input type="number" step="0.1" name="price" required><br>
        City_id  : <input type="text" name="city_id"><br>
        <button type="submit">Save</button>
    </form>
</body>
</html>






