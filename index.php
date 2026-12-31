<?php
require 'connect.php';

$cityStmt = $pdo->prepare("SELECT city_id, city_name FROM exam_cities");
$cityStmt->execute();
$city = $cityStmt->fetchAll(PDO::FETCH_ASSOC);


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $bus_name = $_POST['bus_name'];
    $seats = $_POST['seats'];
    $city_id = $_POST['city_id'];

    $sql = "INSERT INTO exam_buses (bus_name, seats, city_id)
		VALUES (:bus_name, :seats, :city_id)";

    $stmt = $pdo->prepare($sql);

    $stmt->bindValue(':bus_name', $bus_name);
    $stmt->bindValue(':seats', $seats);
    $stmt->bindValue(':city_id', $city_id, PDO::PARAM_INT);

    $stmt->execute();

    header('location: index.php');
    exit();
}


?>

<!DOCTYPE html>
<html>
<head>
	<link rel="stylesheet" href="style.css">
	<title>Buses from Nepal</title>
</head>
<body>

<h1>Buses</h1>

<form method="POST">
  <label for="bus_name">Bus name:</label><br>
  <input type="text" id="bus_name" name="bus_name"><br>

  <label for="seats">Seats:</label><br>
  <input type="number" id="seats" name="seats"><br>

  <label for="city_id">City ID:</label><br>
  <input type="number" id="city_id" name="city_id"><br>

  <input type="submit" value="Submit">

</form>


</body>
</html>


<?php

require 'connect.php';

$sql = "SELECT exam_buses.bus_name, exam_buses.seats, exam_cities.city_name 
		FROM exam_buses
		INNER JOIN exam_cities 
		WHERE exam_buses.city_id = exam_cities.city_id";

$stmt = $pdo->prepare("$sql");
$stmt->execute();
$bus_name = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Displaying Buses </h1>
    <table>
   		<tr>
   			<th>Bus Name</th>
   			<th>Seats</th>
   			<th>City Name</th><br>
   		<tr>

    		<?php if (count($bus_name)>0): ?>
    			<?php foreach($bus_name as $row): ?>
    				<tr>
    					<td><?php echo htmlspecialchars($row['bus_name']); ?></td>
    					<td><?php echo htmlspecialchars($row['seats']); ?></td>
    					<td><?php echo htmlspecialchars($row['city_name']); ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="4">No records found.</td>
                </tr>
            <?php endif; ?>
    </table>
</body>
</html>