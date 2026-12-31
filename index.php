<?php
require_once 'connect.php';

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Hotel</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Hotel</h1>
    <p><a href="add.php">Add New City</a></p>

<?php

try {
  $sql = "SELECT hotel_name, price, city_id FROM exam_hotels";
  // Execute the SQL query
  $result = $pdo->query($sql);
  // Process the result set
  if ($result->rowCount() > 0) {
    echo "<table><tr><th>hotel_name</th><th>price</th><th>city_id</th>";
    // Output data of each row
    while($row = $result->fetch()) {
      echo "<tr>";
      echo "<td>" . $row['hotel_name'] . "</td>";
      echo "<td>" . $row['price'] . "</td>";
      echo "<td>" . $row['city_id'] . "</td>";
      echo "</tr>";
    }
    echo "</table>";
    unset($result);
  } else {
    echo "No records found.";
  }
} catch(PDOException $e) {
  echo "Error: " . $e->getMessage();
}

$pdo = null;
?>
</body>
</html>






