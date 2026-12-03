<?php
require(__DIR__ . '/../../bd.php');

$bd = new BD;
$bd->ligarBD();

/*
 Chamada à stored procedure P1
 Ordem dos parâmetros:
 (aluno_id, estabelecimento_id, empresa_id, formador_id, data_inicio, data_fim)
*/
$sql = "
CALL P1(
    {$_POST['aluno_id']},
    {$_POST['estab_id']},
    {$_POST['estab_empresa_id']},
    {$_POST['formador_id']},
    '{$_POST['data_inicio']}',
    '{$_POST['data_fim']}'
)
";

$bd->executarSQL($sql);
$bd->fecharBD();
?>

<!DOCTYPE html>
<html lang="pt">
<head>
<meta charset="UTF-8">
<title>Estágio Registado</title>
<link rel="stylesheet" href="../../index.css">

</head>
<body>
<header> SIEstágios </header>
<h2 class = "Titulo">Estágio registado com sucesso</h2>
<button class="botao Botao-sair" onclick="window.location.href='admin_estagios.html'"> Sair </button>

</body>
</html>