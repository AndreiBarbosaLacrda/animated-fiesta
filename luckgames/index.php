<?php
require_once 'config.php';

// Fetch all buyers
$sql = "SELECT * FROM buyers";
$result = $conn->query($sql);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LuckGames</title>
    <link rel="stylesheet" href="./style.css">
</head>
<body>
    <h1>Buyers List</h1>

<table>
    <thead>
        <tr>
            <th>Name Buyer</th>
        </tr>
    </thead>
    <tbody>
    <?php
    // Print rows
    while ($row = $result->fetch(PDO::FETCH_ASSOC)) {
        echo "<tr>";
            echo "<td>" . htmlspecialchars($row['name_buyer']) . "</td>";
        echo "</tr>";
    }
    ?>
    </tbody>
</table>


<h1>Games List</h1>
<table>
    <thead>
        <tr>
            <th>Games Name</th>
        </tr>
    </thead>
    <tbody>
    <?php
    // Fetch all games
$sql = "SELECT * FROM games  ";
$result = $conn->query($sql);
    // Print rows
    while ($row = $result->fetch(PDO::FETCH_ASSOC)) {
        echo "<tr>";
            echo "<td>" . htmlspecialchars($row['game_name']) . "</td>";
        echo "</tr>";
    }
    ?>
    </tbody>
</table>

<ul>
<ul>
    link para cadastro de compradores e jogos: <a href="cadastro.php">Cadastro</a>
</ul>
</ul>
</body>
