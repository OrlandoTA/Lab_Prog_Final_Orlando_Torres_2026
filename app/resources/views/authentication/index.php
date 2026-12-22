<?php
    $error = $_SESSION['error_login'] ?? null;
    $usuarioAnterior = $_SESSION['usuario_login'] ?? '';
    unset($_SESSION['error_login'], $_SESSION['usuario_login']);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!--Css-->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    
    <link rel="stylesheet" href="<?= APP_URL ?>app/css/style.css">
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!--JS-->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    <script src="<?= APP_URL ?>app/js/authentication/login.js"></script>
    <title>Bienvenido a Fixium</title>
</head>
<body>

    <div class="contenedor">
        <div class="leftSide">
            <div class="logo"> <h1>FIXIUM</h1> </div>
           <div class="slogan text-end fs-4"><p>Tecnologia que vuelve a funcionar!</p></div>
            
        </div>
        <div class="rightSide">
            <div class="logo-right">
                <p>FIXIUM</p>
            </div>
            <div class="titulo-login">
                <h1>Bienvenido</h1>
                <p class="text-end fs-3">De vuelta</p>
            </div>
            <form action="<?= APP_URL ?>?controller=authentication&action=login" id="form-authentication" method="post" autocomplete="off" novalidate>
                <div class="formulario">

                    <div class="input-group has-validation mb-3">
                        <span class="input-group-text"><i class="bi bi-person"></i></span>
                        <input type="text" id="usuario" name="usuario" maxlength="50"
                            class="form-control <?= $error ? 'is-invalid' : '' ?>"
                            placeholder="Nombre de usuario" aria-label="Nombre de usuario"
                            value="<?= htmlspecialchars($usuarioAnterior) ?>"
                            autocomplete="username" autofocus>
                        <div class="invalid-feedback"><?= $error ? '' : 'Ingrese su nombre de usuario.' ?></div>
                    </div>

                    <div class="input-group has-validation mb-3">
                        <span class="input-group-text"><i class="bi bi-lock"></i></span>
                        <input type="password" id="clave" name="clave"
                            class="form-control <?= $error ? 'is-invalid' : '' ?>"
                            placeholder="Contraseña" aria-label="Contraseña"
                            autocomplete="current-password">
                        <div class="invalid-feedback"><?= htmlspecialchars($error ?? 'Ingrese su contraseña.') ?></div>
                    </div>

                    <div class="d-grid">
                        <button class="btn-login btn btn-primary" type="submit">Iniciar sesión</button>
                    </div>
                </div>
            </form> 
        </div>
    </div>
   
</body>
</html>