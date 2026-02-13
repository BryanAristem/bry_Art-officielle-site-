<?php
session_start();
try {
    $pdo = new PDO("mysql:host=localhost;dbname=galerie_art;charset=utf8mb4", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erreur : " . $e->getMessage());
}

$message = '';

// === SUPPRESSION ===
if (isset($_GET['delete']) && isset($_GET['confirm'])) {
    $id = (int)$_GET['delete'];
    
    // Récupérer l'image avant suppression
    $stmt = $pdo->prepare("SELECT image_path FROM biographie WHERE id = ?");
    $stmt->execute([$id]);
    $section = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($section) {
        // Supprimer l'image si ce n'est pas le logo par défaut
        if ($section['image_path'] !== 'image/Logo_version_Finalversion01.jpg' && file_exists($section['image_path'])) {
            unlink($section['image_path']);
        }
        
        // Supprimer la section
        $stmt = $pdo->prepare("DELETE FROM biographie WHERE id = ?");
        $stmt->execute([$id]);
        
        header("Location: " . $_SERVER['PHP_SELF'] . "?success=delete");
        exit();
    }
}

// Messages
if (isset($_GET['success'])) {
    if ($_GET['success'] === 'delete') {
        $message = "Section supprimée avec succès !";
    }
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
    <title>Sections enregistrées - Biographie</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700;900&family=Syne:wght@400;600;700;800&display=swap">
    <style>
        * {
            box-sizing: border-box;
        }
        
        body { 
            font-family: 'Syne', sans-serif; 
            background: #0a0a0a; 
            color: #fff; 
            margin: 0; 
            padding: 20px; 
            min-height: 100vh; 
        }
        
        .container { 
            max-width: 1400px; 
            margin: 0 auto; 
        }
        
        h1 { 
            text-align: center; 
            font-family: 'Playfair Display', serif; 
            font-size: 3rem; 
            background: linear-gradient(135deg, #ffffff, #90ff7e, #4bfa34);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 20px;
        }
        
        .subtitle {
            text-align: center;
            color: #90ff7e;
            font-size: 1.1rem;
            margin-bottom: 40px;
        }
        
        .stats {
            display: flex;
            gap: 20px;
            justify-content: center;
            margin-bottom: 40px;
            flex-wrap: wrap;
        }
        
        .stat-card {
            background: rgba(75, 250, 52, 0.1);
            border: 2px solid rgba(75, 250, 52, 0.3);
            padding: 20px 30px;
            border-radius: 15px;
            text-align: center;
        }
        
        .stat-number {
            font-family: 'Playfair Display', serif;
            font-size: 2.5rem;
            font-weight: 900;
            color: #4bfa34;
        }
        
        .stat-label {
            font-size: 0.9rem;
            color: #90ff7e;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-top: 5px;
        }
        
        .section-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(450px, 1fr));
            gap: 30px;
            margin-bottom: 40px;
        }
        
        .section-card {
            background: rgba(255,255,255,0.05);
            border: 2px solid rgba(75, 250, 52, 0.2);
            border-radius: 20px;
            overflow: hidden;
            transition: all 0.3s ease;
            position: relative;
        }
        
        .section-card:hover {
            border-color: rgba(75, 250, 52, 0.5);
            transform: translateY(-5px);
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.6);
        }
        
        .section-image {
            width: 100%;
            height: 250px;
            object-fit: cover;
            border-bottom: 2px solid rgba(75, 250, 52, 0.3);
        }
        
        .section-content {
            padding: 25px;
        }
        
        .section-number {
            position: absolute;
            top: 15px;
            left: 15px;
            width: 50px;
            height: 50px;
            background: linear-gradient(135deg, #4bfa34, #2d9e1f);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Playfair Display', serif;
            font-weight: 900;
            font-size: 1.3rem;
            color: #000;
            box-shadow: 0 5px 20px rgba(75, 250, 52, 0.4);
        }
        
        .section-title {
            font-family: 'Playfair Display', serif;
            font-size: 1.8rem;
            color: #4bfa34;
            margin: 0 0 15px 0;
            font-weight: 700;
        }
        
        .section-excerpt {
            color: #b8e6ba;
            line-height: 1.7;
            font-size: 0.95rem;
            margin-bottom: 20px;
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        
        .section-meta {
            display: flex;
            gap: 15px;
            font-size: 0.85rem;
            color: #666;
            margin-bottom: 20px;
            padding-top: 15px;
            border-top: 1px solid rgba(255,255,255,0.1);
        }
        
        .section-meta span {
            display: flex;
            align-items: center;
            gap: 5px;
        }
        
        .section-actions {
            display: flex;
            gap: 10px;
        }
        
        .btn {
            flex: 1;
            padding: 12px 20px;
            border: none;
            border-radius: 50px;
            font-family: 'Syne', sans-serif;
            font-weight: 600;
            font-size: 0.9rem;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            text-align: center;
            display: inline-block;
        }
        
        .btn-edit {
            background: linear-gradient(135deg, #4bfa34, #2d9e1f);
            color: #000;
        }
        
        .btn-edit:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(75, 250, 52, 0.4);
        }
        
        .btn-delete {
            background: rgba(255, 68, 68, 0.2);
            color: #ff4444;
            border: 2px solid #ff4444;
        }
        
        .btn-delete:hover {
            background: #ff4444;
            color: #fff;
            transform: translateY(-2px);
        }
        
        .links {
            text-align: center;
            margin: 30px 0;
            display: flex;
            gap: 20px;
            justify-content: center;
            flex-wrap: wrap;
        }
        
        .links a {
            color: #4bfa34;
            text-decoration: none;
            font-weight: 600;
            padding: 12px 25px;
            border: 2px solid rgba(75, 250, 52, 0.3);
            border-radius: 50px;
            transition: all 0.3s ease;
        }
        
        .links a:hover {
            background: rgba(75, 250, 52, 0.1);
            border-color: #4bfa34;
            transform: translateY(-2px);
        }
        
        .message { 
            position: fixed; 
            top: 30px; 
            left: 50%; 
            transform: translateX(-50%); 
            background: #4bfa34; 
            color: #000; 
            padding: 18px 35px; 
            border-radius: 50px; 
            font-family: 'Syne', sans-serif; 
            font-weight: 700;
            z-index: 1000; 
            opacity: 0; 
            transition: opacity 0.5s;
            box-shadow: 0 10px 40px rgba(75, 250, 52, 0.4);
        }
        
        .message.show { 
            opacity: 1; 
        }
        
        .empty-state {
            text-align: center;
            padding: 80px 20px;
            background: rgba(255,255,255,0.03);
            border-radius: 20px;
            border: 2px dashed rgba(75, 250, 52, 0.2);
        }
        
        .empty-state-icon {
            font-size: 5rem;
            margin-bottom: 20px;
            opacity: 0.3;
        }
        
        .empty-state h2 {
            font-family: 'Playfair Display', serif;
            color: #4bfa34;
            font-size: 2rem;
            margin-bottom: 15px;
        }
        
        .empty-state p {
            color: #666;
            margin-bottom: 30px;
            font-size: 1.1rem;
        }
        
        .empty-state a {
            display: inline-block;
            padding: 15px 35px;
            background: linear-gradient(135deg, #4bfa34, #2d9e1f);
            color: #000;
            text-decoration: none;
            border-radius: 50px;
            font-weight: 700;
            transition: all 0.3s ease;
        }
        
        .empty-state a:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(75, 250, 52, 0.4);
        }
        
        /* Modal de confirmation */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.8);
            z-index: 2000;
            align-items: center;
            justify-content: center;
        }
        
        .modal.active {
            display: flex;
        }
        
        .modal-content {
            background: #1a1a1a;
            padding: 40px;
            border-radius: 20px;
            border: 2px solid rgba(255, 68, 68, 0.5);
            max-width: 500px;
            text-align: center;
        }
        
        .modal-content h3 {
            font-family: 'Playfair Display', serif;
            color: #ff4444;
            font-size: 2rem;
            margin-bottom: 20px;
        }
        
        .modal-content p {
            color: #b8e6ba;
            margin-bottom: 30px;
            line-height: 1.6;
        }
        
        .modal-actions {
            display: flex;
            gap: 15px;
        }
        
        .modal-actions .btn {
            flex: 1;
        }
        
        .btn-cancel {
            background: rgba(255,255,255,0.1);
            color: #fff;
            border: 2px solid rgba(255,255,255,0.3);
        }
        
        .btn-cancel:hover {
            background: rgba(255,255,255,0.2);
        }
        
        .btn-confirm {
            background: #ff4444;
            color: #fff;
        }
        
        .btn-confirm:hover {
            background: #cc0000;
        }
        
        @media (max-width: 768px) {
            .section-grid {
                grid-template-columns: 1fr;
            }
            
            h1 {
                font-size: 2rem;
            }
            
            .stats {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
<div class="container">
    <div class="links">
        <a href="Admin.php">🏠 Admin</a>
        <a href="viewbio.php">voir </a>
        <a href="ADD_BIO.php">➕ Ajouter</a>
        <a href="BIO-Admin.php">✏️ Modifier</a>
    </div>
    
    <h1>📋 Sections enregistrées</h1>
    <p class="subtitle">Gérez toutes vos sections de biographie</p>

    <?php if ($message): ?>
        <div class="message show" id="msg"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <?php if (!empty($sections)): ?>
        <div class="stats">
            <div class="stat-card">
                <div class="stat-number"><?= count($sections) ?></div>
                <div class="stat-label">Sections totales</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?= count(array_filter($sections, fn($s) => $s['image_path'] !== 'image/Logo_version_Finalversion01.jpg')) ?></div>
                <div class="stat-label">Avec images</div>
            </div>
        </div>
    <?php endif; ?>

    <?php if (empty($sections)): ?>
        <div class="empty-state">
            <div class="empty-state-icon">📝</div>
            <h2>Aucune section pour le moment</h2>
            <p>Commencez par créer votre première section de biographie</p>
            <a href="ajouter_biographie_avec_images.php">➕ Créer une section</a>
        </div>
    <?php else: ?>
        <div class="section-grid">
            <?php foreach ($sections as $index => $s): ?>
                <div class="section-card">
                    <div class="section-number"><?= str_pad($index + 1, 2, '0', STR_PAD_LEFT) ?></div>
                    <img src="<?= htmlspecialchars($s['image_path']) ?>" 
                         alt="<?= htmlspecialchars($s['titre']) ?>" 
                         class="section-image">
                    <div class="section-content">
                        <h3 class="section-title"><?= htmlspecialchars($s['titre']) ?></h3>
                        <div class="section-excerpt">
                            <?= htmlspecialchars(strip_tags(substr($s['contenu'], 0, 200))) ?><?= strlen(strip_tags($s['contenu'])) > 200 ? '...' : '' ?>
                        </div>
                        <div class="section-meta">
                            <span>🆔 ID: <?= $s['id'] ?></span>
                            <span>📊 Ordre: <?= $s['ordre'] ?></span>
                            <span>📏 <?= strlen(strip_tags($s['contenu'])) ?> caractères</span>
                        </div>
                        <div class="section-actions">
                            <a href="BIO-Admin.php" class="btn btn-edit">
                                ✏️ Modifier
                            </a>
                            <button class="btn btn-delete" onclick="confirmDelete(<?= $s['id'] ?>, '<?= htmlspecialchars(addslashes($s['titre'])) ?>')">
                                🗑️ Supprimer
                            </button>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<!-- Modal de confirmation -->
<div class="modal" id="deleteModal">
    <div class="modal-content">
        <h3>⚠️ Confirmer la suppression</h3>
        <p>Êtes-vous sûr de vouloir supprimer la section <strong id="sectionTitle"></strong> ?</p>
        <p style="color: #ff4444; font-size: 0.9rem;">Cette action est irréversible !</p>
        <div class="modal-actions">
            <button class="btn btn-cancel" onclick="closeModal()">❌ Annuler</button>
            <a href="#" class="btn btn-confirm" id="confirmDelete">🗑️ Supprimer</a>
        </div>
    </div>
</div>

<script>
    const msg = document.getElementById('msg');
    if (msg) {
        setTimeout(() => {
            msg.classList.remove('show');
            setTimeout(() => msg.remove(), 500);
        }, 3000);
    }
    
    const modal = document.getElementById('deleteModal');
    const sectionTitleElem = document.getElementById('sectionTitle');
    const confirmDeleteBtn = document.getElementById('confirmDelete');
    
    function confirmDelete(id, title) {
        sectionTitleElem.textContent = title;
        confirmDeleteBtn.href = `?delete=${id}&confirm=1`;
        modal.classList.add('active');
    }
    
    function closeModal() {
        modal.classList.remove('active');
    }
    
    // Fermer la modal en cliquant à l'extérieur
    modal.addEventListener('click', function(e) {
        if (e.target === modal) {
            closeModal();
        }
    });
    
    // Fermer avec Escape
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeModal();
        }
    });
</script>
</body>
</html>