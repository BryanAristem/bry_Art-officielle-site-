<?php
// Connexion BDD
$host = 'localhost';
$dbname = 'galerie_art';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erreur : " . $e->getMessage());
}

$message = '';
$message_type = ''; // 'success' ou 'error'

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titre = trim($_POST['titre']);
    $theme = trim($_POST['theme']);
    $description = trim($_POST['description']);
    $date = $_POST['date'];

    $uploadOk = 1;
    $target_dir = "uploads/";
    if (!is_dir($target_dir)) mkdir($target_dir, 0755, true);

    $image_name = basename($_FILES["image"]["name"]);
    $image_ext = strtolower(pathinfo($image_name, PATHINFO_EXTENSION));
    $new_name = uniqid('oeuvre_') . '.' . $image_ext;
    $target_file = $target_dir . $new_name;

    // Vérifications
    if ($_FILES["image"]["size"] > 5000000) {
        $message = "Image trop lourde (max 5 Mo).";
        $uploadOk = 0;
        $message_type = 'error';
    }
    if (!in_array($image_ext, ['jpg', 'jpeg', 'png', 'gif'])) {
        $message = "Seuls JPG, JPEG, PNG & GIF sont autorisés.";
        $uploadOk = 0;
        $message_type = 'error';
    }

    if ($uploadOk && move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
        $stmt = $pdo->prepare("INSERT INTO oeuvres (titre, theme, description, date_creation, image_path) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$titre, $theme, $description, $date, $target_file]);
        $message = "L'œuvre a été ajoutée avec succès !";
        $message_type = 'success';

        // Réinitialiser le formulaire
        $_POST = [];
        $_FILES = [];
    } else if ($uploadOk) {
        $message = "Erreur lors de l'upload de l'image.";
        $message_type = 'error';
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter une Œuvre | Bry_Art</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Lato:wght@300;400;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --primary: #2c3e50;
            --secondary: #34495e;
            --accent: #e67e22;
            --success: #27ae60;
            --error: #e74c3c;
            --light: #ecf0f1;
            --dark: #1a1a1a;
            --cream: #f8f5f0;
        }

        body {
            font-family: 'Lato', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
            position: relative;
        }

        /* Overlay artistique */
        body::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: 
                radial-gradient(circle at 20% 50%, rgba(255, 255, 255, 0.1) 0%, transparent 50%),
                radial-gradient(circle at 80% 80%, rgba(255, 255, 255, 0.08) 0%, transparent 50%);
            pointer-events: none;
        }

        .form-wrapper {
            position: relative;
            z-index: 1;
            width: 100%;
            max-width: 600px;
        }

        .form-container {
            background: white;
            padding: 50px 45px;
            border-radius: 25px;
            box-shadow: 
                0 20px 60px rgba(0, 0, 0, 0.3),
                0 0 0 1px rgba(255, 255, 255, 0.1);
            position: relative;
            overflow: hidden;
        }

        /* Accent décoratif en haut */
        .form-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 5px;
            background: linear-gradient(90deg, #e67e22, #f39c12, #e67e22);
        }

        .logo-section {
            text-align: center;
            margin-bottom: 35px;
        }

        .logo-section h2 {
            font-family: 'Playfair Display', serif;
            font-size: 2.8rem;
            font-weight: 700;
            color: var(--primary);
            margin-bottom: 8px;
            letter-spacing: -1px;
        }

        .logo-section .subtitle {
            font-size: 1rem;
            color: #95a5a6;
            font-weight: 300;
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        /* Message de succès / erreur */
        .message {
            padding: 18px 25px;
            border-radius: 12px;
            margin-bottom: 30px;
            font-weight: 500;
            font-size: 0.95rem;
            display: flex;
            align-items: center;
            gap: 12px;
            animation: slideDown 0.5s ease;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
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

        .message::before {
            font-size: 1.5rem;
        }

        .message.success {
            background: #d5f4e6;
            color: #27ae60;
            border-left: 4px solid #27ae60;
        }

        .message.success::before {
            content: '✓';
        }

        .message.error {
            background: #fadbd8;
            color: #e74c3c;
            border-left: 4px solid #e74c3c;
        }

        .message.error::before {
            content: '✕';
        }

        /* Formulaire */
        form {
            display: flex;
            flex-direction: column;
            gap: 25px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        label {
            font-weight: 600;
            color: var(--primary);
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        label::before {
            content: '';
            width: 3px;
            height: 18px;
            background: var(--accent);
            border-radius: 2px;
        }

        input[type="text"],
        input[type="date"],
        textarea {
            width: 100%;
            padding: 15px 18px;
            border: 2px solid #e0e0e0;
            border-radius: 12px;
            font-family: 'Lato', sans-serif;
            font-size: 1rem;
            color: var(--primary);
            background: white;
            transition: all 0.3s ease;
        }

        input[type="text"]:focus,
        input[type="date"]:focus,
        textarea:focus {
            outline: none;
            border-color: var(--accent);
            box-shadow: 0 0 0 4px rgba(230, 126, 34, 0.1);
        }

        textarea {
            resize: vertical;
            min-height: 120px;
            font-family: 'Lato', sans-serif;
        }

        /* Input file personnalisé */
        .file-input-wrapper {
            position: relative;
            overflow: hidden;
            display: inline-block;
            width: 100%;
        }

        .file-input-wrapper input[type="file"] {
            position: absolute;
            left: -9999px;
        }

        .file-label {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            padding: 15px 20px;
            background: #f8f9fa;
            border: 2px dashed #bdc3c7;
            border-radius: 12px;
            cursor: pointer;
            transition: all 0.3s ease;
            font-weight: 500;
            color: #7f8c8d;
        }

        .file-label:hover {
            background: #ecf0f1;
            border-color: var(--accent);
            color: var(--accent);
        }

        .file-label::before {
            content: '📁';
            font-size: 1.5rem;
        }

        .file-label.has-file {
            background: rgba(230, 126, 34, 0.1);
            border-color: var(--accent);
            color: var(--accent);
        }

        .file-label.has-file::before {
            content: '✓';
        }

        /* Bouton d'envoi */
        .submit-btn {
            padding: 16px 35px;
            background: linear-gradient(135deg, #e67e22, #d35400);
            color: white;
            border: none;
            border-radius: 12px;
            font-family: 'Lato', sans-serif;
            font-size: 1.1rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(230, 126, 34, 0.3);
            margin-top: 10px;
        }

        .submit-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(230, 126, 34, 0.4);
        }

        .submit-btn:active {
            transform: translateY(0);
        }

        /* Lien retour */
        .back-link {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            margin-top: 25px;
            color: #7f8c8d;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .back-link::before {
            content: '←';
            font-size: 1.2rem;
            transition: transform 0.3s ease;
        }

        .back-link:hover {
            color: var(--primary);
        }

        .back-link:hover::before {
            transform: translateX(-5px);
        }

        /* Indicateur de chargement */
        .loading {
            pointer-events: none;
            opacity: 0.7;
        }

        .loading .submit-btn::after {
            content: '';
            width: 15px;
            height: 15px;
            border: 2px solid white;
            border-top-color: transparent;
            border-radius: 50%;
            display: inline-block;
            animation: spin 0.8s linear infinite;
            margin-left: 10px;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        /* Responsive */
        @media (max-width: 768px) {
            .form-container {
                padding: 35px 25px;
            }

            .logo-section h2 {
                font-size: 2.2rem;
            }

            .logo-section .subtitle {
                font-size: 0.85rem;
            }

            input[type="text"],
            input[type="date"],
            textarea {
                padding: 13px 15px;
            }

            .submit-btn {
                padding: 14px 30px;
                font-size: 1rem;
            }
        }

        /* Tooltip */
        [data-tooltip] {
            position: relative;
        }

        [data-tooltip]::after {
            content: attr(data-tooltip);
            position: absolute;
            bottom: 100%;
            left: 50%;
            transform: translateX(-50%) translateY(-5px);
            padding: 8px 12px;
            background: var(--primary);
            color: white;
            border-radius: 6px;
            font-size: 0.8rem;
            white-space: nowrap;
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.3s ease;
        }

        [data-tooltip]:hover::after {
            opacity: 1;
        }
    </style>
</head>
<body>

<div class="form-wrapper">
    <div class="form-container">
        <!-- Logo / En-tête -->
        <div class="logo-section">
            <h2>Bry_Art</h2>
            <p class="subtitle">Ajouter une Nouvelle Œuvre</p>
        </div>

        <!-- Message dynamique -->
        <?php if ($message): ?>
            <div class="message <?= $message_type ?>" id="msg">
                <?= htmlspecialchars($message) ?>
            </div>
        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data" id="artworkForm">
            <!-- Titre -->
            <div class="form-group">
                <label for="titre">Titre de l'œuvre</label>
                <input 
                    type="text" 
                    id="titre" 
                    name="titre" 
                    placeholder="Ex: Coucher de soleil sur l'océan" 
                    value="<?= htmlspecialchars($_POST['titre'] ?? '') ?>" 
                    required
                >
            </div>

            <!-- Thème -->
            <div class="form-group">
                <label for="theme">Thème</label>
                <input 
                    type="text" 
                    id="theme" 
                    name="theme" 
                    placeholder="Ex: Nature, Abstrait, Portrait..." 
                    value="<?= htmlspecialchars($_POST['theme'] ?? '') ?>" 
                    required
                >
            </div>

            <!-- Description -->
            <div class="form-group">
                <label for="description">Description</label>
                <textarea 
                    id="description" 
                    name="description" 
                    placeholder="Parlez de votre œuvre, son inspiration, les techniques utilisées..."
                ><?= htmlspecialchars($_POST['description'] ?? '') ?></textarea>
            </div>

            <!-- Date -->
            <div class="form-group">
                <label for="date">Date de création</label>
                <input 
                    type="date" 
                    id="date" 
                    name="date" 
                    value="<?= htmlspecialchars($_POST['date'] ?? date('Y-m-d')) ?>" 
                    required
                >
            </div>

            <!-- Image -->
            <div class="form-group">
                <label for="image">Image de l'œuvre</label>
                <div class="file-input-wrapper">
                    <input 
                        type="file" 
                        id="image" 
                        name="image" 
                        accept="image/*" 
                        required
                    >
                    <label for="image" class="file-label" id="fileLabel">
                        Choisir une image (JPG, PNG, GIF)
                    </label>
                </div>
            </div>

            <!-- Bouton d'envoi -->
            <button type="submit" class="submit-btn">
                Ajouter l'Œuvre
            </button>
        </form>

        <!-- Lien retour -->
        <a href="Dash.php" class="back-link">Retour au tableau de bord</a>
    </div>
</div>

<script>
    // Gestion du message (disparition après 5 secondes)
    const msg = document.getElementById('msg');
    if (msg) {
        setTimeout(() => {
            msg.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
            msg.style.opacity = '0';
            msg.style.transform = 'translateY(-10px)';
            setTimeout(() => {
                msg.style.display = 'none';
            }, 500);
        }, 5000);
    }

    // Gestion du label du fichier
    const fileInput = document.getElementById('image');
    const fileLabel = document.getElementById('fileLabel');

    fileInput.addEventListener('change', function() {
        if (this.files && this.files[0]) {
            const fileName = this.files[0].name;
            fileLabel.textContent = fileName;
            fileLabel.classList.add('has-file');
        } else {
            fileLabel.textContent = 'Choisir une image (JPG, PNG, GIF)';
            fileLabel.classList.remove('has-file');
        }
    });

    // Animation de chargement lors de la soumission
    const form = document.getElementById('artworkForm');
    form.addEventListener('submit', function() {
        form.classList.add('loading');
    });

    // Auto-resize du textarea
    const textarea = document.getElementById('description');
    textarea.addEventListener('input', function() {
        this.style.height = 'auto';
        this.style.height = (this.scrollHeight) + 'px';
    });
</script>

</body>
</html>