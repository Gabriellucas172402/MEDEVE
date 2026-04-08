<?php

$usuarios=[
"usuario" => null,
"senha" => null,
 "perfil" => null
];

$resposta = readline("Informe o nome do usuário: ");
$usuarios["usuario"] = $resposta;
echo "O nome foi: " . $usuarios["usuario"];


?>







