<?php
include_once('conexao.php');

if ($_POST) {
    Login($_POST['rm'], $_POST['senha']);
}
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <!-- WebSite formats -->
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">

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
    <!-- <link rel="stylesheet" href="assets/bootstrap/css/bootstrap.min.css"> -->
    <link rel="stylesheet" type="text/css" href="./assets/css/style.css" />
</head>
<body>

	<!-- <header>
		<h1>GHE</h1>
  </header> -->

    <main>
      <div class="box">
        <div class="inner-box">
          <div class="forms-wrap">
            <form method="post" autocomplete="off" class="sign-in-form">

              <div class="heading">
                <h2>INICIAR SESSÃO</h2>
                <a href="#" class="toggle">ESQUECEU RM?</a>
              </div>

              <div class="actual-form">
                <div class="input-wrap">
                <input class="input-field" min="0" type="number" id="rm" placeholder="RM" name="rm" autocomplete="off">
	            <label for="rm"></label>
                </div>

                <div class="input-wrap">
                <input class="input-field" type="password" id="senha" placeholder="SENHA" name="senha">
	            <label for="senha"> </label>
                </div>

                <input type="submit" value="ENTRAR" class="sign-btn" />

              </div>
            </form>
          </div>

          <div class="carousel">
            <div class="images-wrapper">
              <img src="./assets/images/logo.svg" class="image img-1 show" alt="" />
            </div>

            <div class="text-slider">
              <div class="text-wrap">
                <div class="text-group">
                  <h2>Gerenciador de Horário Escolar</h2>
                </div>
              </div>

              
            </div>
          </div>
        </div>
      </div>
    </main>

    
    <!-- <div class="fundo">
    	<img src="./assets/images/logo.svg">
    </div>

	<div class="divisao">

	</div>
		
	<form class="container" method="post">
	    <div class="e138_90"></div><h1 class="tituloCont">INICIAR SESSÃO NO GHE</h1>

	        <div class="col1">
	            <input min="0" style="background-image: url(./assets/images/rm.png);" type="number" id="rm" placeholder="RM" name="rm" autocomplete="off">
	            <label for="rm"></label>

	        	<div class="image1"></div>
	        </div>

	        <div class="col2">
	            <input style="background-image: url(./assets/images/senha.png);" type="password" id="senha" placeholder="SENHA" name="senha">
	            <label for="senha"> </label>

	            <div class="image2"></div>
	        </div>

	        <input type="submit" class="btn btn-primary" value="ENTRAR">
	                
	    <a href="./funcoes/esqueceu-senha.php" class="link">ESQUECEU A SENHA OU RM? </a>
	</form>

	<div class="coluna2">
	    	
	</div> -->

	<!-- Bootstrap Files Path in JavaScript -->
    <script src="./assets/js/jquery.js"></script>
    <script src="./assets/js/popper.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-OERcA2EqjJCMA+/3y+gxIOqMEjwtxJY7qPCqsdltbNJuaOe923+mo//f6V8Qbsw3" crossorigin="anonymous"></script>

    <!-- link javascript file -->
    <script src="./assets/js/motor.js"></script>
</body>
</html>
