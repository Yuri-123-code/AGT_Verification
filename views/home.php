<?php

require_once '../controller/listController.php';
require_once '../controller/deleteController.php';


$select = new listComapny();
$select->select_company();

$delete = new delete_company();
$delete->delete();

 
?>


<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../Public/fontawesome-free-6.3.0-web/fontawesome-free-6.3.0-web/css/all.css">
    <link rel="stylesheet" href="../Public/bootstrap-5.3.3-dist/bootstrap-5.3.3-dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="../Public/css/style.css">
    <title>Home</title>
</head>
<body>
    
    <nav class="navbar navbar-expand-lg navbar-fixed bg-body-tertiary">
        <div class="container-fluid">
          <a class="navbar-brand" href="#">
           <h1 class="mt-6 text-secondary"><span class="text-primary">AGT</span> Verication</h1>     
          </a>
          <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
          </button>
          <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
             
            </ul>
            <div class="d-flex" role="search">
              
              <div class="search-control">

                <div class="search_user">
                  <form class="d-flex" role="search">
                    <input class="form-control me-2" type="search" placeholder="Pesquisar por Empresas" aria-label="Search">
                    <button class="btn btn-outline-dark" type="submit">
                        <i class="fa fa-search"></i>
                    </button>
                  </form>
                </div>

              </div>
             
            </div>
            
            <button class="btn btn-outline-dark" type="submit">
                Sair
            </button>

          </div>
        </div>
    </nav>

<div class="w-100 d-flex mt-5">
  <div class="container form-control w-100">
    <table class="table caption-top">
      
      <div class="list">
        <div class="item">
          <p class="text-cast">Lista de Empresas Registradas</p>
        </div>
        <div class="item1">
          <a href="create.php" class="btn btn-secondary">Adicionar</a>
        </div>
      </div>

      <thead>
        <tr>
          <th scope="col">Nº</th>
          <th scope="col">Nome da Empresa</th>
          <th scope="col">EMAIL</th>
          <th scope="col">NIF</th>
          <th scope="col">Forma Jurídica</th>
          <th scope="col">Criado em</th> <!-- NOVO -->
          <th scope="col">Editar</th>
          <th scope="col">Deletar</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach($GLOBALS['rows'] as $key => $value): ?>
        <tr>
          <th scope="row"><?php print $key + 1; ?></th>
          
          <td class="dark">
            <a href="info_company.php?id=<?php print $value->id; ?>" class="line text-dark">
              <?php print isset($value->nome) ? $value->nome : 'N/A'; ?>
            </a>
          </td>
          
          <td><?php print isset($value->email_oficial) ? $value->email_oficial : 'N/A'; ?></td>
          <td><?php print isset($value->nif) ? $value->nif : 'N/A'; ?></td>
          <td><?php print isset($value->forma_juridica) ? $value->forma_juridica : 'N/A'; ?></td>
          <td><?php print isset($value->criado_em) ? $value->criado_em : 'N/A'; ?></td> <!-- NOVO -->

          <td>
            <a href="edite.php?id=<?php print $value->id; ?>" class="line">
              <button class="btn btn-primary">Editar</button>
            </a>
          </td>  
          
          <td>
            <form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="get">
              <button name="delete" value="<?php print $value->id; ?>" class="btn btn-danger">
                Deletar
              </button>
            </form>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>



    <script src="js/scroll.js"></script>
    <script src="bootstrap-5.3.3-dist/bootstrap-5.3.3-dist/js/bootstrap.bundle.js"></script>
</body>
</html>