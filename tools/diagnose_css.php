<?php
/**
 * ========================================
 * DIAGNOSTIQUE CSS - Vérification cohérence
 * ========================================
 * Valide la cohérence des styles CSS
 * et responsive design sur tous les écrans
 */

header('Content-Type: text/html; charset=utf-8');

echo "<!DOCTYPE html>
<html lang='fr'>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>Diagnostic CSS - Responsivité</title>
    <link rel='stylesheet' href='../assets/css/style.css'>
    <link rel='stylesheet' href='../assets/css/style-override.css'>
    <style>
        .diagnostic-container {
            max-width: 1280px;
            margin: 0 auto;
            padding: 40px;
        }
        
        .device-test {
            margin: 40px 0;
            padding: 20px;
            border: 2px solid var(--primary);
            border-radius: var(--radius-lg);
            background: var(--primary-light);
        }
        
        .resolution {
            font-weight: 700;
            color: var(--primary);
            font-size: 16px;
        }
        
        .viewport-info {
            background: var(--bg-surface);
            padding: 16px;
            border-radius: var(--radius-md);
            margin-top: 12px;
        }
        
        .test-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 16px;
            margin: 20px 0;
        }
        
        .test-card {
            background: var(--bg-surface);
            padding: 16px;
            border-radius: var(--radius-md);
            box-shadow: var(--shadow-sm);
            border: 1px solid var(--border-color);
        }
        
        .test-form {
            background: var(--bg-surface);
            padding: 20px;
            border-radius: var(--radius-md);
            margin: 20px 0;
            box-shadow: var(--shadow-sm);
        }
        
        .success { color: var(--success); font-weight: 700; }
        .warning { color: var(--warning); font-weight: 700; }
        .danger { color: var(--danger); font-weight: 700; }
    </style>
</head>
<body>
    <div class='diagnostic-container'>
        <h1>🖥️ Diagnostic Responsivité CSS</h1>
        <p style='color: var(--text-secondary); margin-bottom: 30px;'>Vérification de la cohérence et de la responsivité du design</p>
        
        <!-- Viewport Actuel -->
        <div class='device-test'>
            <div class='resolution'>📱 Viewport Actuel</div>
            <div class='viewport-info'>
                <p><strong>Largeur écran:</strong> <span id='width'></span>px</p>
                <p><strong>Hauteur écran:</strong> <span id='height'></span>px</p>
                <p><strong>Catégorie:</strong> <span id='category' class='success'></span></p>
                <p><strong>Media Query Active:</strong> <span id='active-mq'></span></p>
            </div>
        </div>
        
        <!-- Test Composants -->
        <div class='device-test'>
            <div class='resolution'>🎨 Test des Composants</div>
            
            <!-- Cartes -->
            <h3 style='margin: 20px 0 10px 0;'>Cartes</h3>
            <div class='test-grid'>
                <div class='card'>
                    <h2>Card Standard</h2>
                    <p>Rendu cohérent avec padding unifié</p>
                </div>
                <div class='card'>
                    <h2>Card 2</h2>
                    <p>Ombre et bordure identiques</p>
                </div>
                <div class='card'>
                    <h2>Card 3</h2>
                    <p>Responsive sur tous les écrans</p>
                </div>
            </div>
            
            <!-- Boutons -->
            <h3 style='margin: 20px 0 10px 0;'>Boutons</h3>
            <div style='display: flex; gap: 12px; flex-wrap: wrap;'>
                <button class='btn btn-primary'>Bouton Primary</button>
                <button class='btn btn-ghost'>Bouton Ghost</button>
                <button class='btn btn-danger'>Bouton Danger</button>
                <button class='btn btn-small'>Petit Bouton</button>
            </div>
            
            <!-- Alertes -->
            <h3 style='margin: 20px 0 10px 0;'>Alertes</h3>
            <div class='alert alert-success'>✓ Alerte de succès - Cohérente avec le design</div>
            <div class='alert alert-danger'>✗ Alerte d\\'erreur - Cohérente avec le design</div>
            <div class='alert alert-warning'>⚠ Alerte d\\'avertissement - Cohérente avec le design</div>
            
            <!-- Formulaire -->
            <h3 style='margin: 20px 0 10px 0;'>Formulaire</h3>
            <div class='test-form'>
                <div class='form-group'>
                    <label>Champ texte</label>
                    <input type='text' placeholder='Entrez du texte'>
                </div>
                <div class='form-group'>
                    <label>Sélection</label>
                    <select>
                        <option>Option 1</option>
                        <option>Option 2</option>
                    </select>
                </div>
                <div class='form-group'>
                    <label>Textarea</label>
                    <textarea placeholder='Entrez du texte'></textarea>
                </div>
            </div>
            
            <!-- Tableau -->
            <h3 style='margin: 20px 0 10px 0;'>Tableau</h3>
            <table>
                <thead>
                    <tr>
                        <th>Colonne 1</th>
                        <th>Colonne 2</th>
                        <th>Colonne 3</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Donnée A</td>
                        <td>Donnée B</td>
                        <td>Donnée C</td>
                    </tr>
                    <tr>
                        <td>Donnée D</td>
                        <td>Donnée E</td>
                        <td>Donnée F</td>
                    </tr>
                </tbody>
            </table>
        </div>
        
        <!-- Résumé Responsive -->
        <div class='device-test'>
            <div class='resolution'>✅ Recommandations</div>
            <ul style='margin-left: 20px; line-height: 1.8;'>
                <li><span class='success'>✓ Desktop (1024px+)</span> - Padding 40px, Grid 280px min, Font-size 14-28px</li>
                <li><span class='success'>✓ Tablet (768-1023px)</span> - Padding 28px, Grid 220px min, Font-size 13-24px</li>
                <li><span class='success'>✓ Mobile (480-767px)</span> - Padding 20px, Grid 1fr, Font-size 12-20px</li>
                <li><span class='success'>✓ Small Mobile (<480px)</span> - Padding 16px, Grid 1fr, Font-size 11-18px</li>
            </ul>
            
            <h3 style='margin-top: 20px; margin-bottom: 10px;'>CSS Variables Unifiées:</h3>
            <div style='background: var(--bg-surface); padding: 12px; border-radius: var(--radius-md); border: 1px solid var(--border-color);'>
                <p>🎨 Couleur primaire: <code style='background: var(--primary-light); color: var(--primary); padding: 2px 6px; border-radius: 3px;'>#4f46e5</code></p>
                <p>✓ Succès: <code style='background: var(--success-light); color: var(--success); padding: 2px 6px; border-radius: 3px;'>#10b981</code></p>
                <p>⚠ Danger: <code style='background: var(--danger-light); color: var(--danger); padding: 2px 6px; border-radius: 3px;'>#ef4444</code></p>
                <p>📢 Avertissement: <code style='background: var(--warning-light); color: var(--warning); padding: 2px 6px; border-radius: 3px;'>#f59e0b</code></p>
            </div>
        </div>
    </div>
    
    <script>
        function updateViewport() {
            const width = window.innerWidth;
            const height = window.innerHeight;
            let category = 'Petit Mobile';
            let mq = '< 480px';
            
            if (width >= 1024) {
                category = 'Desktop';
                mq = '≥ 1024px';
            } else if (width >= 768) {
                category = 'Tablet';
                mq = '768-1023px';
            } else if (width >= 480) {
                category = 'Mobile';
                mq = '480-767px';
            }
            
            document.getElementById('width').textContent = width;
            document.getElementById('height').textContent = height;
            document.getElementById('category').textContent = category;
            document.getElementById('active-mq').textContent = mq;
        }
        
        window.addEventListener('resize', updateViewport);
        updateViewport();
    </script>
</body>
</html>";
?>
