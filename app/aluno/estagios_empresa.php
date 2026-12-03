<?php
require("../bd.php");

$bd = new BD();
$bd->ligarBD();

$empresa_id = (int) $_GET['empresa_id'];

/* Query principal */
$sql = "
SELECT DISTINCT
    est.nome_comercial AS estabelecimento_nome,
    est.morada AS est_morada,
    est.localidade AS est_localidade,

    r.nome AS resp_nome,
    r.cargo,
    r.telemovel,
    r.email,

    e.firma,
    e.morada_sede,
    e.localidade AS empresa_localidade,
    e.telefone,

    ra.descricao AS ramo_atividade,

    t.meio_transporte,
    t.linha,
    t.observacoes AS obs_transporte

FROM estabelecimento est

JOIN empresa e 
    ON e.empresa_id = est.empresa_id

JOIN responsavel r
    ON r.responsavel_id = est.responsavel_id

LEFT JOIN trabalha tr
    ON tr.empresa_id = e.empresa_id

LEFT JOIN ramo_atividade ra
    ON ra.ramo_atividade_id = tr.ramo_atividade_id

LEFT JOIN servido s
    ON s.estabelecimento_empresa_id = est.empresa_id
   AND s.estabelecimento_id = est.estabelecimento_id

LEFT JOIN transporte t
    ON t.transporte_id = s.transporte_id

WHERE e.empresa_id = $empresa_id
";

$resultado = mysqli_query($bd->conn, $sql);
?>

<!DOCTYPE html>
<html lang="pt">
    <head>
        <meta charset="UTF-8">
        <title>Estágios da Empresa</title>
        <link rel="stylesheet" href="../index.css">
    </head>
    <body>
        <header> SIEstágios </header>
        <h2 class = "Titulo">Estágios Disponíveis</h2>

        <?php if (mysqli_num_rows($resultado) == 0) { ?>

            <p>Não existem estágios associados a esta empresa.</p>

        <?php } else { ?>
        <div class="tabela-container">
            <table border="1" cellpadding="5">
                <tr>
                    <th>Estabelecimento</th>
                    <th>Responsável</th>
                    <th>Empresa</th>
                    <th>Transportes</th>
                </tr>

            <?php while ($row = mysqli_fetch_assoc($resultado)) { ?>

            <tr>
                <td>
                    <strong><?= $row['estabelecimento_nome'] ?></strong><br>
                    <?= $row['est_morada'] ?><br>
                    <?= $row['est_localidade'] ?>
                </td>

                <td>
                    <?= $row['resp_nome'] ?><br>
                    Cargo: <?= $row['cargo'] ?><br>
                    Telemóvel: <?= $row['telemovel'] ?><br>
                    Email: <?= $row['email'] ?>
                </td>

                <td>
                    <?= $row['firma'] ?><br>
                    Ramo: <?= $row['ramo_atividade'] ?><br>
                    <?= $row['morada_sede'] ?><br>
                    <?= $row['empresa_localidade'] ?><br>
                    Tel: <?= $row['telefone'] ?>
                </td>

                <td>
                    <?= $row['meio_transporte'] ?> <?= $row['linha'] ?><br>
                    <?= $row['obs_transporte'] ?>
                </td>
            </tr>

            <?php } ?>

            </table>
            <button class="botao Botao-sair" onclick="window.location.href='aluno_menu.html'">Sair</button>

        </div>
        <?php } ?>

    </body>
</html>

<?php
$bd->fecharBD();
?>