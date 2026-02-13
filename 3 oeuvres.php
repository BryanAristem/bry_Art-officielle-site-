<?php
// Connexion à la base de données
$host = 'localhost';
$dbname = 'galerie_art';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
}

// Récupérer toutes les œuvres
$stmt = $pdo->query("SELECT * FROM oeuvres ORDER BY id DESC");
$oeuvres = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Galerie - Bry_Art</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Inter:wght@300;400;600&display=swap">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: #0a0a0a;
            color: #ffffff;
            overflow-x: hidden;
        }

        .hero-header {
            min-height: 40vh;
            background: linear-gradient(135deg, rgba(0, 64, 32, 0.9), rgba(0, 128, 64, 0.8));
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            position: relative;
            padding: 60px 20px;
        }

        .hero-header::before {
            content: '';
            position: absolute;
            inset: 0;
            background: radial-gradient(circle at 50% 50%, rgba(75, 250, 52, 0.15), transparent 70%);
        }

        .hero-title {
            font-family: 'Playfair Display', serif;
            font-size: clamp(3rem, 8vw, 5rem);
            font-weight: 700;
            background: linear-gradient(135deg, #4bfa34, #90ff7e);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 20px;
            text-align: center;
            position: relative;
            z-index: 2;
        }

        .hero-subtitle {
            font-size: 1.2rem;
            color: #ccf7ce;
            font-weight: 300;
            letter-spacing: 2px;
            text-align: center;
            position: relative;
            z-index: 2;
        }

        .gallery-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 80px 5%;
        }

        .gallery-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 30px;
            margin-bottom: 100px;
        }

        .art-card {
            position: relative;
            background: rgba(255, 255, 255, 0.03);
            border-radius: 20px;
            overflow: hidden;
            cursor: pointer;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            border: 1px solid rgba(75, 250, 52, 0.1);
            aspect-ratio: 3/4;
        }

        .art-card::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, rgba(75, 250, 52, 0.1), transparent);
            opacity: 0;
            transition: opacity 0.4s ease;
            z-index: 1;
        }

        .art-card:hover::before {
            opacity: 1;
        }

        .art-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 60px rgba(75, 250, 52, 0.3);
            border-color: rgba(75, 250, 52, 0.5);
        }

        .art-image {
            width: 100%;
            height: 70%;
            overflow: hidden;
            position: relative;
            background: #000;
        }

        .art-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.6s ease;
        }

        .art-card:hover .art-image img {
            transform: scale(1.1);
        }

        .art-info {
            padding: 20px;
            height: 30%;
            display: flex;
            flex-direction: column;
            justify-content: center;
            background: rgba(0, 0, 0, 0.5);
            backdrop-filter: blur(10px);
            position: relative;
            z-index: 2;
        }

        .art-title {
            font-family: 'Playfair Display', serif;
            font-size: 1.4rem;
            font-weight: 600;
            color: #4bfa34;
            margin-bottom: 8px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .art-theme {
            font-size: 0.95rem;
            color: #b8e6ba;
            font-weight: 300;
        }

        .modal {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.95);
            backdrop-filter: blur(10px);
            z-index: 1000;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .modal.active {
            display: flex;
        }

        .modal-content {
            background: linear-gradient(135deg, rgba(10, 40, 25, 0.95), rgba(10, 10, 10, 0.95));
            border-radius: 30px;
            max-width: 1100px;
            width: 100%;
            max-height: 90vh;
            display: flex;
            overflow: hidden;
            border: 2px solid rgba(75, 250, 52, 0.3);
            box-shadow: 0 30px 80px rgba(0, 0, 0, 0.8);
            position: relative;
        }

        .modal-image {
            flex: 1;
            min-width: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #000;
            padding: 20px;
        }

        .modal-image img {
            max-width: 100%;
            max-height: 80vh;
            object-fit: contain;
            border-radius: 15px;
        }

        .modal-details {
            flex: 1;
            padding: 50px 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            gap: 25px;
            overflow-y: auto;
        }

        .modal-details h3 {
            font-family: 'Playfair Display', serif;
            font-size: 2.5rem;
            font-weight: 700;
            color: #4bfa34;
            margin-bottom: 10px;
        }

        .modal-detail-item {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .modal-label {
            font-size: 0.85rem;
            color: #90ff7e;
            text-transform: uppercase;
            letter-spacing: 2px;
            font-weight: 600;
        }

        .modal-value {
            font-size: 1.1rem;
            color: #ccf7ce;
            line-height: 1.6;
        }

        .close-btn {
            position: absolute;
            top: 20px;
            right: 20px;
            width: 50px;
            height: 50px;
            background: rgba(75, 250, 52, 0.1);
            border: 2px solid rgba(75, 250, 52, 0.3);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            font-size: 1.8rem;
            color: #4bfa34;
            transition: all 0.3s ease;
            z-index: 10;
        }

        .close-btn:hover {
            background: rgba(75, 250, 52, 0.2);
            border-color: #4bfa34;
            transform: rotate(90deg);
        }

        .nav-bar {
            position: fixed;
            bottom: 40px;
            left: 50%;
            transform: translateX(-50%);
            background: rgba(10, 10, 10, 0.85);
            backdrop-filter: blur(20px);
            padding: 20px 40px;
            border-radius: 50px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.5);
            border: 1px solid rgba(75, 250, 52, 0.2);
            z-index: 999;
            display: flex;
            gap: 30px;
            transition: all 0.3s ease;
        }

        .nav-bar:hover {
            transform: translateX(-50%) translateY(-5px);
            box-shadow: 0 25px 70px rgba(0, 0, 0, 0.6);
            border-color: rgba(75, 250, 52, 0.4);
        }

        .nav-bar a {
            color: #ccf7ce;
            text-decoration: none;
            font-weight: 600;
            font-size: 1rem;
            position: relative;
            transition: all 0.3s ease;
            padding: 5px 0;
        }

        .nav-bar a::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 0;
            height: 2px;
            background: linear-gradient(90deg, #4bfa34, #2d9e1f);
            transition: width 0.3s ease;
        }

        .nav-bar a:hover {
            color: #4bfa34;
        }

        .nav-bar a:hover::after {
            width: 100%;
        }

        .nav-bar a.active {
            color: #4bfa34;
        }

        .nav-bar a.active::after {
            width: 100%;
        }

        .no-artworks {
            text-align: center;
            padding: 100px 20px;
            color: #90ff7e;
        }

        .no-artworks h2 {
            font-family: 'Playfair Display', serif;
            font-size: 2rem;
            color: #4bfa34;
            margin-bottom: 20px;
        }

        @media (max-width: 968px) {
            .gallery-grid {
                grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
                gap: 20px;
            }

            .modal-content {
                flex-direction: column;
                max-height: 85vh;
            }

            .modal-image {
                min-width: 100%;
                max-height: 50%;
            }

            .modal-details {
                padding: 30px 25px;
            }

            .modal-details h3 {
                font-size: 2rem;
            }

            .nav-bar {
                bottom: 20px;
                padding: 15px 25px;
                gap: 20px;
            }

            .nav-bar a {
                font-size: 0.9rem;
            }
        }

        @media (max-width: 600px) {
            .gallery-grid {
                grid-template-columns: 1fr;
                gap: 20px;
                margin-bottom: 100px;
            }

            .hero-header {
                min-height: 30vh;
                padding: 40px 20px;
            }

            .modal-content {
                border-radius: 20px;
            }

            .modal-details {
                padding: 25px 20px;
                gap: 20px;
            }

            .modal-details h3 {
                font-size: 1.8rem;
            }

            .nav-bar {
                flex-wrap: wrap;
                justify-content: center;
                padding: 15px 20px;
                gap: 15px;
                width: 90%;
            }
        }
    </style>
</head>
<body>
    <header class="hero-header">
        <h1 class="hero-title">Ma Galerie</h1>
        <p class="hero-subtitle">Découvrez mes créations</p>
    </header>

    <div class="gallery-container">
        <?php if (count($oeuvres) > 0): ?>
            <div class="gallery-grid">
                <?php foreach ($oeuvres as $oeuvre): ?>
                    <div class="art-card" data-id="<?= $oeuvre['id'] ?>">
                        <div class="art-image">
                            <img src="<?= htmlspecialchars($oeuvre['image_path']) ?>" 
                                 alt="<?= htmlspecialchars($oeuvre['titre']) ?>"
                                 onerror="this.src='https://via.placeholder.com/400x600/0a0a0a/4bfa34?text=Image+Non+Disponible'">
                        </div>
                        <div class="art-info">
                            <h3 class="art-title"><?= htmlspecialchars($oeuvre['titre']) ?></h3>
                            <p class="art-theme"><?= htmlspecialchars($oeuvre['theme']) ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="no-artworks">
                <h2>Aucune œuvre pour le moment</h2>
                <p>La galerie sera bientôt enrichie de nouvelles créations.</p>
            </div>
        <?php endif; ?>
    </div>

    <div class="modal" id="artModal">
        <div class="modal-content">
            <span class="close-btn" id="closeBtn">&times;</span>
            <div class="modal-image">
                <img id="modalImg" src="" alt="Œuvre">
            </div>
            <div class="modal-details">
                <h3 id="modalTitle"></h3>
                <div class="modal-detail-item">
                    <span class="modal-label">Thème</span>
                    <span class="modal-value" id="modalTheme"></span>
                </div>
                <div class="modal-detail-item">
                    <span class="modal-label">Description</span>
                    <span class="modal-value" id="modalDescription"></span>
                </div>
                <div class="modal-detail-item">
                    <span class="modal-label">Date de création</span>
                    <span class="modal-value" id="modalDate"></span>
                </div>
            </div>
        </div>
    </div>

    <nav class="nav-bar">
        <a href="Acceuil.html">Accueil</a>
        <a href="4 Biographie.php">Bio</a>
        <a href="3 oeuvres.php">Galerie</a>
        <a href="Propos.html">À propos</a>
        <a href="6 Contact et lien.html">Contact</a>
        <a href="FAQ&Mess.php">FAQ et Messages</a>
    </nav>

    <script>
    const artworks = <?= json_encode(array_map(function($o) {
        return [
            'id' => $o['id'],
            'img' => $o['image_path'],
            'title' => $o['titre'],
            'theme' => $o['theme'],
            'description' => $o['description'] ?? 'Non renseignée',
            'date' => $o['date_creation']
        ];
    }, $oeuvres)) ?>;

    const modal = document.getElementById('artModal');
    const closeBtn = document.getElementById('closeBtn');

    function formatDate(dateStr) {
        if (!dateStr) return 'Non renseignée';
        const date = new Date(dateStr);
        return date.toLocaleDateString('fr-FR', { day: '2-digit', month: 'long', year: 'numeric' });
    }

    // Ouvrir modal au clic sur une carte
    document.querySelectorAll('.art-card').forEach(card => {
        card.addEventListener('click', function() {
            const id = parseInt(this.getAttribute('data-id'));
            const artwork = artworks.find(art => art.id === id);
            
            if (artwork) {
                document.getElementById('modalImg').src = artwork.img;
                document.getElementById('modalTitle').textContent = artwork.title;
                document.getElementById('modalTheme').textContent = artwork.theme;
                document.getElementById('modalDescription').textContent = artwork.description;
                document.getElementById('modalDate').textContent = formatDate(artwork.date);
                modal.classList.add('active');
                document.body.style.overflow = 'hidden';
            }
        });
    });

    // Fermer modal
    closeBtn.addEventListener('click', function() {
        modal.classList.remove('active');
        document.body.style.overflow = 'auto';
    });

    // Fermer en cliquant sur le fond
    modal.addEventListener('click', function(e) {
        if (e.target === modal) {
            modal.classList.remove('active');
            document.body.style.overflow = 'auto';
        }
    });

    // Fermer avec Échap
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && modal.classList.contains('active')) {
            modal.classList.remove('active');
            document.body.style.overflow = 'auto';
        }
    });
    </script>
</body>
</html>