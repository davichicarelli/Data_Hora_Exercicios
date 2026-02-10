<!DOCTYPE html>
<html>
<body>

<h1>Exercício 3</h1>

<form method="post">
    Data de admissão:
    <input type="date" name="admissao" required>

    Data de demissão:
    <input type="date" name="demissao" required>

    <button type="submit">Calcular</button>
</form>

<?php
if(isset($_POST["admissao"]) && isset($_POST["demissao"])){

    $admissao = $_POST["admissao"];
    $demissao = $_POST["demissao"];

    $dif = strtotime($demissao) - strtotime($admissao);

    $anos = floor($dif / (60*60*24*365));
    $meses = floor(($dif % (60*60*24*365)) / (60*60*24*30));
    $dias = floor(($dif % (60*60*24*30)) / (60*60*24));

    echo "<hr>";
    echo "Tempo trabalhado: $anos anos, $meses meses e $dias dias";
}
?>

</body>
</html>