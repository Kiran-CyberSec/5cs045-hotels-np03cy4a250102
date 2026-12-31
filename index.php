
<?php
require 'connect.php';

if (isset($_POST['submit'])) {

    $hotel_name = $_POST['hotel_name'];
    $price = $_POST['price'];
    $city_id = $_POST['city_id'];

    $sql = "INSERT INTO exam_hotel (	hotel_name, price, city_id) VALUES (:hotel_name, :price, :city_id)";
    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ':hotel_name' => $hotel_name,
        ':price' => $price,
        ':city_id' => $city_id
    ]);

    header("Location: index.php");
    exit;
}

$sql = "SELECT * FROM exam_hotel";
$stmt = $pdo->query($sql);
$hotels = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>



<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>week 7 Exam</title>
	<h1 class="h1">Hotels</h1>
	<link rel="stylesheet" href="stylesheet.css">
</head>
<body>
	<h2>

	<form method="POST" class="form">

 		<label for="hotel_name" > Hotel Name:</label><br>
  		<input type="text" id="hotel_name" name="hotel_name" ><br><br>

  		<label for="price">price:</label><br>
  		<input type="number" id="price" name="price" ><br><br>

  		<label for="city_id" >CityId:</label> <br>
  		<input type="number" name="city_id" id="city_id"> <br><br>

  		<input type="submit" value="Submit">

	</form>
</h2>


<div class="hotel">

    <?php foreach ($hotels as $hotel): ?>

        <div class="card">
            <p>hotel ID: <?php echo htmlspecialchars($hotel['hotel_id']); ?></p>
            <p>hotel name: <?php echo htmlspecialchars($hotel['hotel_name']); ?></p>
            <p>price: <?php echo htmlspecialchars($hotel['price']); ?></p>
            <p>city_id: <?php echo htmlspecialchars($hotel['city_id']); ?></p>
        </div>

    <?php endforeach; ?>

</div>




	
</body>
</html>