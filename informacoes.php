<?php
include_once('conexao.php');


// se não logar
if (!isset($_SESSION['Rm'])) vai('index.php');

if (isset($_SESSION['Rm'])) {
  $sql = "SELECT u.*, c.nm_Cidade FROM tb_usuario u ";
  $sql .= "JOIN tb_cidade c ON c.cd_Cidade = u.id_Cidade ";
  $sql .= "WHERE u.Rm = '" . $_SESSION['Rm'] . "'";

  // $sql .= 'AND senha="'.$pass. '"';
  $res = $GLOBALS['conn']->query($sql);

  $user = mysqli_fetch_assoc($res);
}

$rm = $_GET['rm'] ?? $_SESSION['Rm'];

$sql = "select * from tb_usuario_horarios where fk_rm = {$rm}";
$res = $GLOBALS['conn']->query($sql);
$registro = mysqli_fetch_assoc($res);
$editavel = true;

if (is_array($registro)) {
  $editavel = ($registro['flg_editavel'] == 1);
}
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
  <link rel="stylesheet" type="text/css" href="./assets/css/informacoes.css" />
</head>

<body>

  <!-- As a heading -->
  <div class="row">

    <header>
      <!-- <img class="logo" src="./assets/images/logo.svg"> -->
      <h1>GHE</h1>

      <div class="usuario">
        <h2><?= $user['nm_Usuario']; ?></h2>
        <img class="imagemUsuario" src="<?= $user['path']; ?>">
      </div>

      <!-- SAIR -->
      <form class="botaoSair" method="POST">
        <input type="submit" class="botaoSairr" name="sair" value="SAIR">
      </form>

    </header>

    <div class="divisao"></div>

    <div class="row">
      <div id="dados" class="col-6">
        <br>
        <br>
        <br>
        <br>
        <div class="container d-flex justify-content-center">
          <div class="card mb-3" style="max-width: 540px; justify-content: center; border: none;">
            <div class="row g-0" id="caixa">
              <div class="col-md-4">
                <img id="separa" src="<?= $user['path']; ?>" style="background-color: black; margin-top: 62px; width: 280px; height: 178px;" class="img-fluid rounded-start" alt="...">
              </div>
              <div class="col-md-8">
                <div class="card-body">
                  <h5 class="card-title ">SEUS DADOS</h5>
                  <p class="card-text"><?= $user['nm_Usuario']; ?></p>
                  <p class="card-text">RM: <?= $user['Rm']; ?></p>
                  <p class="card-text">PONTUAÇÃO: <?= $user['pontuacao']; ?></p>
                  <p class="card-text">CIDADE: <?= $user['nm_Cidade']; ?></p>
                  <p class="card-text">EMAIL: <?= $user['Email']; ?></p>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="d-grid gap-2 d-md-flex justify-content-md-end" style="margin-top: 100px; margin-right: 180px;">
          <?php if ($registro['flg_view'] == 0) { ?>
            <a href="preview.php"><button class="btn btn-primary" type="button">PRÉVIA</button></a>
          <?php } else {  ?>
            ><button class="btn btn-primary" disabled type="button">PRÉVIA</button>
          <?php } ?>


          <!-- <?php if ($editavel) { ?>
            <a href="selecao.php"><button class="btn btn-primary" type="button">COMEÇAR</button></a>
            <?php } else {  ?>
            <button disabled class="btn btn-primary" type="button">COMEÇAR</button>
          <?php } ?> -->
          <?php if ($editavel) { ?>
            <a href="selecao.php"><button class="btn btn-primary" type="button">COMEÇAR</button></a>
            <?php } else {  ?>
              <a href="selecao.php"><button class="btn btn-primary" type="button">VER SUA SELEÇÃO</button></a>
          <?php } ?>
        </div>
      </div>

      <div class="col-6">
        <img class="lMaior" src="./assets/images/logo.svg" width="600" style="padding: 12px;padding-left: 40px;padding-right: 11px; top: 100px; left: 20px; position: relative;">
      </div>
    </div>
  </div>
  <!-- end header -->

 <script>
    document.onkeyup = function(e) {
      var e = e || window.event; // for IE to cover IEs window event-object
      if (e.altKey && e.which == 65) {
        alert("O Administrador alterou sua disponibilidade");
      }
    }
  </script>

  <!-- Bootstrap Files Path in JavaScript -->
  <script src="./assets/js/jquery.js"></script>
  <script src="./assets/js/popper.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-OERcA2EqjJCMA+/3y+gxIOqMEjwtxJY7qPCqsdltbNJuaOe923+mo//f6V8Qbsw3" crossorigin="anonymous"></script>

  <!-- link javascript file -->
  <script src="./assets/js/motor.js"></script>
</body>

</html>