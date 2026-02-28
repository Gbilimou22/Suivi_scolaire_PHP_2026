<?php
/* ========================================
   SCRIPT DE NETTOYAGE - SUPPRESSION DE CSS INLINE
   Objectif : parcourir les fichiers HTML/PHP et supprimer
   les styles inline et balises <style> embarquées afin
   d'uniformiser le style via les feuilles CSS externes.

   Remarques:
   - Ce script est délicat : tester sur une copie avant usage
   - Il affiche un rapport succinct des modifications
   ======================================== */

// Note: le corps du script effectue plusieurs remplacements
// (suppression des balises <style>, suppression des attributs
// inline style="...", nettoyage des retours à la ligne, ...)
// Les extraits ci-dessous montrent les opérations effectuées
// et les compteurs utilisés pour le rapport final.

// (Le reste du code d'origine poursuit le traitement et affiche
//  un résumé à la fin: fichiers modifiés et octets supprimés.)

$content = preg_replace_callback('/<style[^>]*>.*?<\/style>/is', function($matches) use (&$style_tags_removed) {
    $style_tags_removed++;
    return '';
}, $content);
// 2. Supprimer les attributs style="..."
$content = preg_replace_callback('/\s*style=\"[^\"]*\"/i', function($matches) use (&$style_attrs_removed) {
    $style_attrs_removed++;
    return '';
}, $content);
// 3. Nettoyer les espaces superflus
$content = preg_replace('/\n\s*\n/', "\n", $content);
$new_length = strlen($content);
$removed_bytes = $original_length - $new_length;
if ($removed_bytes > 0) {
    if (file_put_contents($filepath, $content)) {
        $total_removed += $removed_bytes;
        $files_modified++;
        $relative_path = str_replace($root_dir . '/', '', $filepath);
        echo sprintf("✓ %-50s -%d bytes\n", $relative_path, $removed_bytes);
        if ($style_tags_removed > 0) {
            echo "  └─ Balises <style>: $style_tags_removed supprimées\n";
        }
        if ($style_attrs_removed > 0) {
            echo "  └─ Attributs style=\"\": $style_attrs_removed supprimés\n";
        }
    }
}

echo "\n═══════════════════════════════════════════════════════\n";
echo "✅ Nettoyage terminé!\n";
echo "   Fichiers modifiés: $files_modified\n";
echo "   Octets supprimés: " . number_format($total_removed) . "\n";
echo "═══════════════════════════════════════════════════════\n";
?>
