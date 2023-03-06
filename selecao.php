<?php
include_once('conexao.php');

print_r($_SESSION['Rm']);

// se não logar
if (!isset($_SESSION['Rm'])) {
    vai('index.php');
}

if ($_SESSION['Rm'] == 0) {
    $rm = $_GET['rm'] ?? $_SESSION['Rm'];
} else if ($_SESSION != 0) {
    $rm = $_SESSION['Rm'];
}

if (isset($_SESSION['Rm'])) {
    $sql = "SELECT u.*, c.nm_Cidade FROM tb_usuario u ";
    $sql .= "JOIN tb_cidade c ON c.cd_Cidade = u.id_Cidade ";
    $sql .= "WHERE u.Rm = '" . $rm . "'";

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
        $GLOBALS['conn']->query($sql);
        if ($_SESSION['Rm'] == 0) {
            ?>
                    <script>
                        Swal.fire({
                            title: "SELEÇÃO",
                            text: "Atualizado Sucesso!",
                            icon: "success",
                            confirmButtonColor: '#23782C'
                        }).then((value) => {
                            window.location = "./admin.php"
                        })
                    </script>
                <?php
                    //vai('admin.php');
                } else {
                ?>
                    <script>
                        Swal.fire({
                            title: "SELEÇÃO",
                            text: 'Atualizado Sucesso!',
                            icon: "success",
                            confirmButtonColor: '#23782C'
                        }).then((value) => {
                            window.location = "./informacoes.php"
                        })
                    </script>
            <?php
                    //vai('informacoes.php');
                }
    } else {
        $sql = "insert into tb_usuario_horarios (`id`, `fk_rm`, `ds_horarios`, `flg_editavel`, `flg_view`) values (null,$rm,'{$periodos}',1, null)";
        $GLOBALS['conn']->query($sql);
        if ($_SESSION['Rm'] == 0) {
            ?>
                    <script>
                        Swal.fire({
                            title: "SELEÇÃO",
                            text: "Selecionado Sucesso!",
                            icon: "success",
                            confirmButtonColor: '#23782C'
                        }).then((value) => {
                            window.location = "./admin.php"
                        })
                    </script>
                <?php
                    //vai('admin.php');
                } else {
                ?>
                    <script>
                        Swal.fire({
                            title: "SELEÇÃO",
                            text: 'Selecionado Sucesso!',
                            icon: "success",
                            confirmButtonColor: '#23782C'
                        }).then((value) => {
                            window.location = "./informacoes.php"
                        })
                    </script>
            <?php
                    //vai('informacoes.php');
                }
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

$sql = "select * from tb_usuario_horarios where fk_rm = {$rm}";
$res = $GLOBALS['conn']->query($sql);
$registro = mysqli_fetch_assoc($res);

if (is_array($registro)) {
    $_periodos = json_decode($registro['ds_horarios'], 1);

    foreach ($_periodos['periodosM'] as $horario => $dias) {
        foreach ($dias as $k => $d) {
            $periodos['periodosM'][$horario][$k] = $d;
        }
    }

    foreach ($_periodos['periodosV'] as $horario => $dias) {
        foreach ($dias as $k => $d) {
            $periodos['periodosV'][$horario][$k] = $d;
        }
    }

    foreach ($_periodos['periodosN'] as $horario => $dias) {
        foreach ($dias as $k => $d) {
            $periodos['periodosN'][$horario][$k] = $d;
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
    <link rel="stylesheet" type="text/css" href="./assets/css/selecao.css" />
</head>

<body>
    <header>
        <a href="<?php if ($_SESSION['Rm'] == 0) {
                        echo "admin.php";
                    } else if (isset($_SESSION['Rm'])) {
                        echo "informacoes.php";
                    } else {
                        echo 'index.php';
                    } ?>"></a>
        <h1><a href="informacoes.php">GHE</a></h1>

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
        <!-- PROCURAR -->
        <div class="links">
            <div class="p-3">HORÁRIO DISPONÍVEL: <?= $user['disp_aula'] ?></div>
        </div>

        <!-- <div class="links">
            <div class="p-3">DISPONIBILIDADE SELECIONADA: <script>
                    var checkboxes = document.getElementsByClassName('inpt');
                    // console.log(checkboxes);
                    var checkado = 0;

                    for (var i = 0, n = checkboxes.length; i < n; i++) {
                        if (checkboxes[i].checked) checkado++;
                    }
                    document.write(checkado);
                </script>
            </div>
        </div> -->
    </nav>


    <img src="">


    <!-- WebSite content -->
    <main class="container flex-column">
        <form method="POST" id="formr" onsubmit="seleTdGp()">
            <h1 class="fs-2 my-auto">PERÍODO MATUTINO</h1>

            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th scope="col"></th>
                            <th scope="col">
                                <label for="d1">Segunda</label>
                                <input id="d1" type="checkbox" class="checkbox_pai" value="chk_m_segunda">
                            </th>
                            <th scope="col">
                                <label for="d2">Terça</label>
                                <input id="d2" type="checkbox" class="checkbox_pai" value="chk_m_terca">
                            </th>
                            <th scope="col">
                                <label for="d3">Quarta</label>
                                <input id="d3" type="checkbox" class="checkbox_pai" value="chk_m_quarta">

                            </th>
                            <th scope="col">
                                <label for="d4">Quinta</label>
                                <input id="d4" type="checkbox" class="checkbox_pai" value="chk_m_quinta">
                            </th>
                            <th scope="col">
                                <label for="d5">Sexta</label>
                                <input id="d5" type="checkbox" class="checkbox_pai" value="chk_m_sexta">
                            </th>
                            <th scope="col">
                                <label for="d6">Sábado</label>
                                <input id="d6" type="checkbox" class="checkbox_pai" value="chk_m_sabado">
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        foreach ($periodosM as $p => $dias) {
                        ?>
                            <tr>
                                <td>
                                    <?= $p; ?>
                                </td>
                                <?php foreach ($dias as $dia => $d) { ?>
                                    <td>
                                        <input name="periodosM[<?= $p; ?>][<?= $dia; ?>]" type="checkbox" class="btn-check inpt chk_m_<?= $dia; ?>_filho" id="btn-check-<?= $p . $dia; ?>" <?= $d ? 'checked' : ''; ?> autocomplete="off">
                                        <label class="btn btn-outline-secondary inputHorario" for="btn-check-<?= $p . $dia; ?>">SELECIONAR</label>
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
                            <th scope="col">
                                <label for="d7">Segunda</label>
                                <input id="d7" type="checkbox" class="checkbox_pai" value="chk_v_segunda">
                            </th>
                            <th scope="col">
                                <label for="d8">Terça</label>
                                <input id="d8" type="checkbox" class="checkbox_pai" value="chk_v_terca">
                            </th>
                            <th scope="col">
                                <label for="d9">Quarta</label>
                                <input id="d9" type="checkbox" class="checkbox_pai" value="chk_v_quarta">
                            </th>
                            <th scope="col">
                                <label for="d10">Quinta</label>
                                <input id="d10" type="checkbox" class="checkbox_pai" value="chk_v_quinta">
                            </th>
                            <th scope="col">
                                <label for="d11">Sexta</label>
                                <input id="d11" type="checkbox" class="checkbox_pai" value="chk_v_sexta">
                            </th>
                            <th scope="col">
                                <label for="d12">Sábado</label>
                                <input id="d12" type="checkbox" class="checkbox_pai" value="chk_v_sabado">
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        foreach ($periodosV as $p => $dias) {
                        ?>
                            <tr>
                                <td>
                                    <?= $p; ?>
                                </td>
                                <?php foreach ($dias as $dia => $d) { ?>
                                    <td>
                                        <input name="periodosV[<?= $p; ?>][<?= $dia; ?>]" type="checkbox" class="btn-check inpt chk_v_<?= $dia; ?>_filho" id="btn-check-<?= $p . $dia; ?>" <?= $d ? 'checked' : ''; ?> autocomplete="off">
                                        <label class="btn btn-outline-secondary" for="btn-check-<?= $p . $dia; ?>"><?= $d ?>Selecionar</label>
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
                            <th scope="col">
                                <label for="d13">Segunda</label>
                                <input id="d13" type="checkbox" class="checkbox_pai" value="chk_n_segunda">
                            </th>
                            <th scope="col">
                                <label for="d14">Terça</label>
                                <input id="d14" type="checkbox" class="checkbox_pai" value="chk_n_terca">
                            </th>
                            <th scope="col">
                                <label for="d15">Quarta</label>
                                <input id="d15" type="checkbox" class="checkbox_pai" value="chk_n_quarta">
                            </th>
                            <th scope="col">
                                <label for="d16">Quinta</label>
                                <input id="d16" type="checkbox" class="checkbox_pai" value="chk_n_quinta">
                            </th>
                            <th scope="col">
                                <label for="d17">Sexta</label>
                                <input id="d17" type="checkbox" class="checkbox_pai" value="chk_n_sexta">
                            </th>
                            <th scope="col">
                                <label for="d18">Sábado</label>
                                <input id="d18" type="checkbox" class="checkbox_pai" value="chk_n_sabado">
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        foreach ($periodosN as $p => $dias) {
                        ?>
                            <tr>
                                <td>
                                    <?= $p; ?>
                                </td>
                                <?php foreach ($dias as $dia => $d) { ?>
                                    <td>
                                        <input name="periodosN[<?= $p; ?>][<?= $dia; ?>]" type="checkbox" class="btn-check inpt chk_n_<?= $dia; ?>_filho" id="btn-check-<?= $p . $dia; ?>" <?= $d ? 'checked' : ''; ?> autocomplete="off">
                                        <label class="btn btn-outline-secondary" for="btn-check-<?= $p . $dia; ?>">Selecionar</label>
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
            <?php
            if (isset($registro['flg_editavel']) == 0) { ?>
                <a href="informacoes.php"><button id="aaa" style="visibility: hidden;" class=" btn btn-success" type="button">A</button></a>
            <?php
            } else { ?>
                <button type="submit" id="aaa" style="visibility: hidden;" class=" btn btn-success" type="button">CONFIRMAR</button>
            <?php } ?>

        </form>
        <div class="btn-group">
            <div>
                <label for="aaa" class="btn btn-success" type="button"><?= isset($registro['flg_editavel']) == 0 ? "VOLTAR" : "CONFIRMAR" ?></label>
            </div>
            <?php
            if ($_SESSION['Rm'] == 0) {
                $sql = "select * from tb_usuario_horarios where fk_rm = {$rm}";
                $res = $GLOBALS['conn']->query($sql);
                $registro = mysqli_fetch_assoc($res);


                if (!isset($registro['flg_editavel'])) {
                    $sql = "update tb_usuario_horarios set flg_editavel = 0 WHERE fk_rm = " . $_GET['rm'];
                    $GLOBALS['conn']->query($sql);
                } else {

            ?>

                    <?php
                    if (!isset($registro['flg_editavel']) || $registro['flg_editavel'] == 0) {
                    ?>
                        <form action="./funcoes/permitir-professor.php">
                            <input type="hidden" name="rm" value="<?php echo $_GET['rm'] ?>">
                            <button type="submit" class="btn btn-primary" type="button">PERMITIR PROFESSOR EDITAR</button>
                        </form>
                    <?php
                    }

                    if (!isset($registro['flg_editavel']) || $registro['flg_editavel'] == 1) {
                    ?>
                        <form action="./funcoes/permitir-professor.php">
                            <input type="hidden" name="rm" value="<?php echo $_GET['rm'] ?>">
                            <button type="submit" class="btn btn-danger" type="button">NÃO PERMITIR PROFESSOR EDITAR</button>
                        </form>
            <?php
                    }
                }
            }
            ?>
        </div>
    </main>

    <script>
        var checkbox = document.querySelectorAll(".checkbox_pai");

        checkbox.forEach(ele => {
            ele.addEventListener('click', function handleClick(event) {

                console.log(event.target.value + "_filho");

                $("." + event.target.value + "_filho").attr("checked", event.target.checked);

            });
        })

        function seleTdGp() {
            const horarioMin = <?php echo $user['disp_aula']; ?>;

            checkboxes = document.getElementsByClassName('inpt');
            console.log(checkboxes);
            var checkado = 0;

            for (var i = 0, n = checkboxes.length; i < n; i++) {
                if (checkboxes[i].checked) checkado++;
            }

            if (horarioMin > checkado) {
                this.event.preventDefault();

                Swal.fire({
                    icon: 'warning',
                    title: 'ATENÇÃO!',
                    text: 'Selecione o mínimo de aulas...',
                    confirmButtonColor: '#23782C'
                })



            }

        }
    </script>
    <!-- Bootstrap Files Path in JavaScript -->
    <script src="./assets/js/jquery.js"></script>
    <script src="./assets/js/popper.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-OERcA2EqjJCMA+/3y+gxIOqMEjwtxJY7qPCqsdltbNJuaOe923+mo//f6V8Qbsw3" crossorigin="anonymous"></script>
    <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- link javascript file -->
    <script src="./assets/js/motor.js"></script>

</body>

</html>