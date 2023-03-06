<!DOCTYPE html>
<html lang="en">
<head>
	<script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

</html>
<?php
include_once('../conexao.php');

$sql = "select * from tb_usuario_horarios WHERE fk_rm = " . $_GET['rm'];
$res = $GLOBALS['conn']->query($sql);
$registro = mysqli_fetch_assoc($res);

if ($registro['flg_editavel'] == 1) {
    $sql = "update tb_usuario_horarios set flg_editavel = 0 WHERE fk_rm = " . $_GET['rm'];
    $GLOBALS['conn']->query($sql);
    ?>
    <script>
        
        Swal.fire({
            title: "CONFIRMADO",
            text: "Você revogou a permitição do Professor editar!",
            icon: "success",
            confirmButtonColor: '#23782C'
            }).then((value) => {
            window.location = "<?= '../selecao.php' . "?rm={$_GET['rm']}"?>"
            });
    </script>
<?php

} else if ($registro['flg_editavel'] == 0) {
    $sql = "update tb_usuario_horarios set flg_editavel = 1 WHERE fk_rm = " . $_GET['rm'];
    $GLOBALS['conn']->query($sql);
    ?>
        <script>
            
            Swal.fire({
                title: "CONFIRMADO",
                text: "Você permitiu o Professor editar!",
                icon: "success",
                confirmButtonColor: '#23782C'
                }).then((value) => {
                window.location = "<?= '../selecao.php' . "?rm={$_GET['rm']}"?>"
                });
        </script>
    <?php
}

print_r($registro['flg_editavel']);

//vai('../selecao.php' . "?rm={$_GET['rm']}");

