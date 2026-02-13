<?php
session_start();
try {
    $pdo = new PDO("mysql:host=localhost;dbname=galerie_art;charset=utf8mb4", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erreur : " . $e->getMessage());
}

$message = '';

// === MISE À JOUR ===
if ($_POST['action'] ?? '' === 'update') {
    $id = (int)$_POST['id'];
    $titre = trim($_POST['titre']);
    $contenu = trim($_POST['contenu']);
    $image_path = $_POST['current_image']; // Garder l'image actuelle par défaut
    
    // Gestion de l'upload d'une nouvelle image
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $upload_dir = 'image/';
        
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0755, true);
        }
        
        $file_extension = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        
        if (in_array($file_extension, $allowed_extensions)) {
            $new_filename = 'bio_' . time() . '_' . uniqid() . '.' . $file_extension;
            $upload_path = $upload_dir . $new_filename;
            
            if (move_uploaded_file($_FILES['image']['tmp_name'], $upload_path)) {
                // Supprimer l'ancienne image si ce n'est pas le logo par défaut
                if ($image_path !== 'image/Logo_version_Finalversion01.jpg' && file_exists($image_path)) {
                    unlink($image_path);
                }
                $image_path = $upload_path;
            }
        }
    }

    if (!empty($titre) && !empty($contenu)) {
        $stmt = $pdo->prepare("UPDATE biographie SET titre = ?, contenu = ?, image_path = ? WHERE id = ?");
        $stmt->execute([$titre, $contenu, $image_path, $id]);
        header("Location: " . $_SERVER['PHP_SELF'] . "?success=1");
        exit();
    }
}

// Message de succès
if (isset($_GET['success']) && $_GET['success'] == 1) {
    $message = "Section modifiée avec succès !";
}

// Récupérer les sections
$stmt = $pdo->query("SELECT * FROM biographie ORDER BY ordre");
$sections = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Biographie</title>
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
            -webkit-background-clip : text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 40px;
        }
        
        .section { 
            background: rgba(255,255,255,0.05); 
            margin: 30px 0; 
            padding: 30px; 
            border-radius: 20px; 
            border: 2px solid rgba(75, 250, 52, 0.2);
            transition: all 0.3s ease;
        }
        
        .section:hover {
            border-color: rgba(75, 250, 52, 0.4);
            background: rgba(255,255,255,0.08);
        }
        
        .section h3 { 
            font-family: 'Playfair Display', serif; 
            color: #4bfa34;
            margin: 0 0 20px 0;
            font-size: 1.8rem;
        }
        
        .form-grid {
            display: grid;
            grid-template-columns: 300px 1fr;
            gap: 30px;
            align-items: start;
        }
        
        .image-section {
            position: sticky;
            top: 20px;
        }
        
        .current-image {
            width: 100%;
            height: 300px;
            object-fit: cover;
            border-radius: 15px;
            border: 2px solid rgba(75, 250, 52, 0.3);
            margin-bottom: 15px;
        }
        
        .file-upload-wrapper {
            position: relative;
        }
        
        input[type="file"] {
            display: none;
        }
        
        .file-upload-label {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            padding: 15px;
            background: rgba(75, 250, 52, 0.05);
            border: 2px dashed rgba(75, 250, 52, 0.4);
            border-radius: 12px;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 0.9rem;
            font-weight: 600;
            color: #4bfa34;
            text-align: center;
        }
        
        .file-upload-label:hover {
            background: rgba(75, 250, 52, 0.1);
            border-color: #4bfa34;
        }
        
        .file-upload-label::before {
            content: '📸';
            font-size: 1.5rem;
        }
        
        .file-name {
            margin-top: 8px;
            color: #90ff7e;
            font-size: 0.85rem;
            font-style: italic;
            text-align: center;
        }
        
        label {
            display: block;
            margin: 20px 0 8px 0;
            font-weight: 600;
            color: #4bfa34;
        }
        
        input[type="text"] {
            width: 100%; 
            padding: 15px; 
            margin: 10px 0; 
            border-radius: 12px; 
            background: rgba(255,255,255,0.08); 
            color: white; 
            border: 2px solid rgba(255,255,255,0.2);
            font-family: 'Syne', sans-serif;
            font-size: 1.2rem;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        
        textarea { 
            width: 100%; 
            height: 300px; 
            background: rgba(255,255,255,0.08); 
            color: white; 
            border: 2px solid rgba(255,255,255,0.2); 
            border-radius: 12px; 
            padding: 15px; 
            font-family: 'Courier New', monospace;
            font-size: 14px;
            resize: vertical;
            line-height: 1.6;
            transition: all 0.3s ease;
        }
        
        input[type="text"]:focus,
        textarea:focus {
            outline: none;
            border-color: #4bfa34;
            background: rgba(255,255,255,0.12);
            box-shadow: 0 0 20px rgba(75, 250, 52, 0.2);
        }
        
        button { 
            background: linear-gradient(135deg, #4bfa34, #2d9e1f);
            color: #000; 
            border: none; 
            padding: 15px 35px; 
            border-radius: 50px; 
            font-weight: 700; 
            cursor: pointer; 
            font-family: 'Syne', sans-serif;
            font-size: 1rem;
            margin-top: 20px;
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 1px;
            box-shadow: 0 8px 25px rgba(75, 250, 52, 0.3);
        }
        
        button:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 35px rgba(75, 250, 52, 0.5);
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
        
        .helper-text {
            background: rgba(75, 250, 52, 0.05);
            border-left: 4px solid #4bfa34;
            padding: 12px 15px;
            margin: 15px 0;
            border-radius: 8px;
            font-size: 0.9rem;
            color: #90ff7e;
        }
        
        @media (max-width: 1024px) {
            .form-grid {
                grid-template-columns: 1fr;
            }
            
            .image-section {
                position: relative;
                top: 0;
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
    
    <h1>✏️ Éditer la Biographie</h1>

    <?php if ($message): ?>
        <div class="message show" id="msg"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <?php if (empty($sections)): ?>
        <div class="section">
            <p style="text-align:center; padding:40px; color:#666;">Aucune section trouvée. <a href="BIO-Admin.php" style="color:#4bfa34;">Créez-en une !</a></p>
        </div>
    <?php else: ?>
        <?php foreach ($sections as $s): ?>
            <div class="section">
                <h3><?= htmlspecialchars($s['titre']) ?></h3>
                <form method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="id" value="<?= $s['id'] ?>">
                    <input type="hidden" name="action" value="update">
                    <input type="hidden" name="current_image" value="<?= htmlspecialchars($s['image_path']) ?>">
                    
                    <div class="form-grid">
                        <div class="image-section">
                            <img src="<?= htmlspecialchars($s['image_path']) ?>" 
                                 alt="<?= htmlspecialchars($s['titre']) ?>" 
                                 class="current-image"
                                 id="preview_<?= $s['id'] ?>">
                            
                            <div class="file-upload-wrapper">
                                <input type="file" id="image_<?= $s['id'] ?>" name="image" accept="image/*" onchange="previewImage(this, <?= $s['id'] ?>)">
                                <label for="image_<?= $s['id'] ?>" class="file-upload-label">
                                    <span>Changer l'image</span>
                                </label>
                                <div class="file-name" id="filename_<?= $s['id'] ?>"></div>
                            </div>
                            
                            <div class="helper-text" style="font-size:0.8rem;">
                                📷 JPG, PNG, GIF, WEBP
                            </div>
                        </div>
                        
                        <div>
                            <label>Titre de la section :</label>
                            <input type="text" name="titre" value="<?= htmlspecialchars($s['titre']) ?>" required>
                            
                            <label>Contenu </label>
                            <div class="helper-text">
                                💡 Utilisez des balises HTML : &lt;p&gt;, &lt;ul&gt;&lt;li&gt;, &lt;strong&gt;, etc.
                            </div>
                            <textarea name="contenu" required><?= htmlspecialchars($s['contenu']) ?></textarea>
                            
                            <button type="submit">💾 Enregistrer les modifications</button>
                        </div>
                    </div>
                </form>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<script>
    const msg = document.getElementById('msg');
    if (msg) {
        setTimeout(() => {
            msg.classList.remove('show');
            setTimeout(() => msg.remove(), 500);
        }, 3000);
    }
    
    function previewImage(input, id) {
        const file = input.files[0];
        const preview = document.getElementById('preview_' + id);
        const filename = document.getElementById('filename_' + id);
        
        if (file) {
            filename.textContent = `📁 ${file.name}`;
            
            const reader = new FileReader();
            reader.onload = function(e) {
                preview.src = e.target.result;
            };
            reader.readAsDataURL(file);
        }
    }
    
    // Confirmation avant de quitter
    let formModified = false;
    const forms = document.querySelectorAll('form');
    
    forms.forEach(form => {
        const inputs = form.querySelectorAll('input[type="text"], textarea');
        inputs.forEach(input => {
            input.addEventListener('input', () => {
                formModified = true;
            });
        });
        
        form.addEventListener('submit', () => {
            formModified = false;
        });
    });
    
    window.addEventListener('beforeunload', (e) => {
        if (formModified) {
            e.preventDefault();
            e.returnValue = '';
        }
    });
</script>
</body>
</html>