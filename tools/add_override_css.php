<?php
/**
 * ========================================
 * SCRIPT: Ajouter les feuilles CSS override
 * ========================================
 * Ajoute les liens CSS override à tous
 * les fichiers PHP qui incluent style.css
 */

function find_php_files($dir = '.') {
    $files = [];
    if (is_dir($dir)) {
        foreach (scandir($dir) as $item) {
            if ($item === '.' || $item === '..') continue;
            $path = $dir . '/' . $item;
            if (is_dir($path) && !in_array($item, ['.git', 'node_modules', '.vscode'])) {
                $files = array_merge($files, find_php_files($path));
            } elseif (is_file($path) && pathinfo($path, PATHINFO_EXTENSION) === 'php') {
                // Exclure les fichiers de nettoyage eux-mêmes
                if (!str_contains($path, 'tools/add_override_css.php') && 
                    !str_contains($path, 'tools/cleanup_inline_styles.php')) {
                    $files[] = $path;
                }
            }
        }
    }
    return $files;
}

echo "═══════════════════════════════════════════════════════\n";
echo "  AJOUT CSS OVERRIDE - Traitement des fichiers\n";
echo "═══════════════════════════════════════════════════════\n\n";

$files = find_php_files('.');
$modified = 0;
$skipped = 0;

foreach ($files as $file) {
    $content = file_get_contents($file);
    
    // Vérifier si le fichier contient style.css
    if (!str_contains($content, 'style.css')) {
        continue;
    }
    
    // Vérifier si style-override.css est déjà présent
    if (str_contains($content, 'style-override.css')) {
        $skipped++;
        continue;
    }
    
    // Déterminer le chemin CSS basé sur la structure du dossier
    $depth = count(explode('/', trim($file, '/'))) - 1;
    $prefix = str_repeat('../', $depth - 1);
    
    // Ajouter le lien CSS override APRÈS le lien style.css
    $new_content = preg_replace(
        '/<link\s+rel="stylesheet"\s+href="([^"]*?)style\.css">/i',
        '<link rel="stylesheet" href="' . $prefix . 'assets/css/style.css">' . "\n" .
        '    <link rel="stylesheet" href="' . $prefix . 'assets/css/style-override.css">',
        $content
    );
    
    if ($new_content !== $content) {
        file_put_contents($file, $new_content);
        echo "✓ " . str_pad($file, 45) . " [OVERRIDE ADDED]\n";
        $modified++;
    }
}

echo "\n═══════════════════════════════════════════════════════\n";
echo "✅ Traitement terminé!\n";
echo "   Fichiers modifiés: " . $modified . "\n";
echo "   Fichiers ignorés: " . $skipped . "\n";
echo "═══════════════════════════════════════════════════════\n";
?>
