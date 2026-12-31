<?php 
require "connect.php";

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST'){
	$name = trim($_POST['festival_name'] ?? '');
	$days = $_POST['days'] ?? '';
	$city_id = $_POST['city_id'] ?? '';

	if ($name == '' || mb_strlen($name) > 100){
		$error = "Enter a festival name of character less than 100.";
	} elseif (!is_numeric($days) || $days < 0){
		$error = "Enter a day of 0 or more.";
	} elseif (!is_numeric($city_id) || $city_id < 0 || $city_id > 5){
		$error = "Enter the city id greater than 0 and less than 6.";
	}

	if ($error == ''){
		$sql = "INSERT INTO exam_festivals (festival_name, days, city_id) VALUES (:name, :days, :city_id)";
		$stmt = $pdo ->prepare($sql);
		$stmt-> bindValue(":name", $name);
		$stmt-> bindValue(":days", $days);
		$stmt -> bindValue(":city_id", $city_id);
		$stmt -> execute();
		header("Location: index.php");
		exit();
	}
}

// $cityStmt = $pdo->prepare("SELECT * FROM exam_cities");
// $cityStmt->execute();
// $cities = $cityStmt->fetchAll(PDO::FETCH_ASSOC);

$sql = "SELECT exam_festivals.festival_name, exam_festivals.days, exam_cities.city_name
		FROM exam_festivals
		JOIN exam_cities ON exam_festivals.city_id = exam_cities.city_id";
$stmt = $pdo ->prepare($sql);
$stmt->execute();
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);


?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<title>Festivals</title>
	<link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>
	<h1>Add Festival</h1>
	<?php if($error !== ''):?>
		<p style="color: red;"><?= htmlspecialchars($error)?></p>
	<?php endif ?>

	<form method="POST">
		Name: <input type="text" name="festival_name" value="<?= htmlspecialchars($_POST['festival_name'] ?? '')?>" required>
		Days: <input type="number" name="days" value="<?= htmlspecialchars($_POST['days'] ?? '')?>" required>
		City:<input type="number" name="city_id" value="<?= htmlspecialchars($_POST['city_id'] ?? '')?>">
		<button type="submit">Add</button>
	</form>

	<h1>Festivals</h1>
	<table>
		<tr>
			<th>Name</th>
			<th>Days</th>
			<th>City name</th>
		</tr>
		<?php foreach($rows as $row):?>
			<tr>
				<td><?= htmlspecialchars($row['festival_name'])?></td>
				<td><?= htmlspecialchars($row['days'])?></td>
				<td><?= htmlspecialchars($row['city_name'])?></td>
			</tr>
		<?php endforeach ?>
	</table>
</body>
</html>