<?php
require("../bd.php");

$bd = new BD();
$bd->ligarBD();

$resultado = null;

/* Só pesquisa depois de submeter o formulário */
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $sql = "
    SELECT
        empresa_id,
        firma,
        tipo_organizacao,
        localidade,
        telefone,
        website
    FROM empresa
    WHERE empresa_id IN (
        SELECT empresa_id
        FROM disponibilidade
    )
    ";

    /* Filtro por ramo de atividade */
    if (!empty($_POST['ramo_atividade_id'])) {
        $ramo = (int) $_POST['ramo_atividade_id'];
        $sql .= "
        AND empresa_id IN (
            SELECT empresa_id
            FROM trabalha
            WHERE ramo_atividade_id = $ramo
        )
        ";
    }

    /* Filtro por localidade */
    if (!empty($_POST['localidade'])) {
        $localidade = mysqli_real_escape_string($bd->conn, $_POST['localidade']);
        $sql .= " AND localidade = '$localidade' ";
    }

    $resultado = mysqli_query($bd->conn, $sql);
}
?>

<!DOCTYPE html>
<html lang="pt">
    <head>
        <meta charset="UTF-8">
        <title>Empresas com Disponibilidade</title>
        <link rel="stylesheet" href="../index.css">
    </head>
    <body>
        <header> SIEstágios </header>
        <h2 class="Titulo">Pesquisar Empresas com Disponibilidade para Estágios</h2>

        <form class = "form" method="post">

            Ramo de Atividade ID:
            <input type="number" name="ramo_atividade_id">

            <br><br>

            Localidade:
            <input type="text" name="localidade">

            <br><br>

            <input class="botao Botao-Pesquisar" type="submit" value="Pesquisar">

        </form>

        <hr>

        <!-- RESULTADOS -->
        <?php if ($resultado !== null) { ?>

            <?php if (mysqli_num_rows($resultado) == 0) { ?>

                <p>Não foram encontradas empresas com os filtros selecionados.</p>

            <?php } else { ?>
                <div class="tabela-container">
                    <table border="1" cellpadding="5">
                        <tr>
                            <th>Nome da Empresa</th>
                            <th>Tipo de Organização</th>
                            <th>Localidade</th>
                            <th>Telefone</th>
                            <th>Website</th>
                            <th>Estágios</th>
                        </tr>

                    <?php while ($empresa = mysqli_fetch_assoc($resultado)) { ?>

                        <tr>
                            <td><?= $empresa['firma'] ?></td>
                            <td><?= $empresa['tipo_organizacao'] ?></td>
                            <td><?= $empresa['localidade'] ?></td>
                            <td><?= $empresa['telefone'] ?></td>
                            <td>
                                <a href="<?= $empresa['website'] ?>" target="_blank">
                                    <?= $empresa['website'] ?>
                                </a>
                            </td>
                            <td>
                                <a href="estagios_empresa.php?empresa_id=<?= $empresa['empresa_id'] ?>">
                                    Consultar Estágios
                                </a>
                            </td>
                        </tr>

                    <?php } ?>

                    </table>
                     <button class="botao Botao-sair" onclick="window.location.href='aluno_menu.html'">Sair</button>
                </div>
            <?php } ?>

        <?php } ?>

    </body>
</html>

<?php
$bd->fecharBD();
?>