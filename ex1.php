<?php
$texto='{"nome":"João","idade":30}';

$dados = json_decode($texto, true);

echo "Nome: " . $dados['nome'] . "<br>";
echo "Idade: " . $dados['idade'];
?>