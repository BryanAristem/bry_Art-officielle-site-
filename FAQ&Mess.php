<?php
// Configuration
$message_envoye = false;
$erreur = "";

// Traitement du formulaire
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Récupération et nettoyage des données
    $nom = htmlspecialchars(trim($_POST['name']));
    $email = htmlspecialchars(trim($_POST['email']));
    $sujet = htmlspecialchars(trim($_POST['subject']));
    $message = htmlspecialchars(trim($_POST['message']));
    
    // Validation des champs
    if (empty($nom) || empty($email) || empty($sujet) || empty($message)) {
        $erreur = "Tous les champs sont obligatoires.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreur = "L'adresse email n'est pas valide.";
    } else {
        // Sauvegarde dans un fichier texte (pour environnement local)
        $destinataire = "bryartiste0001@gmail.com";
        
        // Corps du message formaté
        $corps_message = "
╔══════════════════════════════════════════════════════════╗
║          NOUVEAU MESSAGE - BRY_ART PORTFOLIO            ║
╚══════════════════════════════════════════════════════════╝

De : $nom
Email : $email
Sujet : $sujet

────────────────────────────────────────────────────────────

MESSAGE :

$message

────────────────────────────────────────────────────────────

Pour répondre, utilisez l'adresse : $email

Ce message doit être envoyé à : $destinataire
Date : " . date('d/m/Y à H:i:s') . "
        ";
        
        // Sauvegarde dans un fichier texte
        $fichier_messages = "messages_contact.txt";
        $contenu = "\n\n" . str_repeat("=", 60) . "\n";
        $contenu .= "DATE: " . date('d/m/Y à H:i:s') . "\n";
        $contenu .= $corps_message;
        
        if (file_put_contents($fichier_messages, $contenu, FILE_APPEND)) {
            $message_envoye = true;
            // Le message est sauvegardé dans messages_contact.txt
        } else {
            $erreur = "Erreur lors de l'enregistrement du message.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FAQ & Messages - Bry_Art</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Inter:wght@300;400;600&display=swap">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            color: #ffffff;
            background: #0a0a0a;
            overflow-x: hidden;
        }

        /* Hero Section */
        .hero {
            min-height: 60vh;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 150px 8% 80px;
            background: linear-gradient(135deg, #0a0a0a, #0d2818);
            isolation: isolate;
        }

        .hero::before {
            content: '';
            position: absolute;
            inset: 0;
            background: radial-gradient(circle at 50% 50%, rgba(75, 250, 52, 0.1), transparent 70%);
            z-index: -1;
        }

        .hero-content {
            text-align: center;
            max-width: 800px;
            animation: fadeInUp 0.8s ease;
        }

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

        .hero-title {
            font-family: 'Playfair Display', serif;
            font-size: clamp(3rem, 6vw, 5rem);
            font-weight: 700;
            line-height: 1.1;
            margin-bottom: 20px;
            background: linear-gradient(135deg, #4bfa34, #90ff7e);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            text-shadow: 0 0 40px rgba(75, 250, 52, 0.3);
        }

        .hero-subtitle {
            font-size: clamp(1rem, 2vw, 1.3rem);
            color: #ccf7ce;
            font-weight: 300;
            letter-spacing: 1px;
        }

        /* Main Container */
        .main-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 8% 100px;
        }

        /* Section Tabs */
        .section-tabs {
            display: flex;
            gap: 20px;
            justify-content: center;
            margin-bottom: 80px;
            flex-wrap: wrap;
        }

        .tab-button {
            padding: 15px 40px;
            background: rgba(75, 250, 52, 0.1);
            border: 2px solid rgba(75, 250, 52, 0.3);
            border-radius: 50px;
            color: #ccf7ce;
            font-weight: 600;
            font-size: 1.1rem;
            cursor: pointer;
            transition: all 0.4s ease;
            position: relative;
            overflow: hidden;
        }

        .tab-button::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, #4bfa34, #2d9e1f);
            opacity: 0;
            transition: opacity 0.4s ease;
            z-index: -1;
        }

        .tab-button:hover,
        .tab-button.active {
            border-color: #4bfa34;
            color: #000;
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(75, 250, 52, 0.3);
        }

        .tab-button:hover::before,
        .tab-button.active::before {
            opacity: 1;
        }

        /* Content Sections */
        .content-section {
            display: none;
            animation: fadeIn 0.5s ease;
        }

        .content-section.active {
            display: block;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }
            to {
                opacity: 1;
            }
        }

        /* FAQ Section */
        .faq-container {
            max-width: 900px;
            margin: 0 auto;
        }

        .faq-intro {
            text-align: center;
            margin-bottom: 60px;
        }

        .faq-intro h2 {
            font-family: 'Playfair Display', serif;
            font-size: clamp(2rem, 4vw, 3rem);
            color: #ffffff;
            margin-bottom: 15px;
        }

        .faq-intro p {
            font-size: 1.1rem;
            color: #b8e6ba;
            font-weight: 300;
        }

        .faq-item {
            margin-bottom: 20px;
            background: rgba(75, 250, 52, 0.05);
            border: 1px solid rgba(75, 250, 52, 0.2);
            border-radius: 20px;
            overflow: hidden;
            transition: all 0.3s ease;
        }

        .faq-item:hover {
            border-color: rgba(75, 250, 52, 0.4);
            box-shadow: 0 10px 30px rgba(75, 250, 52, 0.1);
        }

        .faq-question {
            padding: 25px 30px;
            cursor: pointer;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            user-select: none;
        }

        .faq-question h3 {
            font-size: 1.2rem;
            font-weight: 600;
            color: #ffffff;
            flex: 1;
        }

        .faq-icon {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background: rgba(75, 250, 52, 0.2);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #4bfa34;
            font-size: 1.5rem;
            transition: all 0.3s ease;
            flex-shrink: 0;
        }

        .faq-item.active .faq-icon {
            transform: rotate(45deg);
            background: rgba(75, 250, 52, 0.3);
        }

        .faq-answer {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.4s ease, padding 0.4s ease;
        }

        .faq-item.active .faq-answer {
            max-height: 500px;
            padding: 0 30px 25px;
        }

        .faq-answer p {
            font-size: 1.05rem;
            line-height: 1.8;
            color: #b8e6ba;
            font-weight: 300;
        }

        /* Messages Section */
        .messages-container {
            max-width: 700px;
            margin: 0 auto;
        }

        .message-form-intro {
            text-align: center;
            margin-bottom: 50px;
        }

        .message-form-intro h2 {
            font-family: 'Playfair Display', serif;
            font-size: clamp(2rem, 4vw, 3rem);
            color: #ffffff;
            margin-bottom: 15px;
        }

        .message-form-intro p {
            font-size: 1.1rem;
            color: #b8e6ba;
            font-weight: 300;
        }

        .message-form {
            background: rgba(75, 250, 52, 0.05);
            border: 1px solid rgba(75, 250, 52, 0.2);
            border-radius: 30px;
            padding: 50px 40px;
        }

        .form-group {
            margin-bottom: 30px;
        }

        .form-label {
            display: block;
            margin-bottom: 10px;
            color: #ccf7ce;
            font-weight: 600;
            font-size: 1rem;
            letter-spacing: 0.5px;
        }

        .form-input,
        .form-textarea {
            width: 100%;
            padding: 15px 20px;
            background: rgba(10, 10, 10, 0.6);
            border: 2px solid rgba(75, 250, 52, 0.3);
            border-radius: 15px;
            color: #ffffff;
            font-size: 1rem;
            font-family: 'Inter', sans-serif;
            transition: all 0.3s ease;
            outline: none;
        }

        .form-input:focus,
        .form-textarea:focus {
            border-color: #4bfa34;
            box-shadow: 0 0 20px rgba(75, 250, 52, 0.2);
            background: rgba(10, 10, 10, 0.8);
        }

        .form-textarea {
            resize: vertical;
            min-height: 150px;
            font-family: 'Inter', sans-serif;
        }

        .form-input::placeholder,
        .form-textarea::placeholder {
            color: #8fcc91;
            opacity: 0.7;
        }

        .submit-button {
            width: 100%;
            padding: 18px 40px;
            background: linear-gradient(135deg, #4bfa34, #2d9e1f);
            color: #000;
            border: none;
            border-radius: 50px;
            font-weight: 600;
            font-size: 1.1rem;
            cursor: pointer;
            transition: all 0.4s ease;
            box-shadow: 0 10px 30px rgba(75, 250, 52, 0.3);
            margin-top: 10px;
        }

        .submit-button:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 40px rgba(75, 250, 52, 0.5);
            background: linear-gradient(135deg, #5cff45, #3ab028);
        }

        .submit-button:active {
            transform: translateY(-1px);
        }

        .success-message {
            display: none;
            position: fixed;
            top: 20px;
            left: 50%;
            transform: translateX(-50%);
            padding: 20px 40px;
            background: rgba(75, 250, 52, 0.95);
            backdrop-filter: blur(10px);
            border: 2px solid rgba(75, 250, 52, 1);
            border-radius: 15px;
            color: #000;
            font-weight: 600;
            text-align: center;
            z-index: 10000;
            box-shadow: 0 10px 40px rgba(75, 250, 52, 0.4);
            animation: slideDownFromTop 0.5s ease;
            max-width: 90%;
            width: auto;
            min-width: 300px;
        }

        .error-message {
            display: none;
            position: fixed;
            top: 20px;
            left: 50%;
            transform: translateX(-50%);
            padding: 20px 40px;
            background: rgba(250, 200, 52, 0.95);
            backdrop-filter: blur(10px);
            border: 2px solid rgba(250, 200, 52, 1);
            border-radius: 15px;
            color: #000;
            font-weight: 600;
            text-align: center;
            z-index: 10000;
            box-shadow: 0 10px 40px rgba(250, 200, 52, 0.4);
            animation: slideDownFromTop 0.5s ease;
            max-width: 90%;
            width: auto;
            min-width: 300px;
        }

        @keyframes slideDownFromTop {
            from {
                opacity: 0;
                top: -100px;
            }
            to {
                opacity: 1;
                top: 20px;
            }
        }

        .success-message.show,
        .error-message.show {
            display: block;
        }

        /* Auto-hide animation */
        @keyframes fadeOut {
            from {
                opacity: 1;
            }
            to {
                opacity: 0;
                top: -100px;
            }
        }

        /* Navigation Bar */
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
            z-index: 1000;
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

        /* Footer */
        .footer {
            background: linear-gradient(180deg, #0d2818, #061a0f);
            padding: 80px 8% 30px;
            color: #b8e6ba;
            margin-top: 100px;
            position: relative;
        }

        .footer::before {
            content: '';
            position: absolute;
            top: -100px;
            left: 0;
            right: 0;
            height: 100px;
            background: linear-gradient(to bottom, transparent, #0d2818);
        }

        .footer-container {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1.5fr;
            gap: 60px;
            margin-bottom: 60px;
        }

        .footer-brand {
            max-width: 400px;
        }

        .footer-logo {
            font-family: 'Playfair Display', serif;
            font-size: 2.5rem;
            font-weight: 700;
            background: linear-gradient(135deg, #4bfa34, #90ff7e);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 20px;
        }

        .footer-description {
            font-size: 1rem;
            line-height: 1.7;
            color: #8fcc91;
            margin-bottom: 30px;
            font-weight: 300;
        }

        .social-links {
            display: flex;
            gap: 15px;
        }

        .social-links a {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            background: rgba(75, 250, 52, 0.1);
            border: 1px solid rgba(75, 250, 52, 0.3);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #4bfa34;
            text-decoration: none;
            font-weight: 600;
            font-size: 1rem;
            transition: all 0.3s ease;
        }

        .social-links a:hover {
            background: rgba(75, 250, 52, 0.2);
            border-color: #4bfa34;
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(75, 250, 52, 0.2);
        }

        .social-icon {
            font-style: normal;
        }

        .footer-section {
            display: flex;
            flex-direction: column;
        }

        .footer-title {
            font-family: 'Playfair Display', serif;
            font-size: 1.4rem;
            font-weight: 600;
            color: #ffffff;
            margin-bottom: 25px;
            position: relative;
            padding-bottom: 15px;
        }

        .footer-title::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 40px;
            height: 2px;
            background: linear-gradient(90deg, #4bfa34, transparent);
        }

        .footer-links {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .footer-links a {
            color: #8fcc91;
            text-decoration: none;
            font-size: 1rem;
            font-weight: 300;
            transition: all 0.3s ease;
            display: inline-block;
        }

        .footer-links a:hover {
            color: #4bfa34;
            transform: translateX(5px);
        }

        .footer-contact {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 18px;
        }

        .footer-contact li {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            font-size: 1rem;
            color: #8fcc91;
            font-weight: 300;
        }

        .contact-icon {
            font-size: 1.2rem;
            color: #4bfa34;
            flex-shrink: 0;
        }

        .footer-bottom {
            padding-top: 30px;
            border-top: 1px solid rgba(75, 250, 52, 0.2);
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 20px;
        }

        .footer-bottom p {
            color: #8fcc91;
            font-size: 0.95rem;
            font-weight: 300;
        }

        .footer-legal {
            display: flex;
            gap: 30px;
            flex-wrap: wrap;
        }

        .footer-legal a {
            color: #8fcc91;
            text-decoration: none;
            font-size: 0.95rem;
            font-weight: 300;
            transition: color 0.3s ease;
        }

        .footer-legal a:hover {
            color: #4bfa34;
        }

        /* Responsive */
        @media (max-width: 1200px) {
            .footer-container {
                grid-template-columns: 1fr 1fr;
                gap: 50px;
            }
        }

        @media (max-width: 968px) {
            .hero {
                padding: 120px 5% 60px;
            }

            .main-container {
                padding: 0 5% 80px;
            }

            .nav-bar {
                bottom: 20px;
                padding: 15px 25px;
                gap: 20px;
            }

            .nav-bar a {
                font-size: 0.9rem;
            }

            .message-form {
                padding: 40px 30px;
            }
        }

        @media (max-width: 768px) {
            .footer {
                padding: 60px 5% 30px;
            }

            .footer-container {
                grid-template-columns: 1fr;
                gap: 40px;
            }

            .footer-bottom {
                flex-direction: column;
                text-align: center;
            }

            .footer-legal {
                justify-content: center;
            }

            .section-tabs {
                gap: 15px;
            }

            .tab-button {
                padding: 12px 30px;
                font-size: 1rem;
            }
        }

        @media (max-width: 600px) {
            .hero {
                padding: 100px 5% 50px;
            }

            .nav-bar {
                flex-wrap: wrap;
                justify-content: center;
                padding: 15px 20px;
                gap: 15px;
                width: 90%;
            }

            .message-form {
                padding: 30px 20px;
            }

            .faq-question {
                padding: 20px;
            }

            .faq-item.active .faq-answer {
                padding: 0 20px 20px;
            }
        }
    </style>
</head>
<body>
    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-content">
            <h1 class="hero-title">FAQ & Messages</h1>
            <p class="hero-subtitle">Questions fréquentes et contact direct</p>
        </div>
    </section>

    <!-- Success/Error Messages (Top of Page) -->
    <?php if ($message_envoye): ?>
    <div class="success-message show" id="topMessage">
        ✓ Votre message a été enregistré avec succès !
    </div>
    <?php endif; ?>

    <?php if (!empty($erreur)): ?>
    <div class="error-message show" id="topMessage">
        ⚠ <?php echo $erreur; ?>
    </div>
    <?php endif; ?>

    <!-- Main Content -->
    <div class="main-container">
        <!-- Section Tabs -->
        <div class="section-tabs">
            <button class="tab-button active" onclick="showSection('faq')">
                Questions Fréquentes
            </button>
            <button class="tab-button" onclick="showSection('messages')">
                Envoyer un Message
            </button>
        </div>

        <!-- FAQ Section -->
        <div id="faq" class="content-section active">
            <div class="faq-container">
                <div class="faq-intro">
                    <h2>Questions Fréquentes</h2>
                    <p>Trouvez rapidement les réponses à vos questions les plus courantes</p>
                </div>

                <div class="faq-item">
                    <div class="faq-question" onclick="toggleFaq(this)">
                        <h3>Quels types d'œuvres créez-vous ?</h3>
                        <div class="faq-icon">+</div>
                    </div>
                    <div class="faq-answer">
                        <p>Je crée une variété d'œuvres artistiques incluant des peintures abstraites, des compositions contemporaines et des créations mixtes. Chaque pièce est unique et raconte sa propre histoire à travers les couleurs, les textures et les émotions qu'elle évoque.</p>
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-question" onclick="toggleFaq(this)">
                        <h3>Est-il possible de commander une œuvre personnalisée ?</h3>
                        <div class="faq-icon">+</div>
                    </div>
                    <div class="faq-answer">
                        <p>Absolument ! Je propose des commissions personnalisées. Contactez-moi via le formulaire de message avec vos idées, vos préférences de couleurs et dimensions, et nous discuterons ensemble de la création d'une œuvre unique qui correspond à votre vision.</p>
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-question" onclick="toggleFaq(this)">
                        <h3>Quels sont les délais de réalisation d'une œuvre ?</h3>
                        <div class="faq-icon">+</div>
                    </div>
                    <div class="faq-answer">
                        <p>Les délais varient selon la complexité et la taille de l'œuvre. En général, comptez entre 2 à 6 semaines pour une création personnalisée. Pour les œuvres déjà disponibles dans ma galerie, la livraison peut être organisée plus rapidement.</p>
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-question" onclick="toggleFaq(this)">
                        <h3>Comment puis-je acheter une œuvre de votre galerie ?</h3>
                        <div class="faq-icon">+</div>
                    </div>
                    <div class="faq-answer">
                        <p>Parcourez ma galerie en ligne et si une œuvre vous plaît, contactez-moi directement via le formulaire de message ou par email. Je vous fournirai toutes les informations nécessaires concernant le prix, les dimensions exactes et les options de livraison.</p>
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-question" onclick="toggleFaq(this)">
                        <h3>Proposez-vous des expositions de vos œuvres ?</h3>
                        <div class="faq-icon">+</div>
                    </div>
                    <div class="faq-answer">
                        <p>Oui, je participe régulièrement à des expositions et événements artistiques. Pour rester informé de mes prochaines expositions, suivez-moi sur les réseaux sociaux ou inscrivez-vous à ma newsletter en m'envoyant un message.</p>
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-question" onclick="toggleFaq(this)">
                        <h3>Quelles sont vos sources d'inspiration ?</h3>
                        <div class="faq-icon">+</div>
                    </div>
                    <div class="faq-answer">
                        <p>Mon inspiration provient de multiples sources : la nature, les émotions humaines, les contrastes urbains, et les moments de vie quotidienne. Chaque expérience, chaque rencontre peut devenir le point de départ d'une nouvelle création artistique.</p>
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-question" onclick="toggleFaq(this)">
                        <h3>Offrez-vous des certificats d'authenticité ?</h3>
                        <div class="faq-icon">+</div>
                    </div>
                    <div class="faq-answer">
                        <p>Oui, chaque œuvre originale est accompagnée d'un certificat d'authenticité signé, incluant le titre de l'œuvre, les dimensions, la date de création et une brève description. Cela garantit l'authenticité et la valeur de votre acquisition.</p>
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-question" onclick="toggleFaq(this)">
                        <h3>Comment entretenir et conserver une œuvre d'art ?</h3>
                        <div class="faq-icon">+</div>
                    </div>
                    <div class="faq-answer">
                        <p>Pour préserver votre œuvre, évitez l'exposition directe au soleil, l'humidité excessive et les variations de température. Un dépoussiérage régulier avec un chiffon doux suffit. Je fournis des conseils spécifiques d'entretien avec chaque œuvre selon les matériaux utilisés.</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Messages Section -->
        <div id="messages" class="content-section">
            <div class="messages-container">
                <div class="message-form-intro">
                    <h2>Envoyez-moi un message</h2>
                    <p>Une question, un projet ou simplement envie d'échanger ? Je serais ravi de vous lire !</p>
                </div>

                <form class="message-form" method="POST" action="">
                    <div class="form-group">
                        <label class="form-label" for="name">Votre Nom</label>
                        <input 
                            type="text" 
                            id="name" 
                            name="name" 
                            class="form-input" 
                            placeholder="Jean Dupont"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="email">Votre Email</label>
                        <input 
                            type="email" 
                            id="email" 
                            name="email" 
                            class="form-input" 
                            placeholder="jean.dupont@exemple.com"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="subject">Sujet</label>
                        <input 
                            type="text" 
                            id="subject" 
                            name="subject" 
                            class="form-input" 
                            placeholder="Demande d'information sur une œuvre"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="message">Votre Message</label>
                        <textarea 
                            id="message" 
                            name="message" 
                            class="form-textarea" 
                            placeholder="Bonjour, je suis intéressé par..."
                            required
                        ></textarea>
                    </div>

                    <button type="submit" class="submit-button">
                        Envoyer le Message
                    </button>
                </form>
            </div>
        </div>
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


    <!-- Footer -->
    <footer class="footer">
        <div class="footer-container">
            <!-- Footer Brand -->
            <div class="footer-brand">
                <h3 class="footer-logo">Bry_Art</h3>
                <p class="footer-description">
                    Votre destination pour découvrir l'art. Explorez des créations uniques qui font vivre une expérience captivante.
                </p>
                <div class="social-links">
                    <a href="#" aria-label="Facebook"><i class="social-icon">f</i></a>
                    <a href="#" aria-label="Twitter"><i class="social-icon">t</i></a>
                    <a href="#" aria-label="Instagram"><i class="social-icon">ig</i></a>
                    <a href="#" aria-label="LinkedIn"><i class="social-icon">in</i></a>
                </div>
            </div>

            <!-- Quick Links -->
            <div class="footer-section">
                <h4 class="footer-title">Liens Rapides</h4>
                <ul class="footer-links">
                    <li><a href="Acceuil.html">Accueil</a></li>
                    <li><a href="Propos.html">À propos</a></li>
                    <li><a href="6 Contact et lien.html">Contact</a></li>
                    <li><a href="FAQ&Mess.php">FAQ</a></li>
                </ul>
            </div>

            <!-- Services -->
            <div class="footer-section">
                <h4 class="footer-title">Services</h4>
                <ul class="footer-links">
                    <li><a href="3 oeuvres.php">Galerie d'Art</a></li>
                    <li><a href="4 Biographie.php">Biographie</a></li>
                    <li><a href="#">Commissions</a></li>
                    <li><a href="#">Expositions</a></li>
                </ul>
            </div>

            <!-- Contact -->
            <div class="footer-section">
                <h4 class="footer-title">Contactez-Moi sur les réseaux</h4>
                <ul class="footer-contact">
                    <li>
                        <span class="contact-icon">📍</span>
                        <span>Sur les réseaux</span>
                    </li>
                    <li>
                        <span class="contact-icon">✉</span>
                        <span>bryartiste0001@gmail.com</span>
                    </li>
                </ul>
            </div>
        </div>

        <!-- Footer Bottom -->
        <div class="footer-bottom">
            <p>&copy; 2025-2026 Bry_Art. Tous droits réservés.</p>
            <div class="footer-legal">
                <a href="#">Politique de Confidentialité</a>
                <a href="#">Conditions de Service</a>
                <a href="#">Politique des Cookies</a>
            </div>
        </div>
    </footer>

    <script>
        // Toggle FAQ Items
        function toggleFaq(element) {
            const faqItem = element.parentElement;
            const allFaqItems = document.querySelectorAll('.faq-item');
            
            // Close all other FAQ items
            allFaqItems.forEach(item => {
                if (item !== faqItem) {
                    item.classList.remove('active');
                }
            });
            
            // Toggle current FAQ item
            faqItem.classList.toggle('active');
        }

        // Show Section (FAQ or Messages)
        function showSection(sectionId) {
            const sections = document.querySelectorAll('.content-section');
            const buttons = document.querySelectorAll('.tab-button');
            
            sections.forEach(section => {
                section.classList.remove('active');
            });
            
            buttons.forEach(button => {
                button.classList.remove('active');
            });
            
            document.getElementById(sectionId).classList.add('active');
            event.target.classList.add('active');
        }

        // Smooth scroll behavior
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        <?php if ($message_envoye): ?>
        // Scroll to messages section if form was submitted successfully
        window.addEventListener('load', function() {
            showSection('messages');
            document.querySelectorAll('.tab-button').forEach(btn => {
                if (btn.textContent.includes('Message')) {
                    btn.classList.add('active');
                }
            });
            
            // Auto-hide notification after 5 seconds
            setTimeout(function() {
                const notification = document.getElementById('topMessage');
                if (notification) {
                    notification.style.animation = 'fadeOut 0.5s ease forwards';
                    setTimeout(() => notification.remove(), 500);
                }
            }, 5000);
        });
        <?php endif; ?>

        <?php if (!empty($erreur)): ?>
        // Auto-hide error notification after 5 seconds
        window.addEventListener('load', function() {
            setTimeout(function() {
                const notification = document.getElementById('topMessage');
                if (notification) {
                    notification.style.animation = 'fadeOut 0.5s ease forwards';
                    setTimeout(() => notification.remove(), 500);
                }
            }, 5000);
        });
        <?php endif; ?>
    </script>
</body>
</html>