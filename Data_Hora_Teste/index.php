<?php
date_default_timezone_set('America/Sao_Paulo');
echo "Data atual: ".date("Y-m-d")."<br>";
echo "Hora atual: ".date("H-i-s")."<br>";
echo "Hora e Data atual: ".date("Y-m-d H-i-s")."<br>";
echo "<hr>";

// Formatação de data para visualizar corretamente
$data = "2026-02-10";
$data_formatada = date("d/m/Y", strtotime($data));
echo "Data formatada: ".$data_formatada;
echo "<hr>";

// Calculos Matemáticos
$nova_data = date("Y-m-d", strtotime($data."+ 1 day"));
echo "Data de hoje + 1 dia: ".$nova_data;
echo "<hr>";

// Subtração entre 2 datas
$data1 = "2026-02-10";
$data2 = "2000-02-10";
$diferenca = strtotime($data1) - strtotime($data2);
$dias = floor($diferenca/(60*60*24));
echo "Diferença: ".$dias." dias<br>";
?>