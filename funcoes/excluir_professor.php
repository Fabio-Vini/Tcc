<!DOCTYPE html>
<html lang="en">
<head>
	<script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

</html>
<?php
include('../conexao.php');
$id = filter_input(INPUT_GET, 'id', FILTER_SANITIZE_NUMBER_INT);

//consulta no banco
$sql = "SELECT u.*, c.nm_Cidade FROM tb_usuario u ";
$sql .= "JOIN tb_cidade c ON c.cd_Cidade = u.id_Cidade ";
$sql .= "WHERE u.id = '" .$id."'";

$res = $GLOBALS['conn']->query($sql);

$user = mysqli_fetch_assoc($res);

// Programa PHP para excluir um arquivo chamado gfg.txt
// usando a função unlink()
$file_pointer = "../".$user['path']; 
   
// Use a função unlink() para excluir um arquivo
if (!unlink($file_pointer)) { 
		echo "<script>alert('$file_pointer não pode ser excluído devido a um erro');</script>";
} 
else { 
    // echo ("$file_pointer foi deletado"); 
	?>
        <script>
            
            Swal.fire({
                title: "CONFIRMADO",
                text: "Excluido com Sucesso!",
                icon: "success",
                confirmButtonColor: '#23782C'
                }).then((value) => {
                window.location = "../admin.php"
                });
        </script>
    <?php
//header("Location: ../admin.php");
} 

//deletando no banco
if(!empty($id)){
	$sql = "DELETE FROM tb_usuario WHERE id='".$id."'";
	$sql = "DELETE FROM tb_usuario WHERE id='".$id."'";
	$res = $GLOBALS['conn']->query($sql);

	// header("Location: admin.php");
}
?>