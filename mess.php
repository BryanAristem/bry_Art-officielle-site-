<?php
// === Connexion BDD ===
try {
    $pdo = new PDO("mysql:host=localhost;dbname=galerie_art;charset=utf8mb4", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
}

$message = '';

// === SUPPRESSION ===
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $pdo->prepare("DELETE FROM messages WHERE id = ?")->execute([$id]);
    $message = "Message supprimé avec succès !";
}

// === Récupérer les messages ===
$stmt = $pdo->query("SELECT * FROM messages ORDER BY date_ajout DESC");
$messages = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Messages</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Great+Vibes&family=Bebas+Neue&display=swap">
    <style>
        body {
            font-family: 'Great Vibes', cursive;
            background: #000;
            color: #ffd700;
            margin: 0;
            padding: 20px;
            min-height: 100vh;
            position: relative;
        }
        body::before {
            content: '';
            position: absolute;
            top: 0; left: 0; width: 100%; height: 100%;
            background: linear-gradient(135deg, rgba(0, 64, 32, 0.2), rgba(0, 128, 64, 0.3));
            z-index: -1;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
            position: relative;
            z-index: 2;
        }
        h1 {
            text-align: center;
            font-family: 'Bebas Neue', sans-serif;
            font-size: 2.5rem;
            margin-bottom: 20px;
            color: #ffe066;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background: rgba(255,255,255,0.1);
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 0 20px rgba(255,215,0,0.3);
        }
        th {
            background: rgba(0,0,0,0.7);
            padding: 15px;
            font-family: 'Bebas Neue', sans-serif;
            font-size: 1.2rem;
            text-align: left;
        }
        td {
            padding: 12px 15px;
            border-bottom: 1px solid rgba(255,215,0,0.2);
            vertical-align: top;
        }
        tr {
            transition: background 0.3s;
            cursor: pointer;
        }
        tr:hover {
            background: rgba(255,215,0,0.1);
        }
        .email {
            color: #ffe066;
            font-weight: bold;
        }
        .date {
            font-size: 0.9rem;
            color: #ccc;
        }

        /* === MODALE === */
        .modal {
            display: none;
            position: fixed;
            top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(0,0,0,0.9);
            z-index: 1000;
            justify-content: center;
            align-items: center;
        }
        .modal-content {
            background: #111;
            border-radius: 20px;
            width: 90%;
            max-width: 800px;
            display: flex;
            overflow: hidden;
            box-shadow: 0 0 30px rgba(255,215,0,0.6);
            color: #ffd700;
        }
        .modal-left {
            width: 50%;
            padding: 25px;
            background: rgba(0,0,0,0.8);
            border-right: 1px solid rgba(255,215,0,0.3);
            overflow-y: auto;
            max-height: 70vh;
        }
        .modal-right {
            width: 50%;
            padding: 25px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            gap: 15px;
        }
        .modal-left p {
            margin: 0 0 15px;
            line-height: 1.6;
            word-wrap: break-word;
        }
        .close {
            position: absolute;
            top: 15px;
            right: 20px;
            font-size: 2rem;
            color: #ffd700;
            cursor: pointer;
        }
        .btn {
            padding: 12px 20px;
            border: none;
            border-radius: 10px;
            font-family: 'Bebas Neue', sans-serif;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s;
        }
        .btn-copy {
            background: #4CAF50;
            color: white;
        }
        .btn-copy:hover {
            background: #45a049;
            transform: translateY(-2px);
        }
        .btn-delete {
            background: #f44336;
            color: white;
        }
        .btn-delete:hover {
            background: #d32f2f;
            transform: translateY(-2px);
        }

        /* === MESSAGE DE SUCCÈS === */
        .success-msg {
            position: fixed;
            top: 20px;
            left: 50%;
            transform: translateX(-50%);
            background: #4CAF50;
            color: white;
            padding: 15px 30px;
            border-radius: 10px;
            font-family: 'Bebas Neue', sans-serif;
            font-weight: bold;
            z-index: 1000;
            opacity: 0;
            transition: opacity 0.5s;
        }
        .success-msg.show {
            opacity: 1;
        }

        @media (max-width: 768px) {
            .modal-content {
                flex-direction: column;
                max-height: 80vh;
            }
            .modal-left, .modal-right {
                width: 100%;
            }
            .modal-left {
                max-height: 40vh;
                border-right: none;
                border-bottom: 1px solid rgba(255,215,0,0.3);
            }
        }
    </style>
</head>
<body>

<div class="container">
    <h1>Messages Reçus</h1>

    <!-- Message de succès -->
    <?php if ($message): ?>
        <div class="success-msg show" id="msg"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <!-- Tableau -->
    <table>
        <thead>
            <tr>
                <th>Date</th>
                <th>Nom</th>
                <th>Email</th>
                <th>Aperçu du message</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($messages as $m): ?>
                <tr class="msg-row" ondblclick="openModal(<?= htmlspecialchars(json_encode($m)) ?>)">
                    <td class="date"><?= date('d/m/Y H:i', strtotime($m['date_ajout'])) ?></td>
                    <td><?= htmlspecialchars($m['nom']) ?></td>
                    <td class="email"><?= htmlspecialchars($m['email']) ?></td>
                    <td><?= htmlspecialchars(substr($m['message'], 0, 80)) ?>...</td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<!-- === MODALE === -->
<div class="modal" id="msgModal">
    <div class="modal-content">
        <span class="close" onclick="closeModal()">×</span>
        <div class="modal-left">
            <p id="modalMessage"></p>
        </div>
        <div class="modal-right">
            <p><strong>De :</strong> <span id="modalNom"></span></p>
            <p><strong>Email :</strong> <span id="modalEmail"></span></p>
            <p><strong>Date :</strong> <span id="modalDate"></span></p>
            <button class="btn btn-copy" onclick="copyEmail()">Copier l'email</button>
            <button class="btn btn-delete" onclick="confirmDelete()">Supprimer</button>
        </div>
    </div>
</div>

<script>
    let currentMsg = null;

    // Ouvrir la modale
    function openModal(msg) {
        currentMsg = msg;
        document.getElementById('modalMessage').textContent = msg.message;
        document.getElementById('modalNom').textContent = msg.nom;
        document.getElementById('modalEmail').textContent = msg.email;
        document.getElementById('modalDate').textContent = new Date(msg.date_ajout).toLocaleString('fr-FR');
        document.getElementById('msgModal').style.display = 'flex';
    }

    // Fermer la modale
    function closeModal() {
        document.getElementById('msgModal').style.display = 'none';
    }

    // Copier l'email
    function copyEmail() {
        navigator.clipboard.writeText(currentMsg.email).then(() => {
            alert('Email copié dans le presse-papiers !');
        });
    }

    // Confirmer suppression
    function confirmDelete() {
        if (confirm('Supprimer ce message ? Cette action est irréversible.')) {
            window.location.href = `admin_messages.php?delete=${currentMsg.id}`;
        }
    }

    // Fermer en cliquant dehors
    window.onclick = function(e) {
        const modal = document.getElementById('msgModal');
        if (e.target === modal) closeModal();
    }

    // Message disparaît après 5s
    const msg = document.getElementById('msg');
    if (msg) {
        setTimeout(() => {
            msg.classList.remove('show');
            setTimeout(() => msg.remove(), 500);
        }, 5000);
    }
</script>

</body>
</html>