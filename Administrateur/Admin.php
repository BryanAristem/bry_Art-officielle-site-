<?php
session_start();

// === Vérification de la session ===
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

// === Connexion BDD ===
try {
    $pdo = new PDO("mysql:host=localhost;dbname=galerie_art;charset=utf8mb4", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
}

// === Récupération des infos utilisateur ===
$user_id = $_SESSION['user_id'] ?? 0;
$stmt = $pdo->prepare("SELECT pseudo, email FROM admin_users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    session_destroy();
    header('Location: login.php');
    exit;
}

// === Statistiques ===
$total_oeuvres = $pdo->query("SELECT COUNT(*) FROM oeuvres")->fetchColumn();
$total_bio = $pdo->query("SELECT COUNT(*) FROM biographie")->fetchColumn();
$total_messages = $pdo->query("SELECT COUNT(*) FROM messages")->fetchColumn();

// Initiales de l'utilisateur
$initials = strtoupper(substr($user['pseudo'], 0, 1));
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Bry_Art</title>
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
            --glow: rgba(0, 255, 136, 0.4);
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: var(--darker);
            color: var(--light);
            min-height: 100vh;
            overflow-x: hidden;
            position: relative;
        }

        /* Background animé */
        .bg-animation {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 0;
            overflow: hidden;
        }

        .bg-animation::before {
            content: '';
            position: absolute;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle at 20% 50%, rgba(0, 255, 136, 0.1) 0%, transparent 50%),
                        radial-gradient(circle at 80% 80%, rgba(0, 212, 255, 0.1) 0%, transparent 50%),
                        radial-gradient(circle at 40% 20%, rgba(255, 0, 255, 0.08) 0%, transparent 50%);
            animation: bgMove 20s ease-in-out infinite;
        }

        @keyframes bgMove {
            0%, 100% { transform: translate(0, 0) rotate(0deg); }
            50% { transform: translate(-50px, 50px) rotate(180deg); }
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
            z-index: 0;
            pointer-events: none;
        }

        /* Top Navigation */
        .top-nav {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            background: rgba(5, 8, 17, 0.8);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(0, 255, 136, 0.2);
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            z-index: 1000;
        }

        /* Logo Bry_Art */
        .logo {
            font-family: 'Orbitron', sans-serif;
            font-size: 1.8rem;
            font-weight: 900;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            letter-spacing: 2px;
            cursor: pointer;
            transition: all 0.3s;
        }

        .logo:hover {
            filter: drop-shadow(0 0 20px var(--glow));
        }

        /* User Menu */
        .user-menu {
            position: relative;
        }

        .user-btn {
            display: flex;
            align-items: center;
            gap: 12px;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(0, 255, 136, 0.3);
            padding: 10px 18px;
            border-radius: 50px;
            cursor: pointer;
            transition: all 0.3s;
        }

        .user-btn:hover {
            background: rgba(0, 255, 136, 0.1);
            border-color: var(--primary);
            box-shadow: 0 5px 25px rgba(0, 255, 136, 0.3);
        }

        .user-avatar {
            width: 35px;
            height: 35px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Orbitron', sans-serif;
            font-weight: 700;
            font-size: 0.9rem;
            color: var(--darker);
        }

        .user-info {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
        }

        .user-info .name {
            font-weight: 600;
            font-size: 0.95rem;
            color: var(--light);
        }

        .user-info .status {
            font-size: 0.75rem;
            color: var(--primary);
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .user-info .status::before {
            content: '';
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: var(--primary);
            animation: pulse 2s ease-in-out infinite;
        }

        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.3; }
        }

        .user-arrow {
            color: var(--primary);
            transition: transform 0.3s;
            font-size: 0.8rem;
        }

        .user-btn.active .user-arrow {
            transform: rotate(180deg);
        }

        /* Dropdown Menu */
        .dropdown {
            position: absolute;
            top: calc(100% + 10px);
            right: 0;
            background: rgba(10, 14, 39, 0.95);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(0, 255, 136, 0.3);
            border-radius: 15px;
            min-width: 250px;
            opacity: 0;
            visibility: hidden;
            transform: translateY(-10px);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.5);
        }

        .dropdown.active {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }

        .dropdown-header {
            padding: 20px;
            border-bottom: 1px solid rgba(0, 255, 136, 0.2);
        }

        .dropdown-header h3 {
            font-family: 'Orbitron', sans-serif;
            font-size: 1rem;
            color: var(--primary);
            margin-bottom: 5px;
        }

        .dropdown-header p {
            font-size: 0.85rem;
            color: rgba(224, 224, 224, 0.7);
        }

        .dropdown-menu {
            padding: 10px;
        }

        .dropdown-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 15px;
            color: var(--light);
            text-decoration: none;
            border-radius: 10px;
            transition: all 0.3s;
            font-size: 0.95rem;
        }

        .dropdown-item:hover {
            background: rgba(0, 255, 136, 0.1);
            color: var(--primary);
            padding-left: 20px;
        }

        .dropdown-item.logout {
            color: #ff0050;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            margin-top: 5px;
        }

        .dropdown-item.logout:hover {
            background: rgba(255, 0, 80, 0.1);
            color: #ff0050;
        }

        /* Container principal */
        .container {
            position: relative;
            z-index: 1;
            max-width: 1400px;
            margin: 0 auto;
            padding: 120px 20px 40px;
        }

        /* Header */
        .header {
            text-align: center;
            margin-bottom: 60px;
            position: relative;
        }

        .header h1 {
            font-family: 'Orbitron', sans-serif;
            font-size: 4rem;
            font-weight: 900;
            background: linear-gradient(135deg, var(--primary), var(--secondary), var(--accent));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            text-transform: uppercase;
            letter-spacing: 4px;
            margin-bottom: 10px;
            animation: glow 3s ease-in-out infinite;
            position: relative;
        }

        @keyframes glow {
            0%, 100% { filter: drop-shadow(0 0 20px var(--glow)); }
            50% { filter: drop-shadow(0 0 40px var(--glow)); }
        }

        .header p {
            font-size: 1.1rem;
            color: var(--secondary);
            font-weight: 300;
            letter-spacing: 2px;
        }

        /* Statistiques */
        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
            margin-bottom: 60px;
        }

        .stat-card {
            background: rgba(255, 255, 255, 0.03);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(0, 255, 136, 0.2);
            border-radius: 20px;
            padding: 30px;
            position: relative;
            overflow: hidden;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(0, 255, 136, 0.1) 0%, transparent 70%);
            opacity: 0;
            transition: opacity 0.4s;
        }

        .stat-card:hover::before {
            opacity: 1;
            animation: rotate 3s linear infinite;
        }

        @keyframes rotate {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }

        .stat-card:hover {
            transform: translateY(-10px);
            border-color: var(--primary);
            box-shadow: 0 20px 60px rgba(0, 255, 136, 0.3);
        }

        .stat-content {
            position: relative;
            z-index: 1;
        }

        .stat-card h3 {
            font-family: 'Orbitron', sans-serif;
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 2px;
            color: var(--secondary);
            margin-bottom: 15px;
        }

        .stat-card .number {
            font-family: 'Orbitron', sans-serif;
            font-size: 3.5rem;
            font-weight: 900;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            line-height: 1;
        }

        .stat-card .icon {
            position: absolute;
            top: 20px;
            right: 20px;
            font-size: 2rem;
            opacity: 0.2;
        }

        /* Menu Grid */
        .menu {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
        }

        .menu-card {
            background: rgba(255, 255, 255, 0.03);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(0, 255, 136, 0.15);
            border-radius: 25px;
            padding: 40px 30px;
            position: relative;
            overflow: hidden;
            transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
            cursor: pointer;
        }

        .menu-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(0, 255, 136, 0.1), transparent);
            transition: left 0.5s;
        }

        .menu-card:hover::before {
            left: 100%;
        }

        .menu-card:hover {
            transform: translateY(-15px) scale(1.02);
            border-color: var(--primary);
            box-shadow: 0 25px 70px rgba(0, 255, 136, 0.4);
        }

        .menu-card-content {
            position: relative;
            z-index: 1;
        }

        .menu-card h2 {
            font-family: 'Orbitron', sans-serif;
            font-size: 1.8rem;
            margin-bottom: 15px;
            color: var(--primary);
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .menu-card p {
            font-size: 1rem;
            color: rgba(224, 224, 224, 0.8);
            margin-bottom: 25px;
            line-height: 1.6;
            font-weight: 300;
        }

        .menu-card a {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: var(--darker);
            padding: 12px 30px;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 600;
            font-family: 'Orbitron', sans-serif;
            text-transform: uppercase;
            font-size: 0.9rem;
            letter-spacing: 1px;
            transition: all 0.3s;
            position: relative;
            overflow: hidden;
        }

        .menu-card a::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
            transition: left 0.5s;
        }

        .menu-card a:hover::before {
            left: 100%;
        }

        .menu-card a:hover {
            transform: translateX(5px);
            box-shadow: 0 10px 30px rgba(0, 255, 136, 0.5);
        }

        .menu-card a::after {
            content: '→';
            margin-left: 5px;
            transition: transform 0.3s;
        }

        .menu-card a:hover::after {
            transform: translateX(5px);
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
            opacity: 0.3;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0) translateX(0); }
            25% { transform: translateY(-100px) translateX(50px); }
            50% { transform: translateY(-200px) translateX(-50px); }
            75% { transform: translateY(-100px) translateX(100px); }
        }

        /* Responsive */
        @media (max-width: 768px) {
            .top-nav {
                padding: 12px 15px;
            }

            .logo {
                font-size: 1.3rem;
            }

            .user-info {
                display: none;
            }

            .dropdown {
                right: -10px;
                min-width: 200px;
            }

            .container {
                padding-top: 100px;
            }

            .header h1 {
                font-size: 2.5rem;
                letter-spacing: 2px;
            }

            .header p {
                font-size: 0.9rem;
            }

            .stats {
                grid-template-columns: 1fr;
                gap: 20px;
            }

            .stat-card .number {
                font-size: 2.5rem;
            }

            .menu {
                grid-template-columns: 1fr;
                gap: 20px;
            }

            .menu-card {
                padding: 30px 20px;
            }
        }

        /* Animation au chargement */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .stat-card, .menu-card {
            animation: fadeInUp 0.6s ease-out backwards;
        }

        .stat-card:nth-child(1) { animation-delay: 0.1s; }
        .stat-card:nth-child(2) { animation-delay: 0.2s; }
        .stat-card:nth-child(3) { animation-delay: 0.3s; }

        .menu-card:nth-child(1) { animation-delay: 0.4s; }
        .menu-card:nth-child(2) { animation-delay: 0.5s; }
        .menu-card:nth-child(3) { animation-delay: 0.6s; }
        .menu-card:nth-child(4) { animation-delay: 0.7s; }
    </style>
</head>
<body>

    <!-- Background animé -->
    <div class="bg-animation"></div>
    <div class="grid-overlay"></div>

    <!-- Particules décoratives -->
    <div class="particle" style="top: 10%; left: 20%; animation-delay: 0s;"></div>
    <div class="particle" style="top: 40%; left: 80%; animation-delay: 2s;"></div>
    <div class="particle" style="top: 70%; left: 30%; animation-delay: 4s;"></div>
    <div class="particle" style="top: 20%; left: 70%; animation-delay: 1s;"></div>
    <div class="particle" style="top: 80%; left: 60%; animation-delay: 3s;"></div>

    <!-- Top Navigation -->
    <nav class="top-nav">
        <div class="logo">Bry_Art</div>
        
        <div class="user-menu">
            <div class="user-btn" onclick="toggleDropdown()">
                <div class="user-avatar"><?= $initials ?></div>
                <div class="user-info">
                    <span class="name"><?= htmlspecialchars($user['pseudo']) ?></span>
                    <span class="status">Connecté</span>
                </div>
                <span class="user-arrow">▼</span>
            </div>
            
            <div class="dropdown" id="userDropdown">
                <div class="dropdown-header">
                    <h3><?= htmlspecialchars($user['pseudo']) ?></h3>
                    <p><?= htmlspecialchars($user['email']) ?></p>
                </div>
                <div class="dropdown-menu">
                    <a href="profile.php" class="dropdown-item">
                        <span>👤</span>
                        <span>Mon Profil</span>
                    </a>
                    <a href="settings.php" class="dropdown-item">
                        <span>⚙️</span>
                        <span>Paramètres</span>
                    </a>
                    <a href="logout.php" class="dropdown-item logout">
                        <span>🚪</span>
                        <span>Déconnexion</span>
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Container principal -->
    <div class="container">
        
        <!-- Header -->
        <div class="header">
            <h1>Dashboard </h1>
            <p>Galerie d'Art • Système de Gestion</p>
        </div>

        <!-- Statistiques -->
        <div class="stats">
            <div class="stat-card">
                <div class="stat-content">
                    <h3>Œuvres</h3>
                    <div class="number"><?= $total_oeuvres ?></div>
                </div>
                <div class="icon">🎨</div>
            </div>
            <div class="stat-card">
                <div class="stat-content">
                    <h3>Sections Bio</h3>
                    <div class="number"><?= $total_bio ?></div>
                </div>
                <div class="icon">📝</div>
            </div>
            <div class="stat-card">
                <div class="stat-content">
                    <h3>Messages</h3>
                    <div class="number"><?= $total_messages ?></div>
                </div>
                <div class="icon">💬</div>
            </div>
        </div>

        <!-- Menu -->
        <div class="menu">
            <div class="menu-card">
                <div class="menu-card-content">
                    <h2>Œuvres</h2>
                    <p>Gérer l'ensemble de votre collection artistique. Ajouter, modifier ou supprimer des œuvres.</p>
                    <a href="Dash.php">Accéder</a>
                </div>
            </div>

            <div class="menu-card">
                <div class="menu-card-content">
                    <h2>Biographie</h2>
                    <p>Éditez et personnalisez le contenu de votre page biographique professionnelle.</p>
                    <a href="viewbio.php">Accéder</a>
                </div>
            </div>

            <div class="menu-card">
                <div class="menu-card-content">
                    <h2>À Propos</h2>
                    <p>Mettez à jour les informations et le contenu de la page "À propos".</p>
                    <a href="admin_propos.php">Accéder</a>
                </div>
            </div>

            <div class="menu-card">
                <div class="menu-card-content">
                    <h2>Messages</h2>
                    <p>Consultez et répondez aux messages et demandes de vos visiteurs.</p>
                    <a href="mess.php">Accéder</a>
                </div>
            </div>
        </div>

    </div>

    <script>
        // Toggle dropdown menu
        function toggleDropdown() {
            const dropdown = document.getElementById('userDropdown');
            const userBtn = document.querySelector('.user-btn');
            
            dropdown.classList.toggle('active');
            userBtn.classList.toggle('active');
        }

        // Fermer le dropdown si on clique ailleurs
        document.addEventListener('click', function(event) {
            const userMenu = document.querySelector('.user-menu');
            const dropdown = document.getElementById('userDropdown');
            const userBtn = document.querySelector('.user-btn');
            
            if (!userMenu.contains(event.target)) {
                dropdown.classList.remove('active');
                userBtn.classList.remove('active');
            }
        });

        // Animation au scroll
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        }, observerOptions);

        document.querySelectorAll('.stat-card, .menu-card').forEach(card => {
            observer.observe(card);
        });

        // Effet de parallaxe léger au mouvement de la souris
        document.addEventListener('mousemove', (e) => {
            const cards = document.querySelectorAll('.menu-card, .stat-card');
            const x = e.clientX / window.innerWidth - 0.5;
            const y = e.clientY / window.innerHeight - 0.5;

            cards.forEach((card, index) => {
                const speed = (index + 1) * 0.5;
                card.style.transform = `translate(${x * speed}px, ${y * speed}px)`;
            });
        });
    </script>

</body>
</html>