<?php
require_once 'config.php';
$sql = "insert into buyers (name_buyer) values ('')";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>


    <h1>
        Cadastro de Compradores e Jogos
    </h1>

    <?php
    require_once 'config.php';
    $php = "insert into buyers (name_buyer) values ('')";
    $result = $conn->query($php);
    ?>
    <h2>
        Nome do Comprador: <input type="text" name="name_buyer" id="name_buyer">
    </h2>
    
    <?php
    require_once 'config.php';
    $sql 
    ?>
    <form method="post" action="">
        <label for="loyalclient">
            <input type="checkbox" name="loyalclient" id="loyalclient" value="yes" 
                onchange="document.getElementById('loyal_status').value = this.checked ? 'yes' : 'no';">
            Loyal Client
        </label>
        <input type="hidden" name="loyal_status" id="loyal_status" value="no">
        <br><br>
    </form>


    <h2>
        preferencia de jogos: <input type="text" name="game_preference" id="game_preference">

    </h2>
 seleção de jogos: 
    <select name="game_selection" id="game_selection">
        <option value="Puzzle Quest">Puzzle Quest</option>
        <option value="Space Odyssey">Space Odyssey</option>
        <option value="Super Racer">Super Racer</option>
        <option value="Mystery Manor">Mystery Manor</option>
    </select>
  


    <h2>
        tempo na loja em horas: <input type="text" value="timeclient" id="timclient">
        
    </h2>
    <h2>
        <input type="button"  value="Enviar" onclick="submitForm()">
    </h2>
</body>
</html>