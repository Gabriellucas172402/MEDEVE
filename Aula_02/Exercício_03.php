
<?php
$produtos = [
   [
"nome" => "Pizza",
"preço" => 50.00
     ],
[
"preço" => 20.00,
" nome" => "Hambúrguer"
],

      [
" nome" => "Refrigerante",
"preço" => -80
     ] 


];

foreach ($produtos as $item) {
    echo "Produto: " . $item["nome"] . "<br>";
    echo "Preço: R$ " . $item["preco"] . "<br>";
    echo "<hr>";
}
?>






