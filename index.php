<?php
session_start();

// Redirigir si ya está logueado
if (!empty($_SESSION['active'])) {
    header('Location: menu_principal.php');
    exit();
}

// Procesar formulario



if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $error = '';
    if (empty($_POST['username']) || empty($_POST['password'])) {
        $error = 'Todos los campos son requeridos';
    } elseif (!preg_match('/^(?=.*[A-Za-z])(?=.*\d)(?=.*[@$!%*#?&])[A-Za-z\d@$!%*#?&]{6,}$/', $_POST['password'])) {
        $error = 'La contraseña debe tener al menos 6 caracteres, un número y un carácter especial';
    } else {
        $_SESSION['active'] = true;
        $_SESSION['username'] = $_POST['username'];
        header('Location: menu_principal.php');
        exit();
    }
}



?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>INICIO DE SESIÓN</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
        }
        
        body {
            background-color: rgb(24, 55, 102);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .container {
            width: 100%;
            max-width: 1200px;
            padding: 0 20px;
            margin: 0 auto;
        }
        
        .login-card {
            width: 100%;
            max-width: 400px;
            margin: 0 auto;
            padding: 30px;
            background-color: white;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.7);
        }
        
        .text-center {
            text-align: center;
        }
        
        .login-img {
            width: 100px;
            height: 100px;
            object-fit: cover;
            border: 3px solid white;
            border-radius: 50%;
            box-shadow: 0 4px 8px rgb(233, 133, 20);
            margin-bottom: 20px;
        }
        
        h2, h4 {
            color: #333;
            margin-bottom: 15px;
        }
        
        h2 {
            font-size: 24px;
        }
        
        h4 {
            font-size: 18px;
        }
        
        .form-label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            color: #333;
        }
        
        .form-control {
            width: 100%;
            padding: 12px 15px;
            border-radius: 8px;
            border: 1px solid #ddd;
            background-color: rgb(199, 229, 235);
            margin-bottom: 15px;
            font-size: 16px;
        }
        
        .form-control:focus {
            outline: none;
            border-color: rgb(214, 166, 9);
            box-shadow: 0 0 5px rgba(214, 166, 9, 0.5);
        }
        
        .password-requirements {
            display: none;
            font-size: 0.8rem;
            color: #666;
            margin-top: -10px;
            margin-bottom: 15px;
        }
        
        .forgot-password {
            display: block;
            text-align: right;
            margin-bottom: 20px;
            color: #666;
            text-decoration: none;
            font-size: 14px;
        }
        
        .forgot-password:hover {
            color: #333;
        }
        
        .btn-login {
            width: 100%;
            padding: 12px;
            background-color: rgb(214, 166, 9);
            color: #333;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            letter-spacing: 0.5px;
            font-size: 16px;
            cursor: pointer;
            transition: background-color 0.3s;
        }
        
        .btn-login:hover {
            background-color: #FF7F00;
        }
        
        .btn-login:active {
            background-color: rgb(214, 118, 9) !important;
            color: black;
            border: 2px solid yellow;
        }
        
        .mb-3 {
            margin-bottom: 20px;
        }
        
        .mb-4 {
            margin-bottom: 25px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="login-card">
            <div class="text-center">
                <img src="img/Sinfondo.png" alt="User" class="login-img">
                <h2>BIENVENIDO</h2>
                <h4>INICIO DE SESIÓN</h4>
            </div>
            
            <form method="POST">
                <div class="mb-3">
                    <label for="username" class="form-label">Inserte Usuario</label>
                    <input type="text" class="form-control" id="username" name="username" placeholder="USUARIO" required>
                </div>
                
                <div class="mb-3">
                    <label for="password" class="form-label">Inserte Contraseña</label>
                    <input type="password" class="form-control" id="password" name="password" 
                           placeholder="Contraseña" 
                           pattern="^(?=.*[A-Za-z])(?=.*\d)(?=.*[@$!%*#?&])[A-Za-z\d@$!%*#?&]{6,}$" 
                           required
                           onfocus="document.querySelector('.password-requirements').style.display = 'block'"
                           onblur="document.querySelector('.password-requirements').style.display = 'none'">
                    <div class="password-requirements">
                        Requiere: Al menos 6 caracteres, un número y un carácter especial (@$!%*#?&)
                    </div>
                </div>
                
                <a href="Servidor/recuperacion.php" class="forgot-password">Olvidé contraseña</a>
                <button type="submit" class="btn-login">Iniciar sesión</button>
            </form>
        </div>
    </div>
</body>
</html>