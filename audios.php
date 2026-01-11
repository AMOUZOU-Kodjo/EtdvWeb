<?php
// Connexion à la base de données... (même code)
$servername = "sql206.infinityfree.com";
$username = "if0_40090412";
$password = "Etdv2025";
$dbname = "if0_40090412_etdv";
// ... (suite du code de connexion)
try {
    $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
}

$stmt = $conn->prepare("SELECT * FROM contenus WHERE type_contenu = 'audio' ORDER BY date_publication DESC");
$stmt->execute();
$audios = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Audios</title>
    <style>
/* ===== RESET ET STYLES GÉNÉRAUX ===== */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: #f8f9fa;
    color: #333;
    line-height: 1.6;
    padding: 20px;
    min-height: 100vh;
}

/* ===== CONTENEUR PRINCIPAL ===== */
.audio-list {
    min-width: 800px;
    margin: 0 auto;
    padding: 20px;
}

/* ===== ITEM AUDIO ===== */
.audio-item {
    background: rgba(255, 255, 255, 0.08);
    backdrop-filter: blur(10px);
    border-radius: 16px;
    padding: 24px;
    margin-bottom: 20px;
    border: 1px solid rgba(255, 255, 255, 0.1);
    box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
}

.audio-item:hover {
    transform: translateY(-5px);
    box-shadow: 0 12px 40px rgba(0, 0, 0, 0.4);
    border-color: rgba(100, 149, 237, 0.3);
}

.audio-item::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 4px;
    background: linear-gradient(90deg, #6495ed, #9370db, #ff7eb3);
    opacity: 0.7;
}

/* ===== LECTEUR AUDIO STYLÉ ===== */
audio {
    width: 100%;
    height: 50px;
    margin: 15px 0 20px 0;
    border-radius: 25px;
    filter: drop-shadow(0 4px 6px rgba(0, 0, 0, 0.2));
}

/* Style personnalisé pour les contrôles audio (compatibilité navigateur) */
audio::-webkit-media-controls-panel {
    background: linear-gradient(135deg, #2d3047 0%, #3a3d5d 100%);
    border-radius: 25px;
}

audio::-webkit-media-controls-play-button,
audio::-webkit-media-controls-mute-button {
    background-color: #6495ed;
    border-radius: 50%;
}

audio::-webkit-media-controls-current-time-display,
audio::-webkit-media-controls-time-remaining-display {
    color: #e6e6e6;
    font-family: 'Segoe UI', monospace;
}

/* ===== TITRE ET DESCRIPTION ===== */
.audio-item h2 {
    font-size: 1.6rem;
    font-weight: 600;
    color: #ffffff;
    margin-bottom: 10px;
    padding-bottom: 10px;
    border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    display: flex;
    align-items: center;
    gap: 10px;
}

.audio-item h2::before {
    content: '🎵';
    font-size: 1.4rem;
}

.audio-item p {
    color: #b0b0b0;
    font-size: 0.95rem;
    line-height: 1.5;
    margin-top: 10px;
    padding: 12px;
    background: rgba(0, 0, 0, 0.2);
    border-radius: 8px;
    border-left: 4px solid #6495ed;
}

.audio-item p small {
    display: block;
    font-size: 0.85rem;
    opacity: 0.9;
}

/* ===== MESSAGE "AUCUN AUDIO" ===== */
.audio-list > p {
    text-align: center;
    font-size: 1.2rem;
    color: #888;
    padding: 40px 20px;
    background: rgba(255, 255, 255, 0.05);
    border-radius: 16px;
    border: 2px dashed rgba(255, 255, 255, 0.1);
    animation: pulse 2s infinite;
}

@keyframes pulse {
    0%, 100% { opacity: 0.7; }
    50% { opacity: 1; }
}

/* ===== BADGE DURÉE (optionnel - si vous ajoutez la durée) ===== */
.audio-duration {
    display: inline-block;
    background: rgba(100, 149, 237, 0.2);
    color: #6495ed;
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 0.8rem;
    font-weight: 600;
    margin-left: auto;
}

/* ===== RESPONSIVE DESIGN ===== */
@media (max-width: 768px) {
    body {
        padding: 10px;
    }
    
    .audio-list {
          min-width: 300px;
        padding: 10px;
    }
    
    .audio-item {
        padding: 18px;
        margin-bottom: 15px;
    }
    
    .audio-item h2 {
        font-size: 1.3rem;
        flex-direction: column;
        align-items: flex-start;
        gap: 5px;
    }
    
    .audio-duration {
        margin-left: 0;
        margin-top: 5px;
    }
    
    audio {
        height: 45px;
    }
}

@media (max-width: 480px) {
    .audio-item {
        padding: 15px;
    }
    
    .audio-item h2 {
        font-size: 1.2rem;
    }
    
    .audio-item p {
        font-size: 0.85rem;
        padding: 10px;
    }
}

/* ===== ANIMATIONS ===== */
@keyframes fadeIn {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.audio-item {
    animation: fadeIn 0.5s ease forwards;
}

.audio-item:nth-child(1) { animation-delay: 0.1s; }
.audio-item:nth-child(2) { animation-delay: 0.2s; }
.audio-item:nth-child(3) { animation-delay: 0.3s; }
.audio-item:nth-child(4) { animation-delay: 0.4s; }
.audio-item:nth-child(5) { animation-delay: 0.5s; }

/* ===== SCROLLBAR PERSONNALISÉE ===== */
::-webkit-scrollbar {
    width: 10px;
}

::-webkit-scrollbar-track {
    background: rgba(255, 255, 255, 0.05);
    border-radius: 10px;
}

::-webkit-scrollbar-thumb {
    background: linear-gradient(180deg, #6495ed, #9370db);
    border-radius: 10px;
}

::-webkit-scrollbar-thumb:hover {
    background: linear-gradient(180deg, #5a86db, #8365c9);
}
    </style>
</head>
<body>
    <h1 class="h1">Audios</h1>
    <?php if (count($audios) > 0): ?>
        <div class="audio-list">
            <?php foreach ($audios as $aud): ?>
                <div class="audio-item">
                    
                    <audio controls>
                        <source src="<?php echo htmlspecialchars($aud['url_ressource']); ?>" type="audio/mp4">
                        Votre navigateur ne supporte pas la balise audio.
                    </audio>
                    <!-- <h2><?php echo htmlspecialchars($aud['titre']); ?></h2>
                    <p><small><?php echo htmlspecialchars($aud['description']); ?></small></p> -->
                </div>
            <?php endforeach; ?>
    <?php else: ?>
        <p>Aucun audio n'est disponible pour le moment.</p>
    <?php endif; ?>
</body>
</html>