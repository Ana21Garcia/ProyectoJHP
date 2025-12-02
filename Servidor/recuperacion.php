<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DINAMO - Recuperar Contraseña</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome para iconos -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }
        
        body {
            background: linear-gradient(135deg, rgb(24, 55, 102) 0%, rgb(24, 55, 102) 50%, rgb(24, 55, 102) 100%);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            color: #333;
            line-height: 1.6;
        }
        
        .login-container {
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
            width: 100%;
            max-width: 400px;
            padding: 40px 30px;
            text-align: center;
        }
        
        .logo {
            text-align: center;
            margin-bottom: 30px;
        }
        
        .logo h1 {
            color: rgb(233, 133, 20);
            font-size: 2.5rem;
            font-weight: bold;
            margin-bottom: 10px;
        }
        
        .logo p {
            color: #666;
            font-size: 1.1rem;
        }
        
        .form-group {
            margin-bottom: 20px;
            text-align: left;
        }
        
        .form-label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: rgba(15, 15, 15, 1);
            font-size: 0.9rem;
        }
        
        .form-control {
            width: 100%;
            padding: 12px 15px;
           border: 1px solid #ddd;
            background-color: rgb(199, 229, 235);
            border-radius: 8px;
            font-size: 1rem;
            transition: all 0.3s;
        }
        
        .form-control:focus {
            border-color: rgb(233, 133, 20);
            box-shadow: 0 0 0 3px rgba(26, 35, 126, 0.1);
            outline: none;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, rgb(233, 133, 20) 0%, rgb(233, 133, 20) 100%);
            border: none;
            border-radius: 8px;
            padding: 12px 30px;
            font-size: 1rem;
            font-weight: 600;
            color: white;
            cursor: pointer;
            transition: all 0.3s;
            width: 100%;
            margin-top: 10px;
        }
        
        .btn-primary:hover {
            background: linear-gradient(135deg, rgb(233, 133, 20) 0%, rgb(233, 133, 20) 100%);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgb(233, 133, 20);
        }
        
        .btn-secondary {
            background: #6c757d;
            border: none;
            border-radius: 8px;
            padding: 10px 20px;
            font-size: 0.9rem;
            color: white;
            cursor: pointer;
            transition: all 0.3s;
            width: 100%;
            margin-top: 10px;
        }
        
        .btn-secondary:hover {
            background: #5a6268;
            transform: translateY(-1px);
        }
        
        .links {
            margin-top: 25px;
            text-align: center;
        }
        
        .links a {
            color: rgb(233, 133, 20);
            text-decoration: none;
            font-weight: 500;
            transition: color 0.3s;
        }
        
        .links a:hover {
            color: #3949ab;
            text-decoration: underline;
        }
        
        .password-display {
            background: #f8f9fa;
            border: 2px solid #e9ecef;
            border-radius: 8px;
            padding: 20px;
            margin: 20px 0;
            text-align: center;
        }
        
        .password-text {
            font-family: 'Courier New', monospace;
            font-size: 1.2rem;
            font-weight: bold;
            color: #198754;
            letter-spacing: 2px;
            margin: 10px 0;
        }
        
        .success-icon {
            font-size: 3rem;
            color: #198754;
            margin-bottom: 15px;
        }
        
        .step-indicator {
            display: flex;
            justify-content: center;
            margin-bottom: 25px;
        }
        
        .step {
            display: flex;
            flex-direction: column;
            align-items: center;
            margin: 0 15px;
        }
        
        .step-number {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background: #e0e0e0;
            color: #666;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            margin-bottom: 5px;
        }
        
        .step.active .step-number {
            background: #1a237e;
            color: white;
        }
        
        .step.completed .step-number {
            background: #198754;
            color: white;
        }
        
        .step-text {
            font-size: 0.8rem;
            color: #666;
        }
        
        .step.active .step-text {
            color: #1a237e;
            font-weight: 600;
        }
        
        .recovery-step {
            display: none;
        }
        
        .recovery-step.active {
            display: block;
        }
        
        .alert {
            padding: 12px 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 0.9rem;
        }
        
        .alert-info {
            background: #d1ecf1;
            border: 1px solid #bee5eb;
            color: #0c5460;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <!-- Logo y título -->
        <div class="logo">
            <h1>DINAMO</h1>
            <p>Recuperar Contraseña</p>
        </div>

        <!-- Indicador de pasos -->
        <div class="step-indicator">
            <div class="step active" id="step1">
                <div class="step-number">1</div>
                <div class="step-text">Verificar</div>
            </div>
            <div class="step" id="step2">
                <div class="step-number">2</div>
                <div class="step-text">Contraseña</div>
            </div>
        </div>

        <!-- Paso 1: Verificar usuario -->
        <div class="recovery-step active" id="step1-content">
            <form id="verifyUserForm">
                <div class="form-group">
                    <label for="username" class="form-label">Inserte Usuario</label>
                    <input type="text" class="form-control" id="username" name="username" placeholder="USUARIO" required>
                </div>
                
                <div class="form-group">
                    <label for="email" class="form-label">Correo Electrónico</label>
                    <input type="email" class="form-control" id="email" name="email" placeholder="correo@ejemplo.com" required>
                </div>
                
                <button type="submit" class="btn-primary">
                    <i class="fas fa-key me-2"></i>Recuperar Contraseña
                </button>
            </form>
            
            <div class="links">
                <a href="../index.php">
                    <i class="fas fa-arrow-left me-1"></i>Salir
                </a>
            </div>
        </div>

        <!-- Contraseña recuperada -->
        <div class="recovery-step" id="step2-content">
            <div class="success-icon">
                <i class="fas fa-check-circle"></i>
            </div>
            
            <h4 style="color: #198754; margin-bottom: 20px;">¡Contraseña Recuperada!</h4>
            
            <div class="password-display">
                <label class="form-label">Su contraseña es:</label>
                <div class="password-text" id="recoveredPassword">********</div>
            </div>
            
            <button type="button" class="btn-secondary" onclick="copyPassword()">
                <i class="fas fa-copy me-1"></i>Copiar Contraseña
            </button>
            
            <a href="../index.php" class="btn-primary" style="display: inline-block; text-decoration: none;">
                <i class="fas fa-sign-in-alt me-1"></i>Iniciar Sesión
            </a>
        </div>
    </div>

    <!-- Bootstrap JS y dependencias -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Simulación de base de datos de usuarios
        const users = [
            {
                username: "admin",
                email: "admin@dinamo.com",
                password: "Dinamo2024!"
            },
            {
                username: "usuario1",
                email: "usuario1@dinamo.com", 
                password: "Motor123"
            },
            {
                username: "vendedor",
                email: "vendedor@dinamo.com",
                password: "Venta2024"
            },
            {
                username: "tecnico",
                email: "tecnico@dinamo.com",
                password: "Servicio2024"
            }
        ];

        let currentUser = null;

        // Paso 1: Verificar usuario
        document.getElementById('verifyUserForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const username = document.getElementById('username').value;
            const email = document.getElementById('email').value;
            
            // Buscar usuario en la "base de datos"
            currentUser = users.find(user => 
                user.username.toLowerCase() === username.toLowerCase() && 
                user.email.toLowerCase() === email.toLowerCase()
            );
            
            if (currentUser) {
                // Mostrar contraseña
                document.getElementById('recoveredPassword').textContent = currentUser.password;
                
                // Cambiar al paso 2
                changeStep(2);
            } else {
                alert('Usuario no encontrado. Verifique que el nombre de usuario y correo electrónico sean correctos.');
            }
        });

        // Función para cambiar entre pasos
        function changeStep(stepNumber) {
            // Ocultar todos los pasos
            document.querySelectorAll('.recovery-step').forEach(step => {
                step.classList.remove('active');
            });
            
            // Quitar estados activos/completados de todos los pasos
            document.querySelectorAll('.step').forEach(step => {
                step.classList.remove('active', 'completed');
            });
            
            // Mostrar paso actual
            document.getElementById(`step${stepNumber}-content`).classList.add('active');
            
            // Actualizar indicador de pasos
            for (let i = 1; i <= stepNumber; i++) {
                const stepElement = document.getElementById(`step${i}`);
                if (i === stepNumber) {
                    stepElement.classList.add('active');
                } else {
                    stepElement.classList.add('completed');
                }
            }
        }

        // Función para copiar contraseña al portapapeles
        function copyPassword() {
            const password = document.getElementById('recoveredPassword').textContent;
            navigator.clipboard.writeText(password).then(function() {
                alert('Contraseña copiada al portapapeles');
            }, function(err) {
                console.error('Error al copiar: ', err);
                // Fallback para navegadores antiguos
                const tempInput = document.createElement('input');
                tempInput.value = password;
                document.body.appendChild(tempInput);
                tempInput.select();
                document.execCommand('copy');
                document.body.removeChild(tempInput);
                alert('Contraseña copiada al portapapeles');
            });
        }
    </script>
</body>
</html>