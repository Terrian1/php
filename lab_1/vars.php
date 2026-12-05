<?php
$name = 'Terrian';
$age = 22;
?>

<!DOCTYPE html>
<html lang="ru">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Переменные и вывод</title>
</head>
<body>
	<h1>Переменные и вывод</h1>
	<?php
	echo "Меня зовут $name <br>";
	echo "Мне $age лет <br>";

	var_dump($name);
	echo "<br>";
	var_dump($age);

	unset($name);
	unset($age);
	?>

</body>
</html>
