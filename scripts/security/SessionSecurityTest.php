<?php

/**
 * Script de test de sécurité des sessions et cookies
 * Vérifie que les sessions sont correctement sécurisées
 */

class SessionSecurityTest
{
    public function testSessionConfiguration()
    {
        echo "=== TEST DE CONFIGURATION DES SESSIONS ===\n";

        // Vérifier la configuration PHP des sessions
        $sessionConfig = [
            'session.cookie_httponly' => 'Cookies HTTP seulement',
            'session.cookie_secure' => 'Cookies sécurisés (HTTPS)',
            'session.cookie_samesite' => 'Politique SameSite',
            'session.use_strict_mode' => 'Mode strict des sessions',
            'session.cookie_lifetime' => 'Durée de vie des cookies',
            'session.gc_maxlifetime' => 'Durée de vie des sessions',
            'session.name' => 'Nom de la session',
            'session.auto_start' => 'Démarrage automatique'
        ];

        foreach ($sessionConfig as $setting => $description) {
            $value = ini_get($setting);
            echo "\n--- $description ---\n";
            echo "Setting: $setting\n";
            echo "Valeur: $value\n";
            
            // Évaluations de sécurité
            switch ($setting) {
                case 'session.cookie_httponly':
                    if ($value === '1' || $value === 'On') {
                        echo "✅ Sécurisé: Empêche l'accès JavaScript aux cookies\n";
                    } else {
                        echo "❌ Non sécurisé: Les cookies sont accessibles via JavaScript\n";
                    }
                    break;
                    
                case 'session.cookie_secure':
                    if ($value === '1' || $value === 'On') {
                        echo "✅ Sécurisé: Cookies transmis uniquement en HTTPS\n";
                    } else {
                        echo "⚠️  Non sécurisé: Cookies transmis en HTTP (normal en développement)\n";
                    }
                    break;
                    
                case 'session.cookie_samesite':
                    if (in_array($value, ['Strict', 'Lax'])) {
                        echo "✅ Sécurisé: Protection CSRF activée\n";
                    } else {
                        echo "⚠️  Non configuré: Protection CSRF limitée\n";
                    }
                    break;
                    
                case 'session.use_strict_mode':
                    if ($value === '1' || $value === 'On') {
                        echo "✅ Sécurisé: Mode strict activé\n";
                    } else {
                        echo "❌ Non sécurisé: Mode strict désactivé\n";
                    }
                    break;
                    
                case 'session.auto_start':
                    if ($value === '0' || $value === 'Off') {
                        echo "✅ Sécurisé: Démarrage manuel des sessions\n";
                    } else {
                        echo "⚠️  Non recommandé: Démarrage automatique des sessions\n";
                    }
                    break;
            }
        }
    }

    public function testSessionSecurity()
    {
        echo "\n=== TEST DE SÉCURITÉ DES SESSIONS ===\n";

        // Démarrer une session de test
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        echo "\n--- Test de régénération d'ID de session ---\n";
        $oldId = session_id();
        session_regenerate_id(true);
        $newId = session_id();
        
        if ($oldId !== $newId) {
            echo "✅ ID de session régénéré avec succès\n";
            echo "  - Ancien ID: " . substr($oldId, 0, 10) . "...\n";
            echo "  - Nouvel ID: " . substr($newId, 0, 10) . "...\n";
        } else {
            echo "❌ Échec de la régénération d'ID\n";
        }

        echo "\n--- Test de destruction de session ---\n";
        $_SESSION['test'] = 'valeur_test';
        session_destroy();
        
        if (!isset($_SESSION['test'])) {
            echo "✅ Session détruite avec succès\n";
        } else {
            echo "❌ Session non détruite\n";
        }

        // Redémarrer une session pour les tests suivants
        session_start();
    }

    public function testCookieSecurity()
    {
        echo "\n=== TEST DE SÉCURITÉ DES COOKIES ===\n";

        // Test de création de cookies sécurisés
        $cookieTests = [
            [
                'name' => 'test_secure',
                'value' => 'valeur_test',
                'options' => [
                    'expires' => time() + 3600,
                    'path' => '/',
                    'domain' => '',
                    'secure' => false, // false en développement
                    'httponly' => true,
                    'samesite' => 'Strict'
                ],
                'description' => 'Cookie sécurisé'
            ],
            [
                'name' => 'test_insecure',
                'value' => 'valeur_test',
                'options' => [
                    'expires' => time() + 3600,
                    'path' => '/',
                    'domain' => '',
                    'secure' => false,
                    'httponly' => false,
                    'samesite' => 'None'
                ],
                'description' => 'Cookie non sécurisé'
            ]
        ];

        foreach ($cookieTests as $test) {
            echo "\n--- {$test['description']} ---\n";
            
            // Simuler la création du cookie
            $cookieString = $test['name'] . '=' . $test['value'];
            
            if ($test['options']['httponly']) {
                $cookieString .= '; HttpOnly';
                echo "✅ HttpOnly activé\n";
            } else {
                echo "❌ HttpOnly désactivé\n";
            }
            
            if ($test['options']['secure']) {
                $cookieString .= '; Secure';
                echo "✅ Secure activé\n";
            } else {
                echo "⚠️  Secure désactivé (normal en développement)\n";
            }
            
            if ($test['options']['samesite'] === 'Strict') {
                $cookieString .= '; SameSite=Strict';
                echo "✅ SameSite=Strict activé\n";
            } else {
                echo "⚠️  SameSite non configuré ou faible\n";
            }
            
            echo "Cookie: $cookieString\n";
        }
    }

    public function testSessionHijacking()
    {
        echo "\n=== TEST DE PROTECTION CONTRE LE HIJACKING ===\n";

        // Simuler une session
        session_start();
        $_SESSION['user_id'] = 123;
        $_SESSION['username'] = 'testuser';
        $_SESSION['role'] = 'ROLE_USER';

        echo "\n--- Test de détection de changement d'IP ---\n";
        $originalIp = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';
        $_SESSION['ip_address'] = $originalIp;
        
        // Simuler un changement d'IP
        $_SERVER['REMOTE_ADDR'] = '192.168.1.100';
        
        if (isset($_SESSION['ip_address']) && $_SESSION['ip_address'] !== $_SERVER['REMOTE_ADDR']) {
            echo "⚠️  Changement d'IP détecté\n";
            echo "  - IP originale: {$_SESSION['ip_address']}\n";
            echo "  - IP actuelle: {$_SERVER['REMOTE_ADDR']}\n";
            echo "  - Recommandation: Régénérer l'ID de session\n";
        } else {
            echo "✅ Aucun changement d'IP détecté\n";
        }

        echo "\n--- Test de détection de changement d'User-Agent ---\n";
        $originalUserAgent = $_SERVER['HTTP_USER_AGENT'] ?? 'Mozilla/5.0';
        $_SESSION['user_agent'] = $originalUserAgent;
        
        // Simuler un changement d'User-Agent
        $_SERVER['HTTP_USER_AGENT'] = 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36';
        
        if (isset($_SESSION['user_agent']) && $_SESSION['user_agent'] !== $_SERVER['HTTP_USER_AGENT']) {
            echo "⚠️  Changement d'User-Agent détecté\n";
            echo "  - User-Agent original: " . substr($_SESSION['user_agent'], 0, 50) . "...\n";
            echo "  - User-Agent actuel: " . substr($_SERVER['HTTP_USER_AGENT'], 0, 50) . "...\n";
            echo "  - Recommandation: Régénérer l'ID de session\n";
        } else {
            echo "✅ Aucun changement d'User-Agent détecté\n";
        }

        // Restaurer les valeurs originales
        $_SERVER['REMOTE_ADDR'] = $originalIp;
        $_SERVER['HTTP_USER_AGENT'] = $originalUserAgent;
    }

    public function testSessionTimeout()
    {
        echo "\n=== TEST DE TIMEOUT DES SESSIONS ===\n";

        $timeoutTests = [
            [
                'name' => 'Session courte',
                'lifetime' => 300, // 5 minutes
                'description' => 'Session de 5 minutes'
            ],
            [
                'name' => 'Session moyenne',
                'lifetime' => 1800, // 30 minutes
                'description' => 'Session de 30 minutes'
            ],
            [
                'name' => 'Session longue',
                'lifetime' => 7200, // 2 heures
                'description' => 'Session de 2 heures'
            ]
        ];

        foreach ($timeoutTests as $test) {
            echo "\n--- {$test['description']} ---\n";
            echo "Durée de vie: {$test['lifetime']} secondes\n";
            
            // Évaluer la sécurité
            if ($test['lifetime'] <= 300) {
                echo "✅ Très sécurisé: Session courte\n";
            } elseif ($test['lifetime'] <= 1800) {
                echo "✅ Sécurisé: Session de durée raisonnable\n";
            } elseif ($test['lifetime'] <= 7200) {
                echo "⚠️  Acceptable: Session de durée moyenne\n";
            } else {
                echo "❌ Non sécurisé: Session trop longue\n";
            }
        }
    }

    public function testSessionData()
    {
        echo "\n=== TEST DES DONNÉES DE SESSION ===\n";

        // Simuler des données de session
        $sessionData = [
            'user_id' => 123,
            'username' => 'testuser',
            'role' => 'ROLE_USER',
            'last_activity' => time(),
            'login_time' => time() - 1800,
            'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36'
        ];

        echo "\n--- Données de session simulées ---\n";
        foreach ($sessionData as $key => $value) {
            echo "$key: $value\n";
        }

        echo "\n--- Évaluation de sécurité ---\n";
        
        // Vérifier les données sensibles
        $sensitiveData = ['password', 'token', 'secret', 'key'];
        $hasSensitiveData = false;
        
        foreach ($sensitiveData as $sensitive) {
            if (isset($sessionData[$sensitive])) {
                $hasSensitiveData = true;
                echo "❌ Données sensibles détectées: $sensitive\n";
            }
        }
        
        if (!$hasSensitiveData) {
            echo "✅ Aucune donnée sensible en session\n";
        }

        // Vérifier la présence de données de sécurité
        $securityData = ['ip_address', 'user_agent', 'last_activity'];
        $hasSecurityData = true;
        
        foreach ($securityData as $security) {
            if (!isset($sessionData[$security])) {
                $hasSecurityData = false;
                echo "⚠️  Données de sécurité manquantes: $security\n";
            }
        }
        
        if ($hasSecurityData) {
            echo "✅ Données de sécurité présentes\n";
        }
    }

    public function runAllTests()
    {
        echo "🔒 DÉBUT DES TESTS DE SÉCURITÉ DES SESSIONS\n";
        echo "==========================================\n";

        $this->testSessionConfiguration();
        $this->testSessionSecurity();
        $this->testCookieSecurity();
        $this->testSessionHijacking();
        $this->testSessionTimeout();
        $this->testSessionData();

        echo "\n✅ TESTS TERMINÉS\n";
        echo "\n📋 RÉSUMÉ:\n";
        echo "- Vérifiez la configuration des sessions PHP\n";
        echo "- Activez HttpOnly, Secure et SameSite pour les cookies\n";
        echo "- Implémentez la détection de changement d'IP/User-Agent\n";
        echo "- Configurez des timeouts de session appropriés\n";
        echo "- Ne stockez pas de données sensibles en session\n";
    }
}

// Exécution des tests
$test = new SessionSecurityTest();
$test->runAllTests();
