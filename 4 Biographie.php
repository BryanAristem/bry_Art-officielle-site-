<?php
// Connexion BDD
try {
    $pdo = new PDO("mysql:host=localhost;dbname=galerie_art;charset=utf8mb4", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erreur : " . $e->getMessage());
}

// Récupérer toutes les sections
$stmt = $pdo->query("SELECT * FROM biographie ORDER BY ordre");
$sections = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Biographie - Bry_Art</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700;900&family=Syne:wght@400;600;700;800&display=swap">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --primary-green: #4bfa34;
            --secondary-green: #2d9e1f;
            --accent-light: #90ff7e;
            --accent-pale: #ccf7ce;
            --dark-bg: #0a0a0a;
            --dark-green: #0d2818;
        }

        body {
            font-family: 'Syne', sans-serif;
            background: var(--dark-bg);
            color: #ffffff;
            overflow-x: hidden;
            min-height: 100vh;
        }

        /* Enhanced Background with Multiple Layers */
        .bg-container {
            position: fixed;
            inset: 0;
            z-index: 0;
            overflow: hidden;
        }

        .bg-image {
            position: absolute;
            inset: 0;
            background: url('image/Logo_version_Finalversion01.jpg') no-repeat center center/cover;
            filter: blur(12px) brightness(0.25);
        }

        .bg-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, rgba(0, 64, 32, 0.9), rgba(0, 40, 20, 0.95));
        }

        /* Animated mesh gradients */
        .mesh-gradient {
            position: absolute;
            border-radius: 50%;
            filter: blur(100px);
            animation: meshFloat 20s ease-in-out infinite;
            opacity: 0.3;
        }

        .mesh-1 {
            width: 600px;
            height: 600px;
            background: radial-gradient(circle, rgba(75, 250, 52, 0.4), transparent);
            top: -10%;
            right: 10%;
            animation-delay: 0s;
        }

        .mesh-2 {
            width: 500px;
            height: 500px;
            background: radial-gradient(circle, rgba(144, 255, 126, 0.3), transparent);
            bottom: 20%;
            left: 5%;
            animation-delay: 7s;
        }

        .mesh-3 {
            width: 400px;
            height: 400px;
            background: radial-gradient(circle, rgba(45, 158, 31, 0.35), transparent);
            top: 50%;
            left: 30%;
            animation-delay: 14s;
        }

        @keyframes meshFloat {
            0%, 100% {
                transform: translate(0, 0) scale(1);
            }
            33% {
                transform: translate(80px, -60px) scale(1.15);
            }
            66% {
                transform: translate(-60px, 80px) scale(0.9);
            }
        }

        /* Floating logo particles */
        .particle {
            position: absolute;
            width: 80px;
            height: 80px;
            background: url('image/Logo_version_Finalversion01.jpg') no-repeat center center/cover;
            border-radius: 15px;
            opacity: 0.08;
            animation: particleFloat 12s ease-in-out infinite;
            border: 1px solid rgba(75, 250, 52, 0.1);
        }

        @keyframes particleFloat {
            0%, 100% {
                transform: translate(0, 0) rotate(0deg);
                opacity: 0.08;
            }
            50% {
                transform: translate(40px, -50px) rotate(180deg);
                opacity: 0.15;
            }
        }

        /* Noise texture */
        body::after {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 400 400' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='noiseFilter'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='1.5' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23noiseFilter)' opacity='0.05'/%3E%3C/svg%3E");
            pointer-events: none;
            z-index: 100;
            mix-blend-mode: overlay;
        }

        /* Progress Bar */
        .progress-bar {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: rgba(10, 10, 10, 0.5);
            z-index: 150;
            backdrop-filter: blur(10px);
        }

        .progress-fill {
            height: 100%;
            background: linear-gradient(90deg, var(--primary-green), var(--accent-light));
            width: 0%;
            transition: width 0.2s ease;
            box-shadow: 0 0 20px rgba(75, 250, 52, 0.6);
        }

        /* Main Content */
        .main-content {
            position: relative;
            z-index: 10;
            min-height: 100vh;
            padding: 120px 5% 140px;
        }

        /* Hero Section */
        .hero-section {
            text-align: center;
            margin-bottom: 80px;
            animation: fadeSlideDown 1s ease;
        }

        @keyframes fadeSlideDown {
            from {
                opacity: 0;
                transform: translateY(-30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .page-label {
            display: inline-block;
            padding: 10px 24px;
            background: rgba(75, 250, 52, 0.1);
            border: 1px solid rgba(75, 250, 52, 0.3);
            border-radius: 40px;
            color: var(--primary-green);
            font-size: 0.85rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 3px;
            margin-bottom: 25px;
        }

        .page-title {
            font-family: 'Playfair Display', serif;
            font-size: clamp(3rem, 8vw, 6rem);
            font-weight: 900;
            background: linear-gradient(135deg, #ffffff, var(--accent-pale), var(--primary-green));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 20px;
            line-height: 1.1;
        }

        .page-subtitle {
            font-size: clamp(1.1rem, 2vw, 1.3rem);
            color: #b8e6ba;
            font-weight: 400;
            letter-spacing: 0.5px;
            max-width: 700px;
            margin: 0 auto;
        }

        /* Timeline Container */
        .timeline-container {
            max-width: 1300px;
            margin: 0 auto;
            position: relative;
        }

        /* Timeline Line - Vertical connector */
        .timeline-container::before {
            content: '';
            position: absolute;
            left: 50%;
            top: 0;
            bottom: 0;
            width: 2px;
            background: linear-gradient(180deg, 
                transparent,
                rgba(75, 250, 52, 0.3) 10%,
                rgba(75, 250, 52, 0.3) 90%,
                transparent
            );
            transform: translateX(-50%);
        }

        /* Bio Card */
        .bio-card {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 60px;
            margin-bottom: 100px;
            opacity: 0;
            transform: translateY(60px);
            transition: all 1s cubic-bezier(0.34, 1.56, 0.64, 1);
            position: relative;
        }

        .bio-card.visible {
            opacity: 1;
            transform: translateY(0);
        }

        /* Alternate layout */
        .bio-card:nth-child(odd) .card-content {
            order: 1;
            text-align: right;
        }

        .bio-card:nth-child(odd) .card-image {
            order: 2;
        }

        .bio-card:nth-child(even) .card-content {
            order: 2;
            text-align: left;
        }

        .bio-card:nth-child(even) .card-image {
            order: 1;
        }

        /* Timeline Dot */
        .bio-card::before {
            content: '';
            position: absolute;
            left: 50%;
            top: 100px;
            transform: translateX(-50%);
            width: 20px;
            height: 20px;
            background: var(--primary-green);
            border-radius: 50%;
            border: 4px solid var(--dark-bg);
            box-shadow: 0 0 0 4px rgba(75, 250, 52, 0.2),
                        0 0 30px rgba(75, 250, 52, 0.5);
            z-index: 10;
            transition: all 0.5s ease;
        }

        .bio-card.visible::before {
            animation: pulse 2s ease infinite;
        }

        @keyframes pulse {
            0%, 100% {
                box-shadow: 0 0 0 4px rgba(75, 250, 52, 0.2),
                            0 0 30px rgba(75, 250, 52, 0.5);
            }
            50% {
                box-shadow: 0 0 0 8px rgba(75, 250, 52, 0.1),
                            0 0 50px rgba(75, 250, 52, 0.8);
            }
        }

        /* Card Image */
        .card-image {
            position: relative;
        }

        .card-image::before {
            content: '';
            position: absolute;
            inset: -15px;
            background: linear-gradient(135deg, 
                rgba(75, 250, 52, 0.2), 
                rgba(144, 255, 126, 0.15)
            );
            border-radius: 35px;
            z-index: -1;
            filter: blur(25px);
            opacity: 0;
            transition: opacity 0.5s ease;
        }

        .bio-card:hover .card-image::before {
            opacity: 1;
        }

        .card-image img {
            width: 100%;
            height: 500px;
            object-fit: cover;
            border-radius: 25px;
            border: 1px solid rgba(75, 250, 52, 0.2);
            box-shadow: 0 30px 80px rgba(0, 0, 0, 0.6);
            transition: all 0.5s cubic-bezier(0.34, 1.56, 0.64, 1);
        }

        .bio-card:hover .card-image img {
            transform: translateY(-10px) scale(1.02);
            border-color: rgba(75, 250, 52, 0.4);
            box-shadow: 0 40px 100px rgba(0, 0, 0, 0.7),
                        0 0 60px rgba(75, 250, 52, 0.2);
        }

        /* Card Content */
        .card-content {
            display: flex;
            flex-direction: column;
            justify-content: center;
            position: relative;
        }

        .card-number {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 70px;
            height: 70px;
            background: linear-gradient(135deg, var(--primary-green), var(--secondary-green));
            border-radius: 50%;
            font-family: 'Playfair Display', serif;
            font-weight: 900;
            font-size: 1.8rem;
            color: #000;
            margin-bottom: 25px;
            box-shadow: 0 15px 40px rgba(75, 250, 52, 0.4);
            position: relative;
            transition: all 0.4s ease;
        }

        .bio-card:nth-child(odd) .card-number {
            margin-left: auto;
        }

        .bio-card:hover .card-number {
            transform: rotate(360deg) scale(1.1);
        }

        .card-number::before {
            content: '';
            position: absolute;
            inset: -8px;
            border: 2px solid var(--primary-green);
            border-radius: 50%;
            opacity: 0;
            animation: ripple 2s ease infinite;
        }

        @keyframes ripple {
            0% {
                transform: scale(1);
                opacity: 0.6;
            }
            100% {
                transform: scale(1.5);
                opacity: 0;
            }
        }

        .card-title {
            font-family: 'Playfair Display', serif;
            font-size: clamp(2rem, 4vw, 3rem);
            font-weight: 700;
            color: #ffffff;
            margin-bottom: 20px;
            line-height: 1.2;
            transition: color 0.3s ease;
        }

        .bio-card:hover .card-title {
            color: var(--primary-green);
        }

        .card-text {
            font-size: 1.1rem;
            line-height: 1.9;
            color: #b8e6ba;
            font-weight: 400;
        }

        .card-text p {
            margin-bottom: 18px;
        }

        .card-text ul {
            list-style: none;
            padding: 0;
            margin-top: 20px;
        }

        .card-text ul li {
            position: relative;
            padding-left: 35px;
            margin-bottom: 12px;
            transition: all 0.3s ease;
        }

        .card-text ul li:hover {
            color: var(--accent-pale);
            transform: translateX(5px);
        }

        .card-text ul li::before {
            content: '→';
            position: absolute;
            left: 0;
            color: var(--primary-green);
            font-weight: 700;
            font-size: 1.3rem;
            transition: transform 0.3s ease;
        }

        .card-text ul li:hover::before {
            transform: translateX(5px);
        }

        /* Navigation Controls */
        .nav-controls {
            position: fixed;
            bottom: 140px;
            right: 40px;
            display: flex;
            flex-direction: column;
            gap: 12px;
            z-index: 120;
        }

        .nav-btn {
            width: 60px;
            height: 60px;
            background: rgba(10, 10, 10, 0.9);
            backdrop-filter: blur(20px);
            border: 2px solid rgba(75, 250, 52, 0.3);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
            color: var(--primary-green);
            font-size: 1.5rem;
            font-weight: 700;
        }

        .nav-btn:hover {
            background: rgba(75, 250, 52, 0.15);
            border-color: var(--primary-green);
            transform: scale(1.15) rotate(90deg);
            box-shadow: 0 10px 30px rgba(75, 250, 52, 0.3);
        }

        .nav-btn:active {
            transform: scale(0.9);
        }

        /* Navigation Bar */
        .nav-bar {
            position: fixed;
            bottom: 40px;
            left: 50%;
            transform: translateX(-50%);
            background: rgba(10, 10, 10, 0.9);
            backdrop-filter: blur(20px);
            padding: 20px 40px;
            border-radius: 50px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.6);
            border: 1px solid rgba(75, 250, 52, 0.2);
            z-index: 1000;
            display: flex;
            gap: 30px;
            transition: all 0.3s ease;
        }

        .nav-bar:hover {
            transform: translateX(-50%) translateY(-5px);
            box-shadow: 0 25px 70px rgba(0, 0, 0, 0.7);
            border-color: rgba(75, 250, 52, 0.4);
        }

        .nav-bar a {
            color: var(--accent-pale);
            text-decoration: none;
            font-weight: 600;
            font-size: 0.95rem;
            position: relative;
            transition: all 0.3s ease;
            padding: 5px 0;
        }

        .nav-bar a::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 50%;
            transform: translateX(-50%);
            width: 0;
            height: 2px;
            background: linear-gradient(90deg, var(--primary-green), var(--secondary-green));
            transition: width 0.3s ease;
        }

        .nav-bar a:hover {
            color: var(--primary-green);
        }

        .nav-bar a:hover::after {
            width: 100%;
        }

        .nav-bar a.active {
            color: var(--primary-green);
        }

        .nav-bar a.active::after {
            width: 100%;
        }

        /* Responsive */
        @media (max-width: 1024px) {
            .timeline-container::before {
                left: 30px;
            }

            .bio-card {
                grid-template-columns: 1fr;
                gap: 40px;
                padding-left: 80px;
            }

            .bio-card::before {
                left: 30px;
                top: 50px;
            }

            .bio-card:nth-child(odd) .card-content,
            .bio-card:nth-child(even) .card-content {
                order: 2;
                text-align: left;
            }

            .bio-card:nth-child(odd) .card-image,
            .bio-card:nth-child(even) .card-image {
                order: 1;
            }

            .bio-card:nth-child(odd) .card-number {
                margin-left: 0;
            }
        }

        @media (max-width: 768px) {
            .main-content {
                padding: 100px 5% 140px;
            }

            .hero-section {
                margin-bottom: 60px;
            }

            .bio-card {
                margin-bottom: 70px;
                padding-left: 0;
            }

            .timeline-container::before {
                display: none;
            }

            .bio-card::before {
                display: none;
            }

            .card-image img {
                height: 400px;
            }

            .card-number {
                width: 60px;
                height: 60px;
                font-size: 1.5rem;
            }

            .nav-controls {
                bottom: 120px;
                right: 20px;
            }

            .nav-btn {
                width: 50px;
                height: 50px;
                font-size: 1.3rem;
            }

            .nav-bar {
                bottom: 20px;
                padding: 15px 25px;
                gap: 20px;
                flex-wrap: wrap;
                justify-content: center;
            }

            .nav-bar a {
                font-size: 0.85rem;
            }
        }

        @media (max-width: 640px) {
            .main-content {
                padding: 80px 5% 140px;
            }

            .bio-card {
                margin-bottom: 60px;
            }

            .card-image img {
                height: 320px;
            }

            .card-text {
                font-size: 1rem;
            }

            .nav-controls {
                display: none;
            }

            .nav-bar {
                width: 90%;
                padding: 15px 20px;
                gap: 12px;
            }

            .nav-bar a {
                font-size: 0.8rem;
            }
        }
    </style>
</head>
<body>
    <!-- Enhanced Background -->
    <div class="bg-container">
        <div class="bg-image"></div>
        <div class="bg-overlay"></div>
        <div class="mesh-gradient mesh-1"></div>
        <div class="mesh-gradient mesh-2"></div>
        <div class="mesh-gradient mesh-3"></div>
    </div>

    <!-- Progress Bar -->
    <div class="progress-bar">
        <div class="progress-fill" id="progressFill"></div>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Hero Section -->
        <div class="hero-section">
            <span class="page-label">Mon Histoire</span>
            <h1 class="page-title">Mon Parcours Artistique</h1>
            <p class="page-subtitle">
                Découvrez les moments clés qui ont façonné mon parcours et ma passion pour l'art
            </p>
        </div>

        <!-- Timeline -->
        <div class="timeline-container">
            <?php foreach ($sections as $index => $s): ?>
                <div class="bio-card" data-index="<?= $index ?>">
                    <div class="card-image">
                        <img src="<?= htmlspecialchars($s['image_path']) ?>" 
                             alt="<?= htmlspecialchars($s['titre']) ?>"
                             loading="lazy">
                    </div>
                    <div class="card-content">
                        <div class="card-number"><?= str_pad($index + 1, 2, '0', STR_PAD_LEFT) ?></div>
                        <h2 class="card-title"><?= htmlspecialchars($s['titre']) ?></h2>
                        <div class="card-text">
                            <?= $s['contenu'] ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Navigation Controls -->
    <div class="nav-controls">
        <div class="nav-btn" id="scrollTop" title="Haut de page">↑</div>
        <div class="nav-btn" id="scrollDown" title="Bas de page">↓</div>
    </div>

    <!-- Navigation Bar -->
    <nav class="nav-bar">
        <a href="Acceuil.html">Accueil</a>
        <a href="4 Biographie.php">Bio</a>
        <a href="3 oeuvres.php">Galerie</a>
        <a href="Propos.html">À propos</a>
        <a href="6 Contact et lien.html">Contact</a>
        <a href="FAQ&Mess.php">FAQ et Messages</a>
    </nav>


    <script>
        // Create floating logo particles
        function createParticles() {
            const bgContainer = document.querySelector('.bg-container');
            const particleCount = 12;

            for (let i = 0; i < particleCount; i++) {
                const particle = document.createElement('div');
                particle.classList.add('particle');
                particle.style.left = `${Math.random() * 100}%`;
                particle.style.top = `${Math.random() * 100}%`;
                particle.style.animationDelay = `${Math.random() * 12}s`;
                particle.style.animationDuration = `${12 + Math.random() * 6}s`;
                bgContainer.appendChild(particle);
            }
        }

        createParticles();

        // Intersection Observer for card animations
        const observerOptions = {
            threshold: 0.15,
            rootMargin: '0px 0px -80px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                }
            });
        }, observerOptions);

        document.querySelectorAll('.bio-card').forEach(card => {
            observer.observe(card);
        });

        // Progress bar
        function updateProgressBar() {
            const windowHeight = window.innerHeight;
            const documentHeight = document.documentElement.scrollHeight;
            const scrollTop = window.scrollY;
            const progress = (scrollTop / (documentHeight - windowHeight)) * 100;
            document.getElementById('progressFill').style.width = `${Math.min(progress, 100)}%`;
        }

        window.addEventListener('scroll', updateProgressBar);
        updateProgressBar();

        // Navigation controls
        document.getElementById('scrollTop').addEventListener('click', () => {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });

        document.getElementById('scrollDown').addEventListener('click', () => {
            window.scrollTo({ top: document.documentElement.scrollHeight, behavior: 'smooth' });
        });

        // Keyboard navigation
        document.addEventListener('keydown', (e) => {
            if (e.key === 'ArrowUp' || e.key === 'PageUp') {
                e.preventDefault();
                window.scrollBy({ top: -window.innerHeight * 0.75, behavior: 'smooth' });
            } else if (e.key === 'ArrowDown' || e.key === 'PageDown') {
                e.preventDefault();
                window.scrollBy({ top: window.innerHeight * 0.75, behavior: 'smooth' });
            } else if (e.key === 'Home') {
                e.preventDefault();
                window.scrollTo({ top: 0, behavior: 'smooth' });
            } else if (e.key === 'End') {
                e.preventDefault();
                window.scrollTo({ top: document.documentElement.scrollHeight, behavior: 'smooth' });
            }
        });

        // Smooth scroll for better performance
        let scrollTimeout;
        window.addEventListener('scroll', () => {
            clearTimeout(scrollTimeout);
            scrollTimeout = setTimeout(updateProgressBar, 10);
        }, { passive: true });
    </script>
</body>
</html>