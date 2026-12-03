<?php
require(__DIR__ . '/../../bd.php');

$bd = new BD;
$bd->ligarBD();

/*
 Só permite editar estágios que ainda não terminaram
*/
$sql = "
UPDATE estagio
SET data_fim = '{$_POST['nova_data_fim']}'
WHERE aluno_id = {$_POST['aluno_id']}
  AND estabelecimento_id = {$_POST['estab_id']}
  AND estabelecimento_empresa_id = {$_POST['estab_empresa_id']}
  AND data_fim >= CURDATE()
";

$bd->executarSQL($sql);
$bd->fecharBD();
?>

<!DOCTYPE html>
<html lang="pt">
<head>
<meta charset="UTF-8">
<title>Estágio Editado</title>
<link rel="stylesheet" href="../../index.css">

</head>
<body>
<header> SIEstágios </header>
<h2 class = "Titulo">Estágio editado com sucesso</h2>
<button class="botao Botao-sair" onclick="window.location.href='admin_estagios.html'"> Sair </button>

</body>
</html>