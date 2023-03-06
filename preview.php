<?php
include_once('conexao.php');

print_r($_SESSION['Rm']);

// se não logar
if (!isset($_SESSION['Rm'])) {
    vai('index.php');
}
if (isset($_SESSION['Rm'])) {
    $sql = "SELECT * FROM tb_usuario u ";
    $sql .= "WHERE u.Rm > 0 ORDER BY pontuacao desc";

    $professoresFetch = $GLOBALS['conn']->query($sql);
}
if (isset($_SESSION['Rm'])) {
    $sql = "SELECT u.*, c.nm_Cidade FROM tb_usuario u ";
    $sql .= "JOIN tb_cidade c ON c.cd_Cidade = u.id_Cidade ";
    $sql .= "WHERE u.Rm = '" . $_SESSION['Rm'] . "'";

    // $sql .= 'AND senha="'.$pass. '"';
    $res = $GLOBALS['conn']->query($sql);

    $user = mysqli_fetch_assoc($res);
}

$dias = array(
    "segunda" => false,
    "terca" => false,
    "quarta" => false,
    "quinta" => false,
    "sexta" => false,
    "sabado" => false,
);


if ($_POST) {
    $periodosM = $_POST['periodosM'] ?? [];
    $periodosV = $_POST['periodosV'] ?? [];
    $periodosN = $_POST['periodosN'] ?? [];

    $periodos = array('periodosM' => $periodosM, 'periodosV' => $periodosV, 'periodosN' => $periodosN);
    $periodos = json_encode($periodos);

    $rm = $_GET['rm'] ?? $_SESSION['Rm'];

    $sql = "select * from tb_usuario_horarios where fk_rm = {$rm}";
    $res = $GLOBALS['conn']->query($sql);
    $registro = mysqli_fetch_assoc($res);
    if (is_array($registro)) {
        $sql = "update tb_usuario_horarios set ds_horarios = '{$periodos}', flg_editavel = 0 WHERE fk_rm = " . $registro['fk_rm'];
    } else {
        $sql = "insert into tb_usuario_horarios values (null,{$_SESSION['Rm']},'{$periodos}',0)";
    }
    $GLOBALS['conn']->query($sql);
    if ($_SESSION['Rm'] == 0) {
        vai('admin.php');
    } else {
        vai('informacoes.php');
    }
}

$periodos = array('periodosM' => [
    "08:00 - 08:50" =>
    $dias,
    "08:50 - 09:40" =>
    $dias,
    "09:40 - 10:00" =>
    $dias,
    "10:00 - 11:00" =>
    $dias,
    "11:00 - 12:30" =>
    $dias
], 'periodosV' => [
    "14:00 - 14:50" =>
    $dias,
    "14:50 - 15:40 " =>
    $dias,
    "15:40 - 16:30" =>
    $dias
], 'periodosN' => [
    "19:00 - 19:45" =>
    $dias,
    "19:45 - 20:30" =>
    $dias,
    "20:45 - 21:30" =>
    $dias,
    "21:30 - 22:15" =>
    $dias
]);

if ($_SESSION['Rm'] == 0) {
    $rm = $_GET['rm'] ?? $_SESSION['Rm'];
} else if ($_SESSION != 0) {
    $rm = $_SESSION['Rm'];
}

while ($p = $professoresFetch->fetch_assoc()) {

    $sql = "select * from tb_usuario_horarios where fk_rm = {$p['Rm']}";

    $res = $GLOBALS['conn']->query($sql);
    $registro = mysqli_fetch_assoc($res);
    $contAula = 0;

    if (is_array($registro)) {
        $_periodos = json_decode($registro['ds_horarios'], 1);

        foreach ($_periodos['periodosM'] as $horario => $dias) {
            foreach ($dias as $k => $d) {
                $h = $periodos['periodosM'][$horario][$k];
                if ($contAula < $p['disp_aula'] && !$h) {
                    $periodos['periodosM'][$horario][$k] = $p['nm_Usuario'];
                    $contAula++;
                }
            }
        }

        foreach ($_periodos['periodosV'] as $horario => $dias) {
            foreach ($dias as $k => $d) {
                $h = $periodos['periodosV'][$horario][$k];
                if ($contAula < $p['disp_aula'] && !$h) {
                    $periodos['periodosV'][$horario][$k] = $p['nm_Usuario'];
                    $contAula++;
                }
            }
        }

        foreach ($_periodos['periodosN'] as $horario => $dias) {
            foreach ($dias as $k => $d) {
                $h = $periodos['periodosN'][$horario][$k];
                if ($contAula < $p['disp_aula'] && !$h) {
                    $periodos['periodosN'][$horario][$k] = $p['nm_Usuario'];
                    $contAula++;
                }
            }
        }
    }
}
extract($periodos);

?>


<!DOCTYPE html>
<html lang="pt-br">

<head>
    <!-- WebSite formats -->
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=Loja Virtual, initial-scale=1.0">

    <!-- title WebSite-->
    <title>GHE</title>

    <!-- Icon to WebSite; Favicons  -->
    <!-- https://www.favicon-generator.org/ -->
    <link rel="apple-touch-icon" sizes="57x57" href="./assets/images/favicons/apple-icon-57x57.png">
    <link rel="apple-touch-icon" sizes="60x60" href="./assets/images/favicons/apple-icon-60x60.png">
    <link rel="apple-touch-icon" sizes="72x72" href="./assets/images/favicons/apple-icon-72x72.png">
    <link rel="apple-touch-icon" sizes="76x76" href="./assets/images/favicons/apple-icon-76x76.png">
    <link rel="apple-touch-icon" sizes="114x114" href="./assets/images/favicons/apple-icon-114x114.png">
    <link rel="apple-touch-icon" sizes="120x120" href="./assets/images/favicons/apple-icon-120x120.png">
    <link rel="apple-touch-icon" sizes="144x144" href="./assets/images/favicons/apple-icon-144x144.png">
    <link rel="apple-touch-icon" sizes="152x152" href="./assets/images/favicons/apple-icon-152x152.png">
    <link rel="apple-touch-icon" sizes="180x180" href="./assets/images/favicons/apple-icon-180x180.png">
    <link rel="icon" type="image/png" sizes="192x192" href="./assets/images/favicons/android-icon-192x192.png">
    <link rel="icon" type="image/png" sizes="32x32" href="./assets/images/favicons/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="96x96" href="./assets/images/favicons/favicon-96x96.png">
    <link rel="icon" type="image/png" sizes="16x16" href="./assets/images/favicons/favicon-16x16.png">
    <link rel="manifest" href="./assets/images/favicons/manifest.json">
    <meta name="msapplication-TileColor" content="#FFFFFF">
    <meta name="msapplication-TileImage" content="/ms-icon-144x144.png">
    <meta name="theme-color" content="#FFFFFF">


    <!-- stylization paths; Css -->
    <link rel="stylesheet" href="assets/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" type="text/css" href="./assets/css/preview.css" />
    <link rel="stylesheet" href="//code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">
    <link rel="stylesheet" href="/resources/demos/style.css">

</head>

<body>
    <script src="https://code.jquery.com/jquery-3.6.0.js"></script>
    <script src="https://code.jquery.com/ui/1.13.2/jquery-ui.js"></script>
    <header>
        <a href="<?php if ($_SESSION['Rm'] == 0) {
                        echo "admin.php";
                    } else if (isset($_SESSION['Rm'])) {
                        echo "informacoes.php";
                    } else {
                        echo 'index.php';
                    } ?>"></a>
        <h1>GHE</h1>


        <?php
        if ($_SESSION['Rm'] == 0) {
            echo "<h2 class=\"tt\">ADMIN</h2>";
        } else 
         if (isset($_SESSION['Rm'])) {
        ?>
            <div class="usuario">
                <h2><?= $user['nm_Usuario']; ?></h2>
                <img class="imagemUsuario" src="<?= $user['path']; ?>">
            </div>
        <?php } ?>

        <!-- SAIR -->
        <form class="botaoSair" method="POST">
            <input type="submit" class="botaoSairr" name="sair" value="SAIR">
        </form>

    </header>

    <nav class="navbar">
        <!-- NAVBAR ITENS -->
        <div class="links">
            <!-- <a href="preview.php" class="link">PRÉVIA</a> -->
            <?php
            if (!isset($_SESSION['Rm']) || $_SESSION['Rm'] == 0) {
                echo "<a class=\"link2\" href=\"admin.php\">LISTAGEM</a>";
            }
            ?>
        </div>
    </nav>

    <!-- WebSite content -->
    <main class="container flex-column">
        <form method="POST">
            <h1 class="fs-2 my-auto">PERÍODO MATUTINO</h1>

            <div class="table-responsive" class="contTab">
                <table class="table">
                    <thead>
                        <tr>
                            <th scope="col"></th>
                            <th scope="col">Segunda</th>
                            <th scope="col">Terça</th>
                            <th scope="col">Quarta</th>
                            <th scope="col">Quinta</th>
                            <th scope="col">Sexta</th>
                            <th scope="col">Sábado</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        foreach ($periodosM as $p => $dias) {
                        ?>
                            <tr class="sortable">
                                <td class="unsortable">
                                    <?= $p; ?>
                                </td>
                                <?php foreach ($dias as $dia => $d) { ?>
                                    <td>
                                        <?php
                                        if ($d == "") {
                                            $d = "SEM PROFESSOR";
                                            echo '<p class="nmProfTab2">' . $d . '</p>';
                                        } else {
                                            echo '<p class="nmProfTab">' . $d . '</p>';
                                        }
                                        ?>
                                    </td>
                                <?php
                                }
                                ?>
                            </tr>
                        <?php
                        }
                        ?>
                    </tbody>
                </table>
            </div>

            <h1 class="fs-2 my-auto">PERÍODO VESPERTINO</h1>

            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th scope="col"></th>
                            <th scope="col">Segunda</th>
                            <th scope="col">Terça</th>
                            <th scope="col">Quarta</th>
                            <th scope="col">Quinta</th>
                            <th scope="col">Sexta</th>
                            <th scope="col">Sábado</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        foreach ($periodosV as $p => $dias) {
                        ?>
                            <tr class="sortable">
                                <td class="unsortable">
                                    <?= $p; ?>
                                </td>
                                <?php foreach ($dias as $dia => $d) { ?>
                                    <td>
                                        <?php
                                        if ($d == "") {
                                            $d = "SEM PROFESSOR";
                                            echo '<p class="nmProfTab2">' . $d . '</p>';
                                        } else {
                                            echo '<p class="nmProfTab">' . $d . '</p>';
                                        }
                                        ?>
                                    </td>
                                <?php
                                }
                                ?>
                            </tr>
                        <?php
                        }
                        ?>
                    </tbody>
                </table>
            </div>

            <h1 class="fs-2 my-auto">PERÍODO NOTURNO</h1>

            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th scope="col"></th>
                            <th scope="col">Segunda</th>
                            <th scope="col">Terça</th>
                            <th scope="col">Quarta</th>
                            <th scope="col">Quinta</th>
                            <th scope="col">Sexta</th>
                            <th scope="col">Sábado</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        foreach ($periodosN as $p => $dias) {
                        ?>
                            <tr class="sortable">
                                <td class="unsortable">
                                    <?= $p; ?>
                                </td>
                                <?php foreach ($dias as $dia => $d) { ?>
                                    <td>
                                        <?php
                                        if ($d == "") {
                                            $d = "SEM PROFESSOR";
                                            echo '<p class="nmProfTab2">' . $d . '</p>';
                                        } else {
                                            echo '<p class="nmProfTab">' . $d . '</p>';
                                        }
                                        ?>
                                    </td>
                                <?php
                                }
                                ?>
                            </tr>
                        <?php
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </form>
        <!-- d-grid gap-2 col-3 mx-auto-->
        <div class="btn-group">
            <?php
            if ($_SESSION['Rm'] == 0) {

                // $rm = $_GET['rm'] ?? $_SESSION['Rm'];
                $sql = "select * from tb_usuario_horarios";
                $res = $GLOBALS['conn']->query($sql);
                $registro = mysqli_fetch_assoc($res);

                if (!isset($registro['flg_view'])) {
                    $sql = "update tb_usuario_horarios set flg_view = 1";
                    $GLOBALS['conn']->query($sql);
                }


                if (!isset($registro['flg_view']) || $registro['flg_view'] == 1) {
            ?>
                    <form action="./funcoes/ver-previa.php">
                        <button type="submit" class="btn btn-primary">PERMITIR PROFESSORES VEREM A PREVIA</button>
                    </form>
                <?php
                }

                if (!isset($registro['flg_view']) || $registro['flg_view'] == 0) {
                ?>
                    <form action="./funcoes/ver-previa.php">
                        <button type="submit" class="btn btn-danger">NÃO PERMITIR PROFESSORES VEREM A PREVIA</button>
                    </form>
                <?php
                }
                ?>
        </div>
        <script>
            $(function() {
                $(".sortable").sortable({
                    connectWith: "tr",
                });

                $(".sortable").sortable({
                    connectWith: "tr",
                });
            });
        </script>
    <?php } ?>


    </main>
    <!-- end WebSite content -->

    <!-- Bootstrap Files Path in JavaScript -->
    <!-- <script src="./assets/js/jquery.js"></script> -->
    <script src="./assets/js/popper.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-OERcA2EqjJCMA+/3y+gxIOqMEjwtxJY7qPCqsdltbNJuaOe923+mo//f6V8Qbsw3" crossorigin="anonymous"></script>

    <!-- link javascript file -->
    <script src="./assets/js/motor.js"></script>
</body>

</html>