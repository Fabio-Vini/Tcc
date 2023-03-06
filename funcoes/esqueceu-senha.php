<!DOCTYPE html>
<html lang="en">

<head>
    <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

</html>
<?php
include_once('../conexao.php');

?>
<script>
    Swal.fire({
        //title: "CONFIRMADO",
        title: "Essa função estará disponivel em Breve!",
        //icon: "success",
        confirmButtonColor: '#23782C'
    }).then((value) => {
        window.location = "../index.php"
    });
</script>
<?php
//vai('../index.php');
