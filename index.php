<?php
require __DIR__ . '/connect.php';

?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>exam_Festival</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h1 id="Festivals"></h1>

<form id="form" method="post" action="add.php">
    <input type="text" name="name" placeholder="exam_Festival" required>
    <input type="submit" value="Add Festival">
</form>
<br>

<table id="table">
    <tr>
        <th>festival_name</th>
        <th>days</th>
        <th>city_name</th>
        <th></th>
    </tr>
        <tr>
            <td><?= htmlspecialchars($exam_Festival['festival_name']) ?></td>
            <td><?= htmlspecialchars($exam_Festival['days']) ?></td>
            <td><?= htmlspecialchars($exam_Festival['city_name']) ?></td>
            <td>
            </td>
        </tr>
</table>

</body>
</html>
