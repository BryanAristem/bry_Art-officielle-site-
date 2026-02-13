<?php
session_start();

// Configuration de la base de données
try {
    $pdo = new PDO("mysql:host=localhost;dbname=galerie_art;charset=utf8mb4", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
}

$message = '';

// Traitement du formulaire d'ajout
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add') {
    $titre = trim($_POST['titre']);
    $contenu = trim($_POST['contenu']);
    $image_path = 'image/Logo_version_Finalversion01.jpg'; // Image par défaut
    
    // Gestion de l'upload d'image
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $upload_dir = 'image/';
        
        // Créer le dossier s'il n'existe pas
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0755, true);
        }
        
        $file_extension = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        
        if (in_array($file_extension, $allowed_extensions)) {
            $new_filename = 'bio_' . time() . '_' . uniqid() . '.' . $file_extension;
            $upload_path = $upload_dir . $new_filename;
            
            if (move_uploaded_file($_FILES['image']['tmp_name'], $upload_path)) {
                $image_path = $upload_path;
            } else {
                $message = "Erreur lors de l'upload de l'image. Image par défaut utilisée.";
            }
        } else {
            $message = "Format d'image non autorisé. Formats acceptés : JPG, PNG, GIF, WEBP.";
        }
    }
    
    if (!empty($titre) && !empty($contenu)) {
        try {
            // Trouver le prochain ordre
            $stmt = $pdo->query("SELECT MAX(ordre) as max_ordre FROM biographie");
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            $nouvel_ordre = ($result['max_ordre'] ?? 0) + 1;
            
            // Insérer la nouvelle section
            $stmt = $pdo->prepare("INSERT INTO biographie (titre, contenu, image_path, ordre) VALUES (?, ?, ?, ?)");
            $stmt->execute([$titre, $contenu, $image_path, $nouvel_ordre]);
            
            header("Location: " . $_SERVER['PHP_SELF'] . "?success=1");
            exit();
        } catch (PDOException $e) {
            $message = "Erreur lors de l'ajout : " . $e->getMessage();
        }
    } else {
        $message = "Le titre et le contenu sont obligatoires.";
    }
}

// Message de succès après redirection
if (isset($_GET['success']) && $_GET['success'] == 1) {
    $message = "Section ajoutée avec succès !";
}

// Récupérer toutes les sections existantes
$stmt = $pdo->query("SELECT * FROM biographie ORDER BY ordre");
$sections = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter une section - Biographie</title>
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
            max-width: 1200px; 
            margin: 0 auto; 
        }
        
        h1 { 
            text-align: center; 
            font-family: 'Playfair Display', serif; 
            font-size: 3rem; 
            background: linear-gradient(135deg, #ffffff, #90ff7e, #4bfa34);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 40px;
        }
        
        h2 {
            font-family: 'Playfair Display', serif;
            color: #4bfa34;
            border-bottom: 2px solid #4bfa34;
            padding-bottom: 10px;
            margin-top: 40px;
        }
        
        .form-section { 
            background: rgba(255,255,255,0.05); 
            padding: 40px; 
            border-radius: 20px; 
            border: 2px solid rgba(75, 250, 52, 0.3);
            margin-bottom: 40px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.6);
        }
        
        .existing-sections {
            background: rgba(255,255,255,0.03);
            padding: 30px;
            border-radius: 20px;
            border: 1px solid rgba(255,255,255,0.1);
        }
        
        .section-item {
            background: rgba(255,255,255,0.05);
            padding: 20px;
            margin: 15px 0;
            border-radius: 15px;
            border-left: 4px solid #4bfa34;
            display: grid;
            grid-template-columns: 150px 1fr;
            gap: 20px;
            align-items: center;
            transition: all 0.3s ease;
        }
        
        .section-item:hover {
            background: rgba(255,255,255,0.08);
            transform: translateX(5px);
        }
        
        .section-item img {
            width: 150px;
            height: 100px;
            object-fit: cover;
            border-radius: 10px;
            border: 2px solid rgba(75, 250, 52, 0.3);
        }
        
        .section-item h4 {
            font-family: 'Playfair Display', serif;
            margin: 0 0 8px 0;
            color: #4bfa34;
            font-size: 1.3rem;
        }
        
        .section-item p {
            font-family: Arial, sans-serif;
            font-size: 14px;
            margin: 5px 0;
            color: #b8e6ba;
            line-height: 1.6;
        }
        
        label {
            display: block;
            margin: 20px 0 8px 0;
            font-family: 'Syne', sans-serif;
            font-size: 1.1rem;
            font-weight: 600;
            color: #4bfa34;
        }
        
        input[type="text"],
        textarea { 
            width: 100%; 
            padding: 15px; 
            border-radius: 12px; 
            background: rgba(255,255,255,0.08); 
            color: white; 
            border: 2px solid rgba(255,255,255,0.2);
            font-family: Arial, sans-serif;
            font-size: 15px;
            transition: all 0.3s ease;
        }
        
        input[type="text"] {
            font-family: 'Syne', sans-serif;
            font-size: 1.2rem;
            font-weight: 500;
        }
        
        textarea {
            height: 250px;
            resize: vertical;
            line-height: 1.7;
        }
        
        input[type="text"]:focus,
        textarea:focus {
            outline: none;
            border-color: #4bfa34;
            background: rgba(255,255,255,0.12);
            box-shadow: 0 0 20px rgba(75, 250, 52, 0.2);
        }
        
        /* Style pour l'upload d'image */
        .file-upload-wrapper {
            position: relative;
            margin: 20px 0;
        }
        
        input[type="file"] {
            display: none;
        }
        
        .file-upload-label {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 15px;
            padding: 30px;
            background: rgba(75, 250, 52, 0.05);
            border: 2px dashed rgba(75, 250, 52, 0.4);
            border-radius: 15px;
            cursor: pointer;
            transition: all 0.3s ease;
            font-family: 'Syne', sans-serif;
            font-weight: 600;
            color: #4bfa34;
        }
        
        .file-upload-label:hover {
            background: rgba(75, 250, 52, 0.1);
            border-color: #4bfa34;
            transform: translateY(-2px);
        }
        
        .file-upload-label::before {
            content: '📸';
            font-size: 2rem;
        }
        
        .file-name {
            margin-top: 10px;
            color: #90ff7e;
            font-size: 0.9rem;
            font-style: italic;
        }
        
        .image-preview {
            margin-top: 15px;
            max-width: 300px;
            border-radius: 10px;
            border: 2px solid rgba(75, 250, 52, 0.3);
            display: none;
        }
        
        button { 
            background: linear-gradient(135deg, #4bfa34, #2d9e1f);
            color: #000; 
            border: none; 
            padding: 18px 40px; 
            border-radius: 50px; 
            font-weight: 700; 
            cursor: pointer; 
            font-family: 'Syne', sans-serif;
            font-size: 1.1rem;
            margin-top: 30px;
            transition: all 0.3s ease;
            width: 100%;
            text-transform: uppercase;
            letter-spacing: 1px;
            box-shadow: 0 10px 30px rgba(75, 250, 52, 0.3);
        }
        
        button:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 40px rgba(75, 250, 52, 0.5);
        }
        
        button:active {
            transform: translateY(0);
        }
        
        .message { 
            position: fixed; 
            top: 30px; 
            left: 50%; 
            transform: translateX(-50%); 
            background: #4bfa34; 
            color: #000; 
            padding: 20px 40px; 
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
        
        .message.error {
            background: #ff4444;
            color: #fff;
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
            font-family: 'Syne', sans-serif;
            font-size: 1.1rem;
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
        
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #666;
            font-family: 'Syne', sans-serif;
            font-size: 1.2rem;
        }
        
        .helper-text {
            background: rgba(75, 250, 52, 0.05);
            border-left: 4px solid #4bfa34;
            padding: 15px 20px;
            margin: 20px 0;
            border-radius: 8px;
            font-size: 0.95rem;
            color: #90ff7e;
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
    
    <h1>✨ Ajouter une section de Biographie</h1>

    <?php if ($message): ?>
        <div class="message <?= strpos($message, 'Erreur') !== false ? 'error' : '' ?> show" id="msg">
            <?= htmlspecialchars($message) ?>
        </div>
    <?php endif; ?>

    <div class="form-section">
        <h2>📝 Nouvelle section</h2>
        
        <div class="helper-text">
            💡 <strong>Conseil :</strong> Rédigez votre contenu en HTML pour un meilleur rendu. Exemple : utilisez &lt;p&gt; pour les paragraphes, &lt;ul&gt;&lt;li&gt; pour les listes, &lt;strong&gt; pour le gras.
        </div>
        
        <form method="POST" action="<?= htmlspecialchars($_SERVER['PHP_SELF']) ?>" enctype="multipart/form-data">
            <input type="hidden" name="action" value="add">
            
            <label for="titre">Titre de la section :</label>
            <input type="text" id="titre" name="titre" placeholder="Ex: Qui suis-je ?, Mon parcours, Ma démarche..." required>
            
            <label for="contenu">Contenu (HTML accepté) :</label>
            <textarea id="contenu" name="contenu" placeholder="<p>Écrivez le contenu de cette section en HTML...</p>" required></textarea>
            
            <label>Image de la section :</label>
            <div class="file-upload-wrapper">
                <input type="file" id="imageUpload" name="image" accept="image/*">
                <label for="imageUpload" class="file-upload-label">
                    <span>Choisir une image (optionnel)</span>
                </label>
                <div class="file-name" id="fileName"></div>
                <img id="imagePreview" class="image-preview" alt="Aperçu">
            </div>
            
            <div class="helper-text">
                📷 Si aucune image n'est choisie, le logo par défaut sera utilisé. Formats acceptés : JPG, PNG, GIF, WEBP
            </div>
            
            <button type="submit">➕ Ajouter la section</button>
        </form>
    </div>

    <div class="existing-sections">
        <h2>📋 Sections existantes (<?= count($sections) ?>)</h2>
        
        <?php if (empty($sections)): ?>
            <div class="empty-state">
                Aucune section pour le moment.<br>
                Ajoutez votre première section ci-dessus ! 👆
            </div>
        <?php else: ?>
            <?php foreach ($sections as $s): ?>
                <div class="section-item">
                    <img src="<?= htmlspecialchars($s['image_path']) ?>" alt="<?= htmlspecialchars($s['titre']) ?>">
                    <div>
                        <h4><?= htmlspecialchars($s['titre']) ?></h4>
                        <p><?= htmlspecialchars(strip_tags(substr($s['contenu'], 0, 200))) ?><?= strlen(strip_tags($s['contenu'])) > 200 ? '...' : '' ?></p>
                        <small style="color: #4bfa34;">Ordre: <?= $s['ordre'] ?> | ID: <?= $s['id'] ?></small>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<script>
    // Gestion du message
    const msg = document.getElementById('msg');
    if (msg) {
        setTimeout(() => {
            msg.classList.remove('show');
            setTimeout(() => msg.remove(), 500);
        }, 3000);
    }
    
    // Aperçu de l'image
    const imageUpload = document.getElementById('imageUpload');
    const imagePreview = document.getElementById('imagePreview');
    const fileName = document.getElementById('fileName');
    
    imageUpload.addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            fileName.textContent = `📁 ${file.name}`;
            
            const reader = new FileReader();
            reader.onload = function(e) {
                imagePreview.src = e.target.result;
                imagePreview.style.display = 'block';
            };
            reader.readAsDataURL(file);
        }
    });
</script>
</body>
</html>