<!DOCTYPE html>
<html>
<body>

<h1>Exercício 2</h1>

<form method="post">
    Data de nascimento:
    <input type="date" name="nascimento" required>
    <button type="submit">Calcular</button>
</form>

<?php
if(isset($_POST["nascimento"])){

    $nascimento = $_POST["nascimento"];
    $hoje = date("Y-m-d");

    $dif = strtotime($hoje) - strtotime($nascimento);

    $anos = floor($dif / (60*60*24*365));
    $meses = floor(($dif % (60*60*24*365)) / (60*60*24*30));
    $dias = floor(($dif % (60*60*24*30)) / (60*60*24));

    echo "<hr>";
    echo "Idade: $anos anos, $meses meses e $dias dias";
}
?>

</body>
</html>