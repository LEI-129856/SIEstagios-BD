<?php
require(__DIR__ . '/../../bd.php');

$bd = new BD;
$bd->ligarBD();

/* Observações: NULL se vazio */
if (empty($_POST['observacoes'])) {
    $observacoes = "NULL";
} else {
    $observacoes = "'" . $_POST['observacoes'] . "'";
}

/* Inserir utilizador */
$sql1 = "
INSERT INTO utilizador (utilizador_id, login, password, nome, tipo)
VALUES (
    {$_POST['utilizador_id']},
    '{$_POST['login']}',
    '{$_POST['password']}',
    '{$_POST['nome']}',
    'aluno'
)
";
$bd->executarSQL($sql1);

/* Inserir aluno */
$sql2 = "
INSERT INTO aluno (turma_id, utilizador_id, numero, observacoes)
VALUES (
    {$_POST['turma_id']},
    {$_POST['utilizador_id']},
    {$_POST['numero']},
    $observacoes
)
";
$bd->executarSQL($sql2);

$bd->fecharBD();
?>

<!DOCTYPE html>
<html lang="pt">
    <head>
        <meta charset="UTF-8">
        <title>Aluno Inserido</title>
        <link rel="stylesheet" href="../../index.css">    
    </head>
    <body>
    <header> SIEstágios </header>
    <h2 class="Titulo">Aluno adicionado com sucesso</h2>
    <button class="botao Botao-sair" onclick="window.location.href='admin_alunos.html'"> Sair </button>

    </body>
</html>