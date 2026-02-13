<?php
session_start();

// Si déjà connecté, rediriger
if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    header('Location: dashboard_admin.php');
    exit;
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $pdo = new PDO("mysql:host=localhost;dbname=galerie_art;charset=utf8mb4", "root", "");
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        
        $pseudo = trim($_POST['pseudo'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirm_password = $_POST['confirm_password'] ?? '';
        
        // Validation
        if (empty($pseudo) || empty($email) || empty($password) || empty($confirm_password)) {
            $error = "Tous les champs sont obligatoires";
        } elseif (strlen($pseudo) < 3) {
            $error = "Le pseudo doit contenir au moins 3 caractères";
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = "Email invalide";
        } elseif (strlen($password) < 6) {
            $error = "Le mot de passe doit contenir au moins 6 caractères";
        } elseif ($password !== $confirm_password) {
            $error = "Les mots de passe ne correspondent pas";
        } else {
            // Vérifier si l'email ou le pseudo existe déjà
            $stmt = $pdo->prepare("SELECT id FROM admin_users WHERE email = ? OR pseudo = ?");
            $stmt->execute([$email, $pseudo]);
            
            if ($stmt->fetch()) {
                $error = "Cet email ou ce pseudo est déjà utilisé";
            } else {
                // Hasher le mot de passe
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                
                // Insérer le nouvel utilisateur
                $stmt = $pdo->prepare("INSERT INTO admin_users (pseudo, email, password) VALUES (?, ?, ?)");
                $stmt->execute([$pseudo, $email, $hashed_password]);
                
                $success = "Inscription réussie ! Redirection vers la connexion...";
                
                // Rediriger après 2 secondes
                header("refresh:2;url=login.php");
            }
        }
    } catch (PDOException $e) {
        $error = "Erreur de connexion à la base de données";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription Admin - Bry_Art</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700;900&family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        :root {
            --primary: #00ff88;
            --secondary: #00d4ff;
            --accent: #ff00ff;
            --dark: #0a0e27;
            --darker: #050811;
            --light: #e0e0e0;
            --error: #ff0050;
            --success: #00ff88;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: var(--darker);
            color: var(--light);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }

        /* Background avec image */
        .bg-image {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: url('votre-image-background.jpg'); /* Remplacez par votre image */
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            z-index: 0;
        }

        .bg-image::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(5, 8, 17, 0.85);
            backdrop-filter: blur(5px);
        }

        .bg-animation {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 1;
        }

        .bg-animation::before {
            content: '';
            position: absolute;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle at 20% 50%, rgba(0, 255, 136, 0.08) 0%, transparent 50%),
                        radial-gradient(circle at 80% 80%, rgba(0, 212, 255, 0.08) 0%, transparent 50%);
            animation: bgMove 20s ease-in-out infinite;
        }

        @keyframes bgMove {
            0%, 100% { transform: translate(0, 0) rotate(0deg); }
            50% { transform: translate(-30px, 30px) rotate(180deg); }
        }

        .grid-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: 
                linear-gradient(rgba(0, 255, 136, 0.03) 1px, transparent 1px),
                linear-gradient(90deg, rgba(0, 255, 136, 0.03) 1px, transparent 1px);
            background-size: 50px 50px;
            z-index: 1;
        }

        .register-container {
            position: relative;
            z-index: 2;
            width: 100%;
            max-width: 1200px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 40px;
            gap: 60px;
        }

        /* Section gauche - Logo Bry_Art */
        .left-section {
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
        }

        .logo-big {
            font-family: 'Orbitron', sans-serif;
            font-size: 5rem;
            font-weight: 900;
            background: linear-gradient(135deg, var(--primary), var(--secondary), var(--accent));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            letter-spacing: 5px;
            margin-bottom: 30px;
            animation: glow 3s ease-in-out infinite;
            text-transform: uppercase;
        }

        @keyframes glow {
            0%, 100% { 
                filter: drop-shadow(0 0 30px rgba(0, 255, 136, 0.6));
                transform: scale(1);
            }
            50% { 
                filter: drop-shadow(0 0 50px rgba(0, 255, 136, 0.9));
                transform: scale(1.02);
            }
        }

        .logo-subtitle {
            font-size: 1.5rem;
            color: var(--secondary);
            font-weight: 300;
            letter-spacing: 3px;
            margin-bottom: 20px;
        }

        .logo-description {
            font-size: 1rem;
            color: rgba(224, 224, 224, 0.6);
            max-width: 400px;
            line-height: 1.8;
        }

        /* Section droite - Formulaire */
        .right-section {
            flex: 1;
            max-width: 500px;
        }

        .register-box {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(0, 255, 136, 0.2);
            border-radius: 25px;
            padding: 50px 40px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.4);
        }

        .register-box h2 {
            font-family: 'Orbitron', sans-serif;
            font-size: 2rem;
            text-align: center;
            margin-bottom: 10px;
            color: var(--primary);
            text-transform: uppercase;
            letter-spacing: 2px;
        }

        .register-box p {
            text-align: center;
            color: rgba(224, 224, 224, 0.7);
            margin-bottom: 35px;
            font-size: 0.95rem;
        }

        .form-group {
            margin-bottom: 25px;
        }

        .form-group label {
            display: block;
            margin-bottom: 10px;
            color: var(--secondary);
            font-weight: 500;
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .form-group input {
            width: 100%;
            padding: 15px 20px;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(0, 255, 136, 0.3);
            border-radius: 12px;
            color: var(--light);
            font-size: 1rem;
            font-family: 'Poppins', sans-serif;
            transition: all 0.3s;
        }

        .form-group input:focus {
            outline: none;
            border-color: var(--primary);
            background: rgba(0, 255, 136, 0.05);
            box-shadow: 0 0 20px rgba(0, 255, 136, 0.2);
        }

        .form-group input::placeholder {
            color: rgba(224, 224, 224, 0.3);
        }

        .error-message {
            background: rgba(255, 0, 80, 0.1);
            border: 1px solid rgba(255, 0, 80, 0.3);
            color: var(--error);
            padding: 15px;
            border-radius: 12px;
            margin-bottom: 25px;
            text-align: center;
            font-size: 0.9rem;
            animation: shake 0.5s;
        }

        .success-message {
            background: rgba(0, 255, 136, 0.1);
            border: 1px solid rgba(0, 255, 136, 0.3);
            color: var(--success);
            padding: 15px;
            border-radius: 12px;
            margin-bottom: 25px;
            text-align: center;
            font-size: 0.9rem;
            animation: slideDown 0.5s;
        }

        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-10px); }
            75% { transform: translateX(10px); }
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .btn-register {
            width: 100%;
            padding: 15px;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            border: none;
            border-radius: 50px;
            color: var(--darker);
            font-size: 1rem;
            font-weight: 700;
            font-family: 'Orbitron', sans-serif;
            text-transform: uppercase;
            letter-spacing: 2px;
            cursor: pointer;
            transition: all 0.3s;
            position: relative;
            overflow: hidden;
        }

        .btn-register::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
            transition: left 0.5s;
        }

        .btn-register:hover::before {
            left: 100%;
        }

        .btn-register:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 40px rgba(0, 255, 136, 0.4);
        }

        .btn-register:active {
            transform: translateY(0);
        }

        .login-link {
            text-align: center;
            margin-top: 25px;
            color: rgba(224, 224, 224, 0.7);
            font-size: 0.9rem;
        }

        .login-link a {
            color: var(--primary);
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s;
        }

        .login-link a:hover {
            color: var(--secondary);
            text-shadow: 0 0 10px rgba(0, 255, 136, 0.5);
        }

        /* Footer text */
        .footer-text {
            position: fixed;
            bottom: 20px;
            left: 50%;
            transform: translateX(-50%);
            z-index: 3;
            text-align: center;
            color: rgba(224, 224, 224, 0.5);
            font-size: 0.85rem;
            letter-spacing: 1px;
            padding: 10px 30px;
            background: rgba(0, 0, 0, 0.3);
            backdrop-filter: blur(10px);
            border-radius: 50px;
            border: 1px solid rgba(0, 255, 136, 0.1);
        }

        /* Responsive */
        @media (max-width: 1024px) {
            .register-container {
                flex-direction: column;
                gap: 40px;
                padding: 30px 20px 100px;
            }

            .left-section {
                order: 1;
            }

            .right-section {
                order: 2;
                width: 100%;
                max-width: 500px;
            }

            .logo-big {
                font-size: 3.5rem;
            }

            .logo-subtitle {
                font-size: 1.2rem;
            }
        }

        @media (max-width: 768px) {
            .logo-big {
                font-size: 2.5rem;
            }

            .logo-subtitle {
                font-size: 1rem;
            }

            .register-box {
                padding: 40px 30px;
            }

            .register-box h2 {
                font-size: 1.5rem;
            }

            .footer-text {
                font-size: 0.75rem;
                padding: 8px 20px;
                bottom: 10px;
            }
        }

        /* Particules décoratives */
        .particle {
            position: fixed;
            width: 3px;
            height: 3px;
            background: var(--primary);
            border-radius: 50%;
            pointer-events: none;
            animation: float 15s infinite;
            opacity: 0.4;
            z-index: 1;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0) translateX(0); }
            25% { transform: translateY(-100px) translateX(50px); }
            50% { transform: translateY(-200px) translateX(-50px); }
            75% { transform: translateY(-100px) translateX(100px); }
        }
    </style>
</head>
<body>

    <!-- Background avec image -->
    <div class="bg-image"></div>
    <div class="bg-animation"></div>
    <div class="grid-overlay"></div>

    <!-- Particules décoratives -->
    <div class="particle" style="top: 10%; left: 20%; animation-delay: 0s;"></div>
    <div class="particle" style="top: 40%; left: 80%; animation-delay: 2s;"></div>
    <div class="particle" style="top: 70%; left: 30%; animation-delay: 4s;"></div>
    <div class="particle" style="top: 20%; left: 70%; animation-delay: 1s;"></div>
    <div class="particle" style="top: 80%; left: 60%; animation-delay: 3s;"></div>

    <!-- Container principal -->
    <div class="register-container">
        
        <!-- Section gauche - Logo -->
        <div class="left-section">
            <div class="logo-big">Bry_Art</div>
            <div class="logo-subtitle">Galerie d'Art Moderne</div>
            <p class="logo-description">
                Rejoignez notre plateforme de gestion artistique et administrez votre galerie avec élégance et performance.
            </p>
        </div>

        <!-- Section droite - Formulaire -->
        <div class="right-section">
            <div class="register-box">
                <h2>Inscription</h2>
                <p>Créez votre compte administrateur</p>

                <?php if ($error): ?>
                    <div class="error-message">
                        ⚠️ <?= htmlspecialchars($error) ?>
                    </div>
                <?php endif; ?>

                <?php if ($success): ?>
                    <div class="success-message">
                        ✓ <?= htmlspecialchars($success) ?>
                    </div>
                <?php endif; ?>

                <form method="POST" action="">
                    <div class="form-group">
                        <label for="pseudo">Pseudo </label>
                        <input 
                            type="text" 
                            id="pseudo" 
                            name="pseudo" 
                            placeholder="Votre nom d'utilisateur" 
                            required
                            minlength="3"
                            value="<?= htmlspecialchars($_POST['pseudo'] ?? '') ?>"
                        >
                    </div>

                    <div class="form-group">
                        <label for="email">Email</label>
                        <input 
                            type="email" 
                            id="email" 
                            name="email" 
                            placeholder="votre@email.com" 
                            required
                            value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
                        >
                    </div>

                    <div class="form-group">
                        <label for="password">Mot de passe</label>
                        <input 
                            type="password" 
                            id="password" 
                            name="password" 
                            placeholder="••••••••" 
                            required
                            minlength="6"
                        >
                    </div>

                    <div class="form-group">
                        <label for="confirm_password">Confirmer le mot de passe</label>
                        <input 
                            type="password" 
                            id="confirm_password" 
                            name="confirm_password" 
                            placeholder="••••••••" 
                            required
                            minlength="6"
                        >
                    </div>

                    <button type="submit" class="btn-register">
                        S'inscrire
                    </button>

                    <div class="login-link">
                        Déjà un compte ? <a href="login.php">Se connecter</a>
                    </div>
                </form>
            </div>
        </div>

    </div>

    <!-- Footer text -->
    <div class="footer-text">
        Inscrivez-vous en tant qu'Administrateur
    </div>

</body>
</html>