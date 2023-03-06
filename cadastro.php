<?php
include_once('conexao.php');

// se não logar
if (!isset($_SESSION['Rm']) || $_SESSION['Rm'] != 0) vai('index.php');

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
	$sql = "SELECT u.*, c.nm_Cidade FROM tb_usuario u ";
	$sql .= "JOIN tb_cidade c ON c.cd_Cidade = u.id_Cidade ";
	$sql .= "WHERE u.id = '" . $_GET['id'] . "'";

	// $sql .= 'AND senha="'.$pass. '"';
	$res = $GLOBALS['conn']->query($sql);

	$user = mysqli_fetch_assoc($res);
}

$sql = "SELECT * FROM tb_cidade";

// $sql .= 'AND senha="'.$pass. '"';
$dbCidades = $GLOBALS['conn']->query($sql);

?>

<!-- GERAR SENHA -->
<?php
function gerar_senha($tamanho, $maiusculas, $minusculas, $numeros, $simbolos)
{
	$ma = "ABCDEFGHIJKLMNOPQRSTUVYXWZ"; // $ma contem as letras maiúsculas
	$mi = "abcdefghijklmnopqrstuvyxwz"; // $mi contem as letras minusculas
	$nu = "0123456789"; // $nu contem os números
	// $si = "!@#$%¨&*()_+="; // $si contem os símbolos
	$si = "@#$%&*_"; // $si contem os símbolos
	$senha = '';

	if ($maiusculas) {
		// se $maiusculas for "true", a variável $ma é embaralhada e adicionada para a variável $senha
		$senha .= str_shuffle($ma);
	}

	if ($minusculas) {
		// se $minusculas for "true", a variável $mi é embaralhada e adicionada para a variável $senha
		$senha .= str_shuffle($mi);
	}

	if ($numeros) {
		// se $numeros for "true", a variável $nu é embaralhada e adicionada para a variável $senha
		$senha .= str_shuffle($nu);
	}

	if ($simbolos) {
		// se $simbolos for "true", a variável $si é embaralhada e adicionada para a variável $senha
		$senha .= str_shuffle($si);
	}

	// retorna a senha embaralhada com "str_shuffle" com o tamanho definido pela variável $tamanho
	return substr(str_shuffle($senha), 0, $tamanho);
}


?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
	<!-- WebSite formats -->
	<meta charset="UTF-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=Loja Virtual, initial-scale=1.0">
	<script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>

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
	<link rel="stylesheet" type="text/css" href="./assets/css/cadastro.css" />
	<link rel="stylesheet" type="text/css" href="./assets/fontawesome/css/all.min.css" />
	<script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
	<script src="./assets/js/letra.js"></script>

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
		<h1>GHE</h1>

		

	</header>
	<?php
	if ($_SESSION['Rm'] == 0) {
		echo "<h2 class=\"tt\"></h2>";
	} else 
         if (isset($_SESSION['Rm'])) {
	?>
		<div class="usuario">
			<h2><?= $user['nm_Usuario']; ?></h2>
			<img class="imagemUsuario" src="<?= $user['path']; ?>">
		</div>
	<?php } ?>


	</header> 


	<!-- <form class="tudo" enctype="multipart/form-data" method="POST"> -->
	<main>
      <div class="box">
        <div class="inner-box">
          <div class="forms-wrap">
            <form class="sign-in-form" enctype="multipart/form-data" method="POST">
		<!-- ----imagem------- -->

		<!-- URL DA IMAGEM -->
		<?php $imgUrl = isset($user['path']) ? $user['path'] : './assets/images/foto.svg'; ?>

		<div class="carousel">
              <div  class="foto" style="border:none;" id="view_photo">
                <img <?= isset($_GET['id']) ?  'src="' . $imgUrl . '"' : '' ?>  id='output' style="background-image: url(./assets/images/select.png);">
                <label for="arquivo"><?= isset($_GET['id']) ? 'ALTERAR FOTO' : 'SELECIONAR FOTO'; ?></label>
                <input type="file" name="files" id="arquivo" <?= isset($user['id']) ? '' : 'required'; ?> />

              </div>
            </div>

		<?php
		$temImagem = false;

		if (isset($_FILES['files'])) {

			$files = $_FILES['files'];

			if ($files != "" && $files['name'] != '') {
				if ($files['error']) {

					echo  "<script>alert(\"Falha ao enviar arquivo\");</script>";
				} else {

					$pasta = "arquivos/";
					$nomeDoArquivo = $files['name'];
					$novoNomeDoArquivo = uniqid();
					$extensao = strtolower(pathinfo($nomeDoArquivo, PATHINFO_EXTENSION));
					$path = $pasta . $novoNomeDoArquivo . "." . $extensao;
					if ($extensao != "jpg" && $extensao != "png" && $extensao != "jpeg") {
						echo  "<script>alert(\"Tipo de arquivo não aceito\");</script>";
					} else {
						$temImagem = move_uploaded_file($files["tmp_name"], $pasta . $novoNomeDoArquivo . "." . $extensao);
					}
				}
			} else {
				$path = "";
			}
		}

		if ($_POST) {
			//GERAR SENHA
			$senha = gerar_senha(8, true, true, true, true);

			$sql = ' SELECT * FROM tb_usuario WHERE Rm = ' . $_POST['rm'] . '';
			$res = $conn->query($sql);
			$res = mysqli_fetch_assoc($res);

			if (is_array($res) && isset($res['Rm']) && !is_numeric($_POST['id'])) {
				echo '<script>
                        alert("Rm já existe");
                        </script>";';
			} else {

				if (isset($_POST['id']) && is_numeric($_POST['id'])) {
					$sql = 'UPDATE tb_usuario 
                                SET 
                                    Rm = "' . $_POST['rm'] . '",
                                    pontuacao = "' . $_POST['pontuacao'] . '",
                                    disp_aula = "' . $_POST['disp_aula'] . '",
                                    nm_Usuario = "' . $_POST['nome'] . '",
                                    ds_Habilitacao = "' . $_POST['graduacao'] . '",
                                    Email= "' . $_POST['email'] . '",
                                    id_Cidade="' . $_POST['cidade'] . '"';

					if ($temImagem) $sql .= ', path = "' . $path . '"';

					$sql .= " WHERE id = " . $_POST['id'];

					$sql2 = ' SELECT * FROM tb_usuario WHERE id = ' . $_POST['id'];
					$res = $conn->query($sql2);
					$res = mysqli_fetch_assoc($res);

					$sql2 = 'UPDATE `tb_usuario_horarios` SET `fk_rm` = ' . $_POST['rm'] . ' WHERE tb_usuario_horarios.`fk_rm` = ' . $res['Rm'];
					$res = $conn->query($sql2);
				} else {
					$sql = 'INSERT INTO tb_usuario (Rm, pontuacao, disp_aula, nm_Usuario, ds_Habilitacao, Email, Senha,id_Cidade, path) VALUES("' . $_POST['rm'] . '","' . $_POST['pontuacao'] . '","' . $_POST['disp_aula'] . '","' . $_POST['nome'] . '","' . $_POST['graduacao'] . '","' . $_POST['email'] . '","' . $senha . '","' .  $_POST['cidade']  . '","' . $path . '")';
				}

				$res = $conn->query($sql);
				if ($res) {
					// echo  "<script>
                    //             alert('" . (is_numeric($_POST['id']) ? 'Editado' : 'Cadastrado') . ' com sucesso' . "');
                    //             window.location.href= 'admin.php';
                    //            </script>";

				?>
					<script>
						
						Swal.fire({
							title: "CONFIRMADO",
            				text: "<?= (is_numeric($_POST['id']) ? 'Editado' : 'Cadastrado') . ' com sucesso'  ?>",
            				icon: "success",
            				confirmButtonColor: '#23782C'
        					}).then((value) => {
            				window.location = "admin.php"
      						});
					</script>
				<?php


				} else {
					echo "<script>alert('Erro ao " . (is_numeric($_POST['id']) ? 'editar' : 'cadastrar') . "');</script>";
				}
			}
		}
		?>

			<script>
				var files = document.querySelector('input[name="files"]');

				files.addEventListener("change", function(file) {
				var input = file.target;

				var reader = new FileReader();

				reader.onload = function() {
					var dataURL = reader.result;
					var output = document.getElementById('output');
					output.src = dataURL;
				};

				reader.readAsDataURL(input.files[0]);
				});
				</script>

		<!-- INPUT ID --FICA ESCONDIDA--- -->
		<input type="hidden" name="id" value="<?= $user['id']; ?>">


		

              <div class="heading">
                <h2><?= isset($_GET['id']) ? 'EDITAR' : 'CADASTRAR '; ?></h2>
              </div>

              <div class="actual-form">
                <div class="input-wrap">
				<input type="text"  class="input-field" required=""  id="nome" placeholder="NOME" name="nome" value="<?= isset($user['nm_Usuario']) ? $user['nm_Usuario'] : ''; ?>">
				<label for="nome"> </label>
                </div>

                <div class="input-wrap">
				<input type="text" class="input-field" required="" id="grad" placeholder="GRADUAÇÃO" name="graduacao" value="<?= isset($user['ds_Habilitacao']) ? $user['ds_Habilitacao'] : ''; ?>">
				<label for="grad"> </label>
                </div>

                <div class="input-wrap">
				<select name="cidade"   required="" class="input-field">
					<option>CIDADE</option>
					<?php
					while ($cidade = mysqli_fetch_assoc($dbCidades)) { ?>
						<option value="<?= $cidade['cd_Cidade']; ?>" <?= (isset($user['id_Cidade']) && $cidade['cd_Cidade'] == $user['id_Cidade'] ? 'selected' : ''); ?>>
							<?= $cidade['nm_Cidade']; ?>
						</option>
					<?php } ?>
				</select>
                </div>

                <div class="input-wrap">
				<input min="1" type="number" class="input-field" required="" id="rm" placeholder="RM" name="rm" value="<?= isset($user['Rm']) ? $user['Rm'] : ''; ?>">
				<label for="rm"> </label>
                </div>

                <div class="input-wrap">
				<input type="email" class="input-field" required="" id="email" placeholder="EMAIL" name="email" value="<?= isset($user['Email']) ? $user['Email'] : ''; ?>">
				<label for="email"> </label>
                </div>

                <div class="input-wrap">
				<input type="number" class="input-field"  required="" id="pontos" placeholder="PONTUAÇÃO" name="pontuacao" value="<?= isset($user['pontuacao']) ? $user['pontuacao'] : ''; ?>">
				<label for="pontos"> </label>
                </div>

                <div class="input-wrap">
				<input min="0" max="32" type="number" class="input-field" required="" id="disp" placeholder="AULAS DISP." name="disp_aula" value="<?= isset($user['disp_aula']) ? $user['disp_aula'] : ''; ?>">
				<label for="disp"> </label>
                </div>

                <input type="submit" class="sign-btn" class="btn btn-primary" name="submit" id="button" value="<?= isset($user['id']) ? 'EDITAR' : 'CADASTRAR'; ?>"/>

              </div>
            </form>
          </div>

            
            
            </div>
          </div>
        </div>
      </div>
    </main>

		
	<!-- </form> -->
</body>

</html>