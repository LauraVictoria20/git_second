<?php
// Atividade 1
echo "Exercício 1 <br>";

$diaDaSemana = date("d/m/y");    

if($diaDaSemana == date("Monday") || $diaDaSemana == date("Saturday")){
    echo "Hoje é final de semana";
}
else{
    echo "Hoje é dia útil <br>";
}


echo "<br>";


// Atividade 2
echo "Exercício 2 <br>";

$dataBrasil = date("d/m/y");
$dataEUA = date("m/d/y");
$dataEU = date("y/m/d");

echo "Brasil: " . $dataBrasil . "<br>";
echo "EUA: " . $dataEUA . "<br>";
echo "Europa: " . $dataEU . "<br>";


echo "<br>";


// Atividade 3
echo "Exercício 3 <br>";

$hoje = strtotime("today");

while(true){

    if(date("j", $hoje) == 13 && date("w", $hoje) == 5){
        echo "A próxima sexta-feira 13 será em: " . date("d/m/Y", $hoje) . "<br>";
        break;
    }

    $hoje = strtotime("+1 day", $hoje);

}


echo "<br>";


// Atividade 4
echo "Exercício 4 <br>";

$data = new DateTime;
print_r($data);
echo "<br>";

$anoAtuall = $data->format("Y");

$data->setDate($anoAtuall, 12, 31);
$data->setTime(23, 45, 00);

$data->modify("-15 days");

echo "Data: " . $data->format("d/m/Y") . "<br>";

print_r($data);


echo "<br>";
echo "<br>";


// Atividade 5
echo "Exercício 5 <br>";

$dia = 13;
$mes = 4;

$hojee = new DateTime();
$aniversario = new DateTime();
$aniversario->setDate($hojee->format("Y"), $mes, $dia);

if($aniversario < $hojee){
    $aniversario->modify("+1 year");
}

echo "Seu próximo aniversário será em: " . $aniversario->format("d/m/Y");


echo "<br>";
echo "<br>";


// Atividade 6
echo "Exercício 6 <br>";

$dataManut = new DateTime();

$dataManut->setDate(2025,9,10);

$dataManut->setTime(07,30,00);

echo "Manutenção 1: " . $dataManut->format("d/m/Y H:i (l)") . "<br>";

$intervalo = 45;

$quantidade = 6;

for($i = 2; $i <= $quantidade; $i++){

    $dataManut->modify("+45 days");

    $diaSemana = (int)$dataManut->format('w');
    if($diaSemana === 6){
        $dataManut->modify('+2 days');
    }
    else if($diaSemana === 0){
        $dataManut->modify('+1 day');
    }
    
    echo "Manutenção $i: " . $dataManut->format('d/m/Y H:i (l)') . "<br>";

}

?>