<?php
$contas = [
    [
        "descricao" => "Salário Mensal",
        "valor" => 3000,
        "tipo" => "Receber"
    ],
    [
        "descricao" => "Conta de Luz",
        "valor" => 150,
        "tipo" => "Pagar"
    ],
    [
        "descricao" => "Venda de Teclado",
        "valor" => 200,
        "tipo" => "Receber"
    ]
];

echo "<h2>Contas a Receber:</h2>";

foreach ($contas as $conta) {
  
    if ($conta["tipo"] == "Receber") {
        echo "Descrição: " . $conta["descricao"] . "<br>";
        echo "Valor: R$ " . $conta["valor"] . "<br>";
        echo "Tipo: " . $conta["tipo"] . "<br>";
        echo "<hr>";
    }
}
?>