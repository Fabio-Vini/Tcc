<!DOCTYPE html>
<html lang="en">
<head>
	<script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

</html>

<?php
include_once('../conexao.php');
$sql = "select * from tb_usuario_horarios";
$res = $GLOBALS['conn']->query($sql);
$registro = mysqli_fetch_assoc($res);

if ($registro['flg_view'] == 1) {
    $sql = "update tb_usuario_horarios set flg_view = 0";
    $GLOBALS['conn']->query($sql);
    ?>
        <script>
            
            Swal.fire({
                title: "CONFIRMADO",
                text: "Você permitiu o professor visualizar todo o horário!",
                icon: "success",
                confirmButtonColor: '#23782C'
                }).then((value) => {
                window.location = "../preview.php"
                });
        </script>
    <?php
    // echo " <script>alert('Você Permitiu o Professor Visualizar todo o Horario');</script>";
    // vai('../preview.php');
    
} else if ($registro['flg_view'] == 0) {
    $sql = "update tb_usuario_horarios set flg_view = 1";
    $GLOBALS['conn']->query($sql);
    ?>
        <script>
            
            Swal.fire({
                title: "CONFIRMADO",
                text: "Você revogou a permissão do professor visualizar todo o horário!",
                icon: "success",
                confirmButtonColor: '#23782C'
                }).then((value) => {
                window.location = "../preview.php"
                });
        </script>
    <?php

    // echo " <script>alert('Você Revogou a permição do Professor Visualizar todo o Horario');</script>";
    // vai('../preview.php');
}


