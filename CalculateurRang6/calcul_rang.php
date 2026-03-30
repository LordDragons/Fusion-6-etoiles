<?php
// --- Récupération du stock utilisateur ---
$r2 = isset($_POST['rang2']) ? intval($_POST['rang2']) : 0;
$r3 = isset($_POST['rang3']) ? intval($_POST['rang3']) : 0;
$r4 = isset($_POST['rang4']) ? intval($_POST['rang4']) : 0;
$r5 = isset($_POST['rang5']) ? intval($_POST['rang5']) : 0;

// --- CALCUL DES RANG 6 POSSIBLES ---
$R3 = $r3 + intdiv($r2, 3);
$R2_reste = $r2 % 3;

$R4 = $r4 + intdiv($R3, 4);
$R3_reste = $R3 % 4;

$R5 = $r5 + intdiv($R4, 5);
$R4_reste = $R4 % 5;

$R6 = intdiv($R5, 6);
$R5_reste = $R5 % 6;

// --- CALCUL DU MANQUE DE RANG 2 POUR UN NOUVEAU RANG 6 ---
$manque5 = ($R5_reste === 0) ? 0 : 6 - $R5_reste;
$manque4 = max(0, $manque5 * 5 - $R4_reste);
$manque3 = max(0, $manque4 * 4 - $R3_reste);
$manque2 = max(0, $manque3 * 3 - $R2_reste);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Atelier du Maître Forgeron</title>
    <link rel="stylesheet" href="calcul_rang.css">
</head>
<body>

<div class="parchment-bg">
    <header>
        <h1>⚒️ Atelier du Maître Forgeron ⚒️</h1>
        <div id="prestige">
            🌟 Prestige du Forgeron :
            <span id="stars"><?php echo $R6; ?></span> rang 6
        </div>
    </header>

    <main>
        <section id="forge-section">
            <h2>🔮 Fusion des Rangs</h2>

            <form method="POST">
                <label>Rang 2 :
                    <input type="number" id="rang2" name="rang2" min="0" value="<?php echo $r2; ?>">
                </label>
                <label>Rang 3 :
                    <input type="number" id="rang3" name="rang3" min="0" value="<?php echo $r3; ?>">
                </label>
                <label>Rang 4 :
                    <input type="number" id="rang4" name="rang4" min="0" value="<?php echo $r4; ?>">
                </label>
                <label>Rang 5 :
                    <input type="number" id="rang5" name="rang5" min="0" value="<?php echo $r5; ?>">
                </label>

                <button type="submit">Calculer</button>
            </form>

            <div class="result">
                <div id="manque" class="missing">
                    🧩 Il te manque <strong><?php echo $manque2; ?></strong> Rang 2 pour créer ton prochain Rang 6.
                </div>
            </div>

            <div id="forgeArea"></div>
        </section>
    </main>
</div>

<script src="calcul_rang.js"></script>
</body>
</html>
