<?php
// === Connexion BDD ===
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

// === SUPPRESSION ===
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $pdo->prepare("SELECT image_path FROM oeuvres WHERE id = ?");
    $stmt->execute([$id]);
    $oeuvre = $stmt->fetch();

    if ($oeuvre) {
        // Supprimer l'image
        if (file_exists($oeuvre['image_path'])) {
            unlink($oeuvre['image_path']);
        }
        // Supprimer en BDD
        $pdo->prepare("DELETE FROM oeuvres WHERE id = ?")->execute([$id]);
        $message = "Œuvre supprimée avec succès.";
    }
}

// === MODIFICATION ===
if ($_POST['action'] ?? '' === 'update') {
    $id = (int)$_POST['id'];
    $titre = trim($_POST['titre']);
    $theme = trim($_POST['theme']);
    $description = trim($_POST['description']);
    $date = $_POST['date'];

    $sql = "UPDATE oeuvres SET titre = ?, theme = ?, description = ?, date_creation = ? WHERE id = ?";
    $pdo->prepare($sql)->execute([$titre, $theme, $description, $date, $id]);
    $message = "Œuvre modifiée avec succès.";
}

// Récupérer toutes les œuvres
$stmt = $pdo->query("SELECT * FROM oeuvres ORDER BY date_ajout DESC");
$oeuvres = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Gestion des Œuvres | Bry_Art</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700;900&family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --primary: #00ff88;
            --secondary: #00d4ff;
            --accent: #ff00ff;
            --dark: #0a0e27;
            --darker: #050811;
            --light: #e0e0e0;
            --glow: rgba(0, 255, 136, 0.4);
            --success: #00ff88;
            --danger: #ff0050;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: var(--darker);
            color: var(--light);
            min-height: 100vh;
            position: relative;
            overflow-x: hidden;
        }

        /* Background animé */
        .bg-animation {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 0;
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

        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 40px 20px 100px;
            position: relative;
            z-index: 2;
        }

        /* Header */
        .header {
            text-align: center;
            margin-bottom: 50px;
        }

        h1 {
            font-family: 'Orbitron', sans-serif;
            font-size: clamp(2rem, 6vw, 3.5rem);
            font-weight: 900;
            background: linear-gradient(135deg, var(--primary), var(--secondary), var(--accent));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 15px;
            animation: glow 3s ease-in-out infinite;
            letter-spacing: 3px;
            text-transform: uppercase;
        }

        @keyframes glow {
            0%, 100% { filter: drop-shadow(0 0 20px var(--glow)); }
            50% { filter: drop-shadow(0 0 40px var(--glow)); }
        }

        .header p {
            color: var(--secondary);
            font-size: 1.1rem;
            font-weight: 300;
            letter-spacing: 2px;
        }

        /* Bouton Ajouter */
        .btn-add {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: var(--darker);
            padding: 15px 35px;
            border-radius: 50px;
            text-decoration: none;
            font-family: 'Orbitron', sans-serif;
            font-weight: 700;
            font-size: 1rem;
            text-transform: uppercase;
            letter-spacing: 2px;
            margin-bottom: 30px;
            transition: all 0.3s ease;
            box-shadow: 0 10px 30px rgba(0, 255, 136, 0.3);
        }

        .btn-add::before {
            content: '+';
            font-size: 1.5rem;
            font-weight: 900;
        }

        .btn-add:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(0, 255, 136, 0.5);
        }

        /* Bouton Retour */
        .btn-back {
            position: fixed;
            bottom: 40px;
            left: 40px;
            background: rgba(0, 255, 136, 0.1);
            backdrop-filter: blur(20px);
            border: 2px solid rgba(0, 255, 136, 0.3);
            padding: 15px 30px;
            border-radius: 50px;
            color: var(--primary);
            text-decoration: none;
            font-family: 'Orbitron', sans-serif;
            font-weight: 700;
            font-size: 1rem;
            text-transform: uppercase;
            letter-spacing: 2px;
            display: flex;
            align-items: center;
            gap: 12px;
            z-index: 999;
            transition: all 0.3s ease;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.3);
        }

        .btn-back::before {
            content: '←';
            font-size: 1.4rem;
            transition: transform 0.3s ease;
        }

        .btn-back:hover {
            background: rgba(0, 255, 136, 0.2);
            border-color: var(--primary);
            transform: translateX(-10px);
            box-shadow: 0 15px 50px rgba(0, 255, 136, 0.4);
        }

        .btn-back:hover::before {
            transform: translateX(-5px);
        }

        /* Tableau moderne */
        .table-container {
            background: rgba(255, 255, 255, 0.03);
            backdrop-filter: blur(10px);
            border-radius: 25px;
            padding: 30px;
            border: 1px solid rgba(0, 255, 136, 0.2);
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead {
            background: rgba(0, 255, 136, 0.1);
            border-radius: 15px;
        }

        th {
            padding: 20px 15px;
            font-family: 'Orbitron', sans-serif;
            font-size: 0.95rem;
            font-weight: 700;
            color: var(--primary);
            text-transform: uppercase;
            letter-spacing: 1px;
            border-bottom: 2px solid rgba(0, 255, 136, 0.3);
        }

        tbody tr {
            transition: all 0.3s ease;
            cursor: pointer;
            border-bottom: 1px solid rgba(0, 255, 136, 0.1);
        }

        tbody tr:hover {
            background: rgba(0, 255, 136, 0.1);
            transform: scale(1.01);
        }

        td {
            padding: 15px;
            text-align: center;
            color: var(--light);
            font-weight: 300;
        }

        td img {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 15px;
            border: 2px solid rgba(0, 255, 136, 0.3);
            transition: all 0.3s ease;
        }

        td img:hover {
            transform: scale(1.5);
            box-shadow: 0 10px 40px rgba(0, 255, 136, 0.5);
        }

        /* Message de confirmation */
        .message {
            position: fixed;
            top: 30px;
            left: 50%;
            transform: translateX(-50%);
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: var(--darker);
            padding: 15px 35px;
            border-radius: 50px;
            font-family: 'Orbitron', sans-serif;
            font-weight: 700;
            font-size: 1rem;
            z-index: 1000;
            box-shadow: 0 10px 40px rgba(0, 255, 136, 0.5);
            animation: slideDown 0.5s ease;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateX(-50%) translateY(-50px);
            }
            to {
                opacity: 1;
                transform: translateX(-50%) translateY(0);
            }
        }

        /* Modale Admin */
        .admin-modal {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.95);
            backdrop-filter: blur(10px);
            z-index: 1000;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .admin-modal-content {
            background: rgba(10, 14, 39, 0.95);
            backdrop-filter: blur(30px);
            padding: 40px;
            border-radius: 30px;
            width: 90%;
            max-width: 700px;
            max-height: 90vh;
            overflow-y: auto;
            color: var(--light);
            position: relative;
            border: 2px solid rgba(0, 255, 136, 0.3);
            box-shadow: 0 30px 80px rgba(0, 0, 0, 0.8);
            animation: modalSlideUp 0.4s ease;
        }

        @keyframes modalSlideUp {
            from {
                opacity: 0;
                transform: translateY(50px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .admin-close {
            position: absolute;
            top: 20px;
            right: 20px;
            width: 50px;
            height: 50px;
            background: rgba(255, 0, 80, 0.1);
            border: 2px solid rgba(255, 0, 80, 0.3);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            cursor: pointer;
            color: var(--danger);
            transition: all 0.3s ease;
        }

        .admin-close:hover {
            background: rgba(255, 0, 80, 0.2);
            border-color: var(--danger);
            transform: rotate(90deg);
            box-shadow: 0 0 30px rgba(255, 0, 80, 0.5);
        }

        #modalView h2 {
            font-family: 'Orbitron', sans-serif;
            font-size: 2.2rem;
            font-weight: 900;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 25px;
            text-transform: uppercase;
            letter-spacing: 2px;
            text-align: center;
        }

        .admin-image {
            width: 200px;
            height: 200px;
            object-fit: cover;
            border-radius: 20px;
            margin: 20px auto;
            display: block;
            border: 3px solid rgba(0, 255, 136, 0.3);
            box-shadow: 0 15px 50px rgba(0, 255, 136, 0.3);
        }

        #modalView p {
            margin: 15px 0;
            padding: 15px;
            background: rgba(0, 255, 136, 0.05);
            border-left: 3px solid var(--primary);
            border-radius: 10px;
            font-size: 1rem;
            line-height: 1.6;
        }

        #modalView p strong {
            color: var(--secondary);
            font-family: 'Orbitron', sans-serif;
            font-weight: 700;
            text-transform: uppercase;
            font-size: 0.9rem;
            letter-spacing: 1px;
        }

        .admin-actions {
            display: flex;
            gap: 15px;
            justify-content: center;
            margin-top: 30px;
            flex-wrap: wrap;
        }

        .btn {
            padding: 12px 30px;
            border: none;
            border-radius: 50px;
            cursor: pointer;
            font-family: 'Orbitron', sans-serif;
            font-weight: 700;
            font-size: 0.95rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: all 0.3s ease;
        }

        .btn-edit {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: var(--darker);
        }

        .btn-edit:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(0, 255, 136, 0.5);
        }

        .btn-delete {
            background: rgba(255, 0, 80, 0.2);
            color: var(--danger);
            border: 2px solid var(--danger);
        }

        .btn-delete:hover {
            background: rgba(255, 0, 80, 0.3);
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(255, 0, 80, 0.5);
        }

        .btn-save {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: var(--darker);
        }

        .btn-save:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(0, 255, 136, 0.5);
        }

        .btn-cancel {
            background: rgba(255, 255, 255, 0.1);
            color: var(--light);
            border: 2px solid rgba(255, 255, 255, 0.3);
        }

        .btn-cancel:hover {
            background: rgba(255, 255, 255, 0.2);
            transform: translateY(-3px);
        }

        /* Formulaire d'édition */
        .edit-form {
            display: none;
            margin-top: 20px;
        }

        .edit-form input,
        .edit-form textarea {
            width: 100%;
            padding: 15px 20px;
            margin: 10px 0;
            border-radius: 12px;
            border: 1px solid rgba(0, 255, 136, 0.3);
            background: rgba(255, 255, 255, 0.05);
            color: var(--light);
            font-family: 'Poppins', sans-serif;
            font-size: 1rem;
            transition: all 0.3s ease;
        }

        .edit-form input:focus,
        .edit-form textarea:focus {
            outline: none;
            border-color: var(--primary);
            background: rgba(0, 255, 136, 0.05);
            box-shadow: 0 0 20px rgba(0, 255, 136, 0.2);
        }

        .edit-form textarea {
            height: 120px;
            resize: vertical;
        }

        .edit-form label {
            display: block;
            color: var(--secondary);
            font-family: 'Orbitron', sans-serif;
            font-weight: 600;
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-top: 15px;
            margin-bottom: 5px;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .container {
                padding: 30px 15px 120px;
            }

            h1 {
                font-size: 2rem;
                letter-spacing: 2px;
            }

            .table-container {
                padding: 20px;
            }

            th, td {
                padding: 10px 8px;
                font-size: 0.85rem;
            }

            td img {
                width: 60px;
                height: 60px;
            }

            .admin-modal-content {
                padding: 30px 20px;
            }

            .admin-image {
                width: 150px;
                height: 150px;
            }

            .btn {
                padding: 10px 20px;
                font-size: 0.85rem;
            }

            .btn-back {
                bottom: 30px;
                left: 20px;
                padding: 12px 25px;
                font-size: 0.9rem;
            }
        }

        /* Scrollbar personnalisée */
        ::-webkit-scrollbar {
            width: 10px;
        }

        ::-webkit-scrollbar-track {
            background: rgba(255, 255, 255, 0.05);
        }

        ::-webkit-scrollbar-thumb {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            border-radius: 10px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: var(--primary);
        }
    </style>
</head>
<body>

    <!-- Background animé -->
    <div class="bg-animation"></div>
    <div class="grid-overlay"></div>

    <div class="container">
        <!-- Header -->
        <div class="header">
            <h1>Gestion des Œuvres</h1>
            <p>Bry_Art • Administration</p>
        </div>

        <a href="Formulaire.php" class="btn-add">Ajouter une Œuvre</a>

        <!-- Message -->
        <?php if ($message): ?>
            <div class="message" id="msg"><?= htmlspecialchars($message) ?></div>
        <?php endif; ?>

        <!-- Tableau -->
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Image</th>
                        <th>Titre</th>
                        <th>Thème</th>
                        <th>Date Création</th>
                        <th>Date Ajout</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($oeuvres as $o): ?>
                        <tr class="oeuvre-row" ondblclick="openAdminModal(<?= htmlspecialchars(json_encode($o)) ?>)">
                            <td><?= $o['id'] ?></td>
                            <td><img src="<?= htmlspecialchars($o['image_path']) ?>" alt="<?= htmlspecialchars($o['titre']) ?>"></td>
                            <td><?= htmlspecialchars($o['titre']) ?></td>
                            <td><?= htmlspecialchars($o['theme']) ?></td>
                            <td><?= date('d/m/Y', strtotime($o['date_creation'])) ?></td>
                            <td><?= date('d/m/Y H:i', strtotime($o['date_ajout'])) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Bouton Retour -->
    <a href="Admin" class="btn-back">Retour</a>

    <!-- === MODALE ADMIN === -->
    <div class="admin-modal" id="adminModal">
        <div class="admin-modal-content">
            <span class="admin-close" onclick="closeAdminModal()">×</span>

            <div id="modalView">
                <h2 id="modalTitre"></h2>
                <img id="modalImage" class="admin-image" src="" alt="">
                <p><strong>Thème :</strong> <span id="modalTheme"></span></p>
                <p><strong>Date de création :</strong> <span id="modalDate"></span></p>
                <p><strong>Description :</strong><br><span id="modalDesc"></span></p>

                <div class="admin-actions">
                    <button class="btn btn-edit" onclick="enableEdit()">Modifier</button>
                    <button class="btn btn-delete" onclick="confirmDelete()">Supprimer</button>
                </div>
            </div>

            <!-- Formulaire de modification -->
            <form method="POST" class="edit-form" id="editForm">
                <input type="hidden" name="id" id="editId">
                
                <label for="editTitre">Titre</label>
                <input type="text" name="titre" id="editTitre" required>
                
                <label for="editTheme">Thème</label>
                <input type="text" name="theme" id="editTheme" required>
                
                <label for="editDate">Date de création</label>
                <input type="date" name="date" id="editDate" required>
                
                <label for="editDesc">Description</label>
                <textarea name="description" id="editDesc"></textarea>
                
                <div class="admin-actions">
                    <button type="submit" name="action" value="update" class="btn btn-save">Enregistrer</button>
                    <button type="button" class="btn btn-cancel" onclick="cancelEdit()">Annuler</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        const modal = document.getElementById('adminModal');
        const modalView = document.getElementById('modalView');
        const editForm = document.getElementById('editForm');
        let currentOeuvre = null;

        // Ouvrir la modale au double-clic
        function openAdminModal(oeuvre) {
            currentOeuvre = oeuvre;
            document.getElementById('modalTitre').textContent = oeuvre.titre;
            document.getElementById('modalImage').src = oeuvre.image_path;
            document.getElementById('modalTheme').textContent = oeuvre.theme;
            document.getElementById('modalDate').textContent = formatDate(oeuvre.date_creation);
            document.getElementById('modalDesc').textContent = oeuvre.description || 'Aucune description';

            modalView.style.display = 'block';
            editForm.style.display = 'none';
            modal.style.display = 'flex';
        }

        // Fermer la modale
        function closeAdminModal() {
            modal.style.display = 'none';
        }

        // Activer le mode édition
        function enableEdit() {
            document.getElementById('editId').value = currentOeuvre.id;
            document.getElementById('editTitre').value = currentOeuvre.titre;
            document.getElementById('editTheme').value = currentOeuvre.theme;
            document.getElementById('editDate').value = currentOeuvre.date_creation;
            document.getElementById('editDesc').value = currentOeuvre.description || '';

            modalView.style.display = 'none';
            editForm.style.display = 'block';
        }

        // Annuler l'édition
        function cancelEdit() {
            editForm.style.display = 'none';
            modalView.style.display = 'block';
        }

        // Confirmer suppression
        function confirmDelete() {
            if (confirm("⚠️ Supprimer cette œuvre ? Cette action est irréversible.")) {
                window.location.href = `?delete=${currentOeuvre.id}`;
            }
        }

        // Format date
        function formatDate(dateStr) {
            const d = new Date(dateStr);
            const day = String(d.getDate()).padStart(2, '0');
            const month = String(d.getMonth() + 1).padStart(2, '0');
            const year = d.getFullYear();
            return `${day}/${month}/${year}`;
        }

        // Fermer modale en cliquant dehors
        modal.addEventListener('click', (e) => {
            if (e.target === modal) closeAdminModal();
        });

        // Fermer avec la touche Échap
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && modal.style.display === 'flex') {
                closeAdminModal();
            }
        });

        // Message disparaît après 5 secondes
        const msg = document.getElementById('msg');
        if (msg) {
            setTimeout(() => {
                msg.style.transition = 'opacity 0.5s ease';
                msg.style.opacity = '0';
                setTimeout(() => msg.remove(), 500);
            }, 5000);
        }
    </script>

</body>
</html>