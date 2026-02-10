<!DOCTYPE html>
<html>
<body>

<h1>Exercício 1</h1>

<form method="post">
    Data e hora:
    <input type="datetime-local" name="datahora" required>

    País:
    <select name="pais">
        <option value="America/Sao_Paulo">Brasil</option>
        <option value="America/New_York">EUA</option>
        <option value="Europe/London">Inglaterra</option>
    </select>

    <button type="submit">Converter</button>
</form>

<?php
if(isset($_POST["datahora"])){

    // Fuso original (Brasil)
    date_default_timezone_set("America/Sao_Paulo");

    $data = $_POST["datahora"];
    $timestamp = strtotime($data);

    // Mostra no horário do Brasil
    echo "<hr>";
    echo "Horário no Brasil: ".date("d/m/Y H:i:s", $timestamp)."<br>";

    // Muda para o país escolhido
    $pais = $_POST["pais"];
    date_default_timezone_set($pais);

    echo "Horário no país escolhido: ".date("d/m/Y H:i:s", $timestamp);
}
?>

</body>
</html>