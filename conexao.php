<!DOCTYPE html>
<html lang="en">
<head>
	<script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

</html>
<?php
$dados = array(
	array("localhost", "root", "", "ghe"),
	array("localhost", "root", "usbw", "ghe"),
	array("sql212.epizy.com", "epiz_32942724", "IMmbwyEZyvuy", "epiz_32942724_ghe")
);

$l = 0;
do {
	@$conn = new mysqli($dados[$l][0], $dados[$l][1], $dados[$l][2], $dados[$l][3]);

	$l++;
} while (mysqli_connect_error());

session_start();


function alert($msg)
{
	echo '<script>
		alert("' . $msg . '");
		</script>';
		
		
}
function vai($url)
{
	echo '<script>
		window.location = "' . $url . '";
		</script>';
}


$teste;
$teste2;


function Login($user, $pass)
{
	if ($user == '0' and $pass == 'admin') {
		$_SESSION['Rm'] = 0;
		vai('admin.php');
	} else {
		$sql = 'SELECT * FROM tb_usuario WHERE';
		$sql .= ' rm = "' . $user . '"';
		$sql .= 'AND senha="' . $pass . '"';
		$res = $GLOBALS['conn']->query($sql);
		// $res = $conn->query($sql);
		if ($res->num_rows > 0) {
			//encontrou o usuario, guardamos os dados dele na sessão
			$user = mysqli_fetch_assoc($res);
			$_SESSION['Rm'] = $user['Rm'];

			//direcionamos ele para a pagina
			vai('informacoes.php');
		} else {
			//não foi encontrado usuario com essa senha
			if($user == null && $pass == null){
				?>
				<script>
					Swal.fire({
					icon: 'error',
					title: 'Oops...',
					text: 'Preencha os Campos!',
					confirmButtonColor: '#23782C'
					})
				</script>			
			<?php
			}else{

				?>
				<script>
					Swal.fire({
					icon: 'error',
					title: 'Oops...',
					text: 'Dados inválidos!',
					confirmButtonColor: '#23782C'
					})
				</script>			
			<?php
			}

			
		}
	}
}

if (isset($_POST['sair'])) {
	unset($_SESSION['Rm']);
	vai('index.php');
}
