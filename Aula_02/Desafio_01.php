<?php

$usuarios = [



     [
        "usuario" =>"Gabriel_01",
        " perfil" => "Gabriel",

                                   ],
    [
        "usuario" => "Luciano_0p",
        " perfil" => "Luciano",
    ],
    [
        "usuario" =>"Patrícia_l_g",
        " perfil" => "Patrícia",
    ]
];
foreach ($usuarios as $u) {
    echo "Usuário: " . $u["usuario"] . "<br>";
    echo "Perfil: " . $u["perfil"] . "<br>";
    echo "<hr>";
}


?>