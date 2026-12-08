<?php
 $day = 5;

?>
<!DOCTYPE html>
<html lang="ru">
<head>
	<meta charset="UTF-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Конструкция match</title>
</head>
<body>
	<h1>Конструкция match</h1>
	<?php
    $result = match ($day) {
        1 => "Это рабочий день",
        2 => "Это рабочий день",
        3 => "Это рабочий день",
        4 => "Это рабочий день",
        5 => "Это рабочий день",
        6 => "Это выходной день",
        7 => "Это выходной день",
        default => "Неизвестный день",
    };
    echo $result;
	?> 
</body>
</html>