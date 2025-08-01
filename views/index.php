<?php 

require_once '../controller/loginController.php';


$login = new userLogin();
$login->login();


?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../Public/fontawesome-free-6.3.0-web/fontawesome-free-6.3.0-web/css/all.css">
    <link rel="stylesheet" href="../Public/bootstrap-5.3.3-dist/bootstrap-5.3.3-dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="../Public/css/style.css">
    <title>Login</title>
</head>
<body>
    

    <div class="container">
      
        <h1 class="mt-4 text-secondary"><span class="text-primary">AGT</span> Verication</h1>
        <nav>
            <div class="nav">
                <div class="mb-3">
                    <i class="fa fa-user text-secondary"></i>
                </div>
            
                <form class="form-control" action="<?php $_SERVER['PHP_SELF']; ?>" method="post">
                <?php 
                

                if ($_SESSION['error'] == false) { ?>

                <div class="alert alert-danger" role="alert">
                    Verifica as suas  <a href="#" class="alert-link">credenciais </a>teve um erro!.
                </div>

                <?php  }	?>
                    <div class="mb-3">
                        <label for="exampleInputEmail1" class="form-label text-secondary">Email</label>
                        <input type="email" name="email" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
                    </div>
                    <div class="mb-3">
                        <label for="exampleInputPassword1" class="form-label text-secondary">Password</label>
                        <input type="password" name="password" class="form-control" id="exampleInputPassword1">
                    </div>
                    <br>
                    <div>
                        <button type="submit" name="login" class=" form-control btn btn-primary">Entrar</button>
                    </div>
                    <br>
                 
                </form>

                

            </div>
        </nav>
    </div>


    <script src="../Public/bootstrap-5.3.3-dist/bootstrap-5.3.3-dist/js/bootstrap.bundle.js"></script>
</body>
</html>