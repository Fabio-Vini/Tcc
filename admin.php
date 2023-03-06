<?php
include_once('conexao.php');

// if(print_r($_GET) == "Sele"){
//     echo "<script>alert('Selecionado com sucesso');</script>";
// }

if (!isset($_SESSION['Rm']) || $_SESSION['Rm'] != 0) vai('index.php');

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
    <link rel="stylesheet" type="text/css" href="./assets/css/admin.css" />
    <link rel="stylesheet" type="text/css" href="./assets/fontawesome/css/all.min.css" />


</head>

<body>
    <style>

    </style>

    <header>
        <!-- <img src="./assets/images/logo.svg"> -->
        <h1>GHE</h1>

        <h2>ADMIN</h2>
        
        <!-- SAIR -->
        <form class="botaoSair" method="POST">
            <input type="submit" class="botaoSairr" name="sair" value="SAIR ">
        </form>
        
    </header>


    <nav class="navbar">
        <!-- NAVBAR ITENS -->
        <div class="links">
            <a href="preview.php" class="link">PRÉVIA</a>
        </div>

        <!-- PROCURAR -->
        <div id="divBusca">
            <form method="POST">
                <input type="search" name="nome_professor" id="txtBusca" placeholder="Procurar Professor" />
                <!-- <button type="submit" id="btnBusca">
                    <img src="./assets/images/procurar.svg" alt="Buscar" id="imagemLupa" />
                </button> -->
            </form>
        </div>
    </nav>


    <main class="d-inflex">
        <h1 class="titulo">LISTAGEM DE PROFESSORES</h1>


        <!-- Div tela -->
        
        <div class="contTab" >
            <table class="table">
                <thead>
                    <tr>
                        <th scope="col">Foto</th>
                        <th scope="col">Nome</th>
                        <th scope="col">Habilitação</th>
                        <th scope="col">Cidade</th>
                        <th scope="col">Rm</th>
                        <th scope="col">Pontuação</th>
                        <th scope="col">Disponibilidade de aula</th>
                        <th scope="col">Email</th>
                        <!-- <th scope="col">Senha</th> -->
                        <th scope="col">Aula</th>
                        <th scope="col">
                            <a href="cadastro.php">
                                <button class="btn btn-outline-secondary" type="button" id="button-addon2">ADICIONAR NOVO</button>
                            </a>
                        </th>
                    </tr>
                </thead>

                <?php
                if (isset($_POST['nome_professor'])) {
                    $pesquisar = $_POST['nome_professor'];

                    $result_dados = "SELECT u.*, c.nm_Cidade from tb_usuario u JOIN tb_cidade c ON u.id_Cidade = c.cd_Cidade WHERE nm_Usuario LIKE '%$pesquisar%'  ORDER BY u.id DESC";
                    $resultado_dados = mysqli_query($conn, $result_dados);



                    while ($row_dados = mysqli_fetch_assoc($resultado_dados)) {
                        echo
                        "<tbody>
                            <tr scope=\"row\">
                                <td>";
                        echo "<img class=\"image\" src=\"" . $row_dados['path'] . " \"  name=\"foto\">
                                </td>";

                        echo "<td>" . $row_dados['nm_Usuario'] . "</td>";
                        echo "<td>" . $row_dados['ds_Habilitacao'] . "</td>";
                        echo "<td>" . $row_dados['nm_Cidade'] . "</td>";
                        echo "<td>" . $row_dados['Rm'] . "</td>";
                        echo "<td>" . $row_dados['pontuacao'] . "</td>";
                        echo "<td>" . $row_dados['disp_aula'] . "</td>";
                        echo "<td>" . $row_dados['Email'] . "</td>";
                        //echo "<td>" . $row_dados['Senha'] . "</td>";

                        echo "<td>

                                    <a href=\"permitir.php?rm={$row_dados['Rm']}\">
                                        <i class=\"fa-solid fa-eye\"></i>
                                    </a>
                                </td>
                                <td>
                                <a href='cadastro.php?id=" . $row_dados['id'] . "'>
                                    <button  class=\" btn btn-outline-secondary\" type=\"button\">EDITAR</button>
                                    </a>
                                    <a href='./funcoes/excluir_professor.php?id=" . $row_dados['id'] . "'>
                                    <button id=" . $row_dados['id'] . " class='btn btn-outline-secondary' onclick='apagarUsuarioDados(" . $row_dados['id'] . ")'>APAGAR</button>
                                    </a>
                                </td>
                            </tr>
                        </tbody>";
                    }
                } else {
                    $result_dados = "SELECT u.*, c.nm_Cidade from tb_usuario u JOIN tb_cidade c ON u.id_Cidade = c.cd_Cidade ORDER BY u.id DESC";
                    $resultado_dados = mysqli_query($conn, $result_dados);



                    while ($row_dados = mysqli_fetch_assoc($resultado_dados)) {
                        echo
                        "<tbody>
                            <tr scope=\"row\">
                                <td>";
                        echo "<img class=\"image\" src=\"" . $row_dados['path'] . " \"  name=\"foto\">
                                </td>";

                        echo "<td>" . $row_dados['nm_Usuario'] . "</td>";
                        echo "<td>" . $row_dados['ds_Habilitacao'] . "</td>";
                        echo "<td>" . $row_dados['nm_Cidade'] . "</td>";
                        echo "<td>" . $row_dados['Rm'] . "</td>";
                        echo "<td>" . $row_dados['pontuacao'] . "</td>";
                        echo "<td>" . $row_dados['disp_aula'] . "</td>";
                        echo "<td>" . $row_dados['Email'] . "</td>";
                        //echo "<td>" . $row_dados['Senha'] . "</td>";

                        // 
                        echo "<td>

                                    <a href=\"selecao.php?rm={$row_dados['Rm']}\">
                                        <i class=\"fa-solid fa-eye\"></i>
                                    </a>
                                </td>
                                <td>
                                <div class=\"btn-group\" role=\"group\" aria-label=\"Basic example\">
                                    <a href='cadastro.php?id=" . $row_dados['id'] . "'>
                                        <button  class=\"botaoEditar btn btn-outline-secondary\" type=\"button\">EDITAR</button>
                                    </a>
                                    <a href='./funcoes/excluir_professor.php?id=" . $row_dados['id'] . "'>
                                        <button id=" . $row_dados['id'] . " class='botaoApagar btn btn-outline-secondary' onclick='apagarUsuarioDados(" . $row_dados['id'] . ")'>APAGAR</button>
                                    </a>
                                    </div>
                                </td>
                            </tr>
                        </tbody>";
                    }
                }
                ?>
            </table>

        </div>
    </main>
    <!-- end WebSite content -->

    <!-- Footer -->
    <footer class=""></footer>
    <!-- end Footer -->


    <!-- Bootstrap Files Path in JavaScript -->
    <script src="./assets/js/jquery.js"></script>
    <script src="./assets/js/popper.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-OERcA2EqjJCMA+/3y+gxIOqMEjwtxJY7qPCqsdltbNJuaOe923+mo//f6V8Qbsw3" crossorigin="anonymous"></script>

    <!-- link javascript file -->
    <script src="./assets/js/motor.js"></script>
</body>

</html>