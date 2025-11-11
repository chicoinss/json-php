<?php
$cadastro = [
    "nome" => "Leticia",
    "email" => "leticia@example.com"
];

file_put_content ("cadastro.json", json_encode ($cadastro, JSON_PRETTY_PRINT));
echo "Salvo com sucesso!";
?>