<?php

/**
 * Script de test des permissions Windows
 * Vérifie que les permissions sont correctement configurées sur Windows
 */

require_once __DIR__ . '/../../vendor/autoload.php';

class WindowsPermissionsTest
{
    public function testWindowsPermissions()
    {
        echo "🔒 DÉBUT DES TESTS DE PERMISSIONS WINDOWS\n";
        echo "========================================\n";

        $this->testSensitiveFiles();
        $this->testDirectories();
        $this->testSecurityScripts();

        echo "\n✅ TESTS TERMINÉS\n";
        echo "\n📋 RÉSUMÉ:\n";
        echo "- Vérifiez les permissions des fichiers critiques\n";
        echo "- Limitez l'accès aux fichiers sensibles\n";
        echo "- Contrôlez l'accès aux répertoires\n";
    }

    private function testSensitiveFiles()
    {
        echo "\n=== TEST DES PERMISSIONS DE FICHIERS SENSIBLES ===\n";

        $sensitiveFiles = [
            '.env' => 'Fichier d\'environnement',
            '.env.local' => 'Fichier d\'environnement local',
            'composer.json' => 'Configuration Composer',
            'composer.lock' => 'Lock Composer'
        ];

        foreach ($sensitiveFiles as $file => $description) {
            echo "\n--- $description ($file) ---\n";
            
            if (file_exists($file)) {
                $acl = $this->getWindowsACL($file);
                if ($acl) {
                    echo "✅ Fichier trouvé\n";
                    echo "  - Propriétaire: {$acl['owner']}\n";
                    echo "  - Accès limité: " . ($acl['restricted'] ? 'Oui' : 'Non') . "\n";
                    
                    if ($acl['restricted']) {
                        echo "✅ Permissions sécurisées\n";
                    } else {
                        echo "⚠️  Permissions à vérifier\n";
                    }
                } else {
                    echo "❌ Impossible de lire les permissions\n";
                }
            } else {
                echo "⚠️  Fichier non trouvé\n";
            }
        }
    }

    private function testDirectories()
    {
        echo "\n=== TEST DES PERMISSIONS DE RÉPERTOIRES ===\n";

        $directories = [
            'var' => 'Répertoire var',
            'var/log' => 'Répertoire de logs',
            'var/cache' => 'Répertoire de cache',
            'public' => 'Répertoire public',
            'public/uploads' => 'Répertoire d\'uploads',
            'config' => 'Répertoire de configuration',
            'src' => 'Code source',
            'templates' => 'Templates Twig'
        ];

        foreach ($directories as $dir => $description) {
            echo "\n--- $description ($dir) ---\n";
            
            if (is_dir($dir)) {
                $acl = $this->getWindowsACL($dir);
                if ($acl) {
                    echo "✅ Répertoire trouvé\n";
                    echo "  - Propriétaire: {$acl['owner']}\n";
                    echo "  - Accès limité: " . ($acl['restricted'] ? 'Oui' : 'Non') . "\n";
                    
                    if ($acl['restricted']) {
                        echo "✅ Permissions sécurisées\n";
                    } else {
                        echo "⚠️  Permissions à vérifier\n";
                    }
                } else {
                    echo "❌ Impossible de lire les permissions\n";
                }
            } else {
                echo "⚠️  Répertoire non trouvé\n";
            }
        }
    }

    private function testSecurityScripts()
    {
        echo "\n=== TEST DES PERMISSIONS DES SCRIPTS DE SÉCURITÉ ===\n";

        $securityScripts = [
            'scripts/security/EntityValidationTest.php',
            'scripts/security/FormSecurityTest.php',
            'scripts/security/PasswordSecurityTest.php',
            'scripts/security/PermissionsTest.php',
            'scripts/security/SecurityVulnerabilitiesTest.php',
            'scripts/security/SessionSecurityTest.php',
            'scripts/security/SqlInjectionTest.php',
            'scripts/security/ErrorHandlingTest.php',
            'scripts/security/run-all-security-tests.php',
            'scripts/security/check-security.sh',
            'scripts/security/README.md'
        ];

        foreach ($securityScripts as $script) {
            echo "\n--- " . basename($script) . " ---\n";
            
            if (file_exists($script)) {
                $acl = $this->getWindowsACL($script);
                if ($acl) {
                    echo "✅ Script trouvé\n";
                    echo "  - Propriétaire: {$acl['owner']}\n";
                    echo "  - Accès limité: " . ($acl['restricted'] ? 'Oui' : 'Non') . "\n";
                    
                    if ($acl['restricted']) {
                        echo "✅ Permissions sécurisées\n";
                    } else {
                        echo "⚠️  Permissions à vérifier\n";
                    }
                } else {
                    echo "❌ Impossible de lire les permissions\n";
                }
            } else {
                echo "⚠️  Script non trouvé\n";
            }
        }
    }

    private function getWindowsACL($path)
    {
        try {
            // Utilisation de PowerShell pour obtenir les ACL Windows
            $command = "Get-Acl '$path' | Select-Object Owner, Access | ConvertTo-Json";
            $output = shell_exec("powershell -Command \"$command\" 2>nul");
            
            if ($output) {
                $data = json_decode($output, true);
                if ($data) {
                    $owner = $data['Owner'] ?? 'Inconnu';
                    
                    // Vérifier si l'accès est restreint (seulement le propriétaire et les administrateurs)
                    $restricted = true;
                    if (isset($data['Access']) && is_array($data['Access'])) {
                        foreach ($data['Access'] as $access) {
                            if (isset($access['IdentityReference'])) {
                                $identity = $access['IdentityReference'];
                                // Si d'autres utilisateurs que le propriétaire et les administrateurs ont accès
                                if (!str_contains($identity, $owner) && 
                                    !str_contains($identity, 'Administrateurs') && 
                                    !str_contains($identity, 'Système')) {
                                    $restricted = false;
                                    break;
                                }
                            }
                        }
                    }
                    
                    return [
                        'owner' => $owner,
                        'restricted' => $restricted
                    ];
                }
            }
        } catch (Exception $e) {
            // Ignorer les erreurs
        }
        
        return null;
    }
}

// Exécution des tests
$test = new WindowsPermissionsTest();
$test->testWindowsPermissions();
