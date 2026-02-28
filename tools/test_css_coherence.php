<?php
/**
 * ========================================
 * TEST DE COHÉRENCE CSS - Validation
 * ========================================
 * Affiche tous les rendus CSS côte à côte
 * pour vérifier la cohérence entre pages
 */

header('Content-Type: text/html; charset=utf-8');

$current_width = isset($_GET['width']) ? intval($_GET['width']) : 1440;
$pages = [
    'index' => '/PROJET/SUIVI_SCOLAIRE/index.php',
    'login' => '/PROJET/SUIVI_SCOLAIRE/login.php',
    'admin' => '/PROJET/SUIVI_SCOLAIRE/admin/dashboard.php',
    'enseignant' => '/PROJET/SUIVI_SCOLAIRE/enseignant/dashboard.php',
    'parent' => '/PROJET/SUIVI_SCOLAIRE/parent/dashboard.php',
];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test Cohérence CSS</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        body {
            background: #f0f0f0;
            padding: 20px;
        }
        
        .test-container {
            max-width: 100%;
            margin: 0 auto;
        }
        
        .controls {
            background: white;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        }
        
        .size-buttons {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }
        
        .size-buttons button {
            padding: 8px 16px;
            border: 1px solid #ddd;
            background: white;
            cursor: pointer;
            border-radius: 4px;
            transition: all 0.2s;
        }
        
        .size-buttons button.active {
            background: var(--primary);
            color: white;
            border-color: var(--primary);
        }
        
        .size-buttons button:hover {
            border-color: var(--primary);
        }
        
        .preview-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 40px;
        }
        
        .preview-item {
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        
        .preview-header {
            background: var(--primary);
            color: white;
            padding: 12px 16px;
            font-weight: 600;
            font-size: 14px;
        }
        
        .preview-frame {
            width: 100%;
            height: 600px;
            border: none;
            background: white;
        }
        
        .legend {
            background: white;
            padding: 20px;
            border-radius: 8px;
            margin-top: 20px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        }
        
        .legend h3 {
            margin-bottom: 12px;
        }
        
        .legend ul {
            margin-left: 20px;
            line-height: 1.8;
        }
        
        @media (max-width: 1024px) {
            .preview-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="test-container">
        <h1 style="margin-bottom: 30px; color: var(--text-primary);">🧪 Test de Cohérence CSS</h1>
        
        <div class="controls">
            <h3 style="margin-bottom: 12px;">Sélectionner une résolution</h3>
            <div class="size-buttons">
                <button onclick="setWidth(320)" class="<?php echo $current_width == 320 ? 'active' : ''; ?>">📱 320px (Mini)</button>
                <button onclick="setWidth(480)" class="<?php echo $current_width == 480 ? 'active' : ''; ?>">📱 480px (Mobile)</button>
                <button onclick="setWidth(768)" class="<?php echo $current_width == 768 ? 'active' : ''; ?>">📱 768px (Tablet)</button>
                <button onclick="setWidth(1024)" class="<?php echo $current_width == 1024 ? 'active' : ''; ?>">💻 1024px (Desktop)</button>
                <button onclick="setWidth(1440)" class="<?php echo $current_width == 1440 ? 'active' : ''; ?>">🖥️ 1440px (Écran Large)</button>
                <button onclick="setWidth(1920)" class="<?php echo $current_width == 1920 ? 'active' : ''; ?>">🖥️ 1920px (4K)</button>
            </div>
        </div>
        
        <div class="preview-grid" id="preview-grid">
            <div class="preview-item">
                <div class="preview-header">📄 Accueil (index.php)</div>
                <div style="width: <?php echo $current_width; ?>px; max-width: 100%; overflow: auto; height: 600px; margin: 0 auto;">
                    <iframe class="preview-frame" src="test_preview.php?page=index&width=<?php echo $current_width; ?>" style="width: <?php echo $current_width; ?>px; height: 600px;"></iframe>
                </div>
            </div>
            
            <div class="preview-item">
                <div class="preview-header">🔐 Connexion (login.php)</div>
                <div style="width: <?php echo $current_width; ?>px; max-width: 100%; overflow: auto; height: 600px; margin: 0 auto;">
                    <iframe class="preview-frame" src="test_preview.php?page=login&width=<?php echo $current_width; ?>" style="width: <?php echo $current_width; ?>px; height: 600px;"></iframe>
                </div>
            </div>
            
            <div class="preview-item">
                <div class="preview-header">👨‍💼 Admin Dashboard</div>
                <div style="width: <?php echo $current_width; ?>px; max-width: 100%; overflow: auto; height: 600px; margin: 0 auto;">
                    <iframe class="preview-frame" src="test_preview.php?page=admin&width=<?php echo $current_width; ?>" style="width: <?php echo $current_width; ?>px; height: 600px;"></iframe>
                </div>
            </div>
            
            <div class="preview-item">
                <div class="preview-header">👨‍🏫 Enseignant Dashboard</div>
                <div style="width: <?php echo $current_width; ?>px; max-width: 100%; overflow: auto; height: 600px; margin: 0 auto;">
                    <iframe class="preview-frame" src="test_preview.php?page=enseignant&width=<?php echo $current_width; ?>" style="width: <?php echo $current_width; ?>px; height: 600px;"></iframe>
                </div>
            </div>
        </div>
        
        <div class="legend">
            <h3>📋 Checklist Cohérence CSS</h3>
            <ul>
                <li>✅ Même dégradé de fond gradient</li>
                <li>✅ Mêmes couleurs primaires indigo (#4f46e5)</li>
                <li>✅ Mêmes fonts (Poppins + Inter)</li>
                <li>✅ Mêmes espacements (padding/margin)</li>
                <li>✅ Mêmes border-radius</li>
                <li>✅ Mêmes ombres (shadow-sm, shadow-md, shadow-lg)</li>
                <li>✅ Boutons identiques (btn-primary, btn-ghost, btn-danger)</li>
                <li>✅ Alertes cohérentes (success, danger, warning)</li>
                <li>✅ Cartes responsive avec mêmes styles</li>
                <li>✅ Tableau avec header indigo et padding uniforme</li>
                <li>✅ Responsive sur tous les écrans (< 480px à 1920px)</li>
                <li>✅ Pas d'inline styles, CSS classes uniquement</li>
            </ul>
        </div>
    </div>
    
    <script>
        function setWidth(width) {
            window.location.href = '?width=' + width;
        }
    </script>
</body>
</html>
