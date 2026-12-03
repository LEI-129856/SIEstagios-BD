<?php
require("../bd.php");

$bd = new BD();
$bd->ligarBD();

/* Ler dados */
$empresa_id = (int) $_POST['estabelecimento_empresa_id'];
$estab_id   = (int) $_POST['estabelecimento_id'];
$aluno_id   = (int) $_POST['aluno_id'];

$nota_empresa   = (float) $_POST['nota_empresa'];
$nota_escola    = (float) $_POST['nota_escola'];
$nota_procura   = (float) $_POST['nota_procura'];
$nota_relatorio = (float) $_POST['nota_relatorio'];

/* Calcular nota final (0-20) */
$nota_final = (
    $nota_empresa +
    $nota_escola +
    $nota_procura +
    $nota_relatorio
) / 4;

$nota_final = round($nota_final, 2);

/* Calcular classificação (0-5) */
$classificacao = round($nota_final / 4);

/* Garantir limites 0–5 */
if ($classificacao < 0) $classificacao = 0;
if ($classificacao > 5) $classificacao = 5;

/* Atualizar estágio */
$sql = "
UPDATE estagio
SET
    nota_empresa   = $nota_empresa,
    nota_escola    = $nota_escola,
    nota_procura   = $nota_procura,
    nota_relatorio = $nota_relatorio,
    nota_final     = $nota_final,
    classificacao  = $classificacao
WHERE
    estabelecimento_empresa_id = $empresa_id
AND estabelecimento_id        = $estab_id
AND aluno_id                  = $aluno_id
";

$bd->executarSQL($sql);
$bd->fecharBD();
?>

<!DOCTYPE html>
<html lang="pt">
<head>
<meta charset="UTF-8">
<title>Notas Registadas</title>
<link rel="stylesheet" href="../index.css">
</head>
<body>
<header> SIEstágios </header>
<h2 class = "Titulo">Notas registadas com sucesso</h2>

<p><strong>Nota Final:</strong> <?= number_format($nota_final, 2) ?></p>
<p><strong>Classificação:</strong> <?= $classificacao ?> / 5</p>
<button class="botao Botao-sair" onclick="window.location.href='../index.html'"> Sair </button>

</body>
</html>