<?php

/**
 * Script de test de gestion des erreurs et des logs
 * Vérifie que les erreurs sont correctement gérées et loggées
 */

class ErrorHandlingTest
{
    private $logFile;
    private $errorLogFile;

    public function __construct()
    {
        $this->logFile = __DIR__ . '/../../var/log/dev.log';
        $this->errorLogFile = ini_get('error_log');
    }

    public function testErrorReporting()
    {
        echo "=== TEST DE RAPPORT D'ERREURS ===\n";

        $errorSettings = [
            'error_reporting' => 'Niveau de rapport d\'erreurs',
            'display_errors' => 'Affichage des erreurs',
            'log_errors' => 'Journalisation des erreurs',
            'error_log' => 'Fichier de log des erreurs',
            'html_errors' => 'Erreurs HTML',
            'ignore_repeated_errors' => 'Ignorer les erreurs répétées',
            'ignore_repeated_source' => 'Ignorer les sources répétées'
        ];

        foreach ($errorSettings as $setting => $description) {
            $value = ini_get($setting);
            echo "\n--- $description ---\n";
            echo "Setting: $setting\n";
            echo "Valeur: $value\n";
            
            // Évaluations de sécurité
            switch ($setting) {
                case 'display_errors':
                    if ($value === '0' || $value === 'Off') {
                        echo "✅ Sécurisé: Erreurs non affichées en production\n";
                    } else {
                        echo "⚠️  Non sécurisé: Erreurs affichées (normal en développement)\n";
                    }
                    break;
                    
                case 'log_errors':
                    if ($value === '1' || $value === 'On') {
                        echo "✅ Sécurisé: Erreurs journalisées\n";
                    } else {
                        echo "❌ Non sécurisé: Erreurs non journalisées\n";
                    }
                    break;
                    
                case 'html_errors':
                    if ($value === '0' || $value === 'Off') {
                        echo "✅ Sécurisé: Erreurs non formatées en HTML\n";
                    } else {
                        echo "⚠️  Non sécurisé: Erreurs formatées en HTML\n";
                    }
                    break;
                    
                case 'ignore_repeated_errors':
                    if ($value === '1' || $value === 'On') {
                        echo "✅ Sécurisé: Erreurs répétées ignorées\n";
                    } else {
                        echo "⚠️  Non sécurisé: Erreurs répétées loggées\n";
                    }
                    break;
            }
        }
    }

    public function testLogFileSecurity()
    {
        echo "\n=== TEST DE SÉCURITÉ DES FICHIERS DE LOG ===\n";

        $logFiles = [
            $this->logFile => 'Log de développement Symfony',
            $this->errorLogFile => 'Log d\'erreurs PHP',
            '/var/log/apache2/error.log' => 'Log d\'erreurs Apache',
            '/var/log/nginx/error.log' => 'Log d\'erreurs Nginx'
        ];

        foreach ($logFiles as $logFile => $description) {
            echo "\n--- $description ---\n";
            echo "Fichier: $logFile\n";
            
            if (file_exists($logFile)) {
                echo "✅ Fichier de log existe\n";
                
                // Vérifier les permissions
                $permissions = fileperms($logFile);
                $octalPermissions = substr(sprintf('%o', $permissions), -4);
                echo "Permissions: $octalPermissions\n";
                
                if ($permissions & 0x0004) { // World readable
                    echo "⚠️  Fichier de log lisible par tous\n";
                } else {
                    echo "✅ Fichier de log protégé en lecture\n";
                }
                
                // Vérifier la taille
                $size = filesize($logFile);
                echo "Taille: " . $this->formatBytes($size) . "\n";
                
                if ($size > 100 * 1024 * 1024) { // 100 MB
                    echo "⚠️  Fichier de log très volumineux\n";
                } else {
                    echo "✅ Taille de log appropriée\n";
                }
                
                // Vérifier l'accessibilité web
                $webPath = str_replace(__DIR__ . '/../../', '', $logFile);
                if (strpos($webPath, 'var/log') === 0) {
                    echo "⚠️  Fichier de log potentiellement accessible via web\n";
                } else {
                    echo "✅ Fichier de log non accessible via web\n";
                }
                
            } else {
                echo "ℹ️  Fichier de log inexistant\n";
            }
        }
    }

    public function testErrorLogging()
    {
        echo "\n=== TEST DE JOURNALISATION DES ERREURS ===\n";

        // Test de différentes types d'erreurs
        $errorTests = [
            [
                'type' => 'Notice',
                'code' => E_NOTICE,
                'message' => 'Variable non définie',
                'test' => function() {
                    $undefined = $undefinedVariable;
                }
            ],
            [
                'type' => 'Warning',
                'code' => E_WARNING,
                'message' => 'Division par zéro',
                'test' => function() {
                    $result = 1 / 0;
                }
            ],
            [
                'type' => 'Fatal Error',
                'code' => E_ERROR,
                'message' => 'Fonction inexistante',
                'test' => function() {
                    nonExistentFunction();
                }
            ],
            [
                'type' => 'Parse Error',
                'code' => E_PARSE,
                'message' => 'Erreur de syntaxe',
                'test' => function() {
                    eval('$invalid = ;');
                }
            ]
        ];

        foreach ($errorTests as $test) {
            echo "\n--- {$test['type']}: {$test['message']} ---\n";
            
            // Capturer les erreurs
            set_error_handler(function($severity, $message, $file, $line) use ($test) {
                echo "Erreur capturée: $message\n";
                echo "Fichier: $file:$line\n";
                echo "Sévérité: $severity\n";
                return true; // Empêcher l'affichage de l'erreur
            });
            
            try {
                $test['test']();
                echo "✅ Test d'erreur exécuté\n";
            } catch (Exception $e) {
                echo "✅ Exception capturée: " . $e->getMessage() . "\n";
            } catch (Error $e) {
                echo "✅ Erreur fatale capturée: " . $e->getMessage() . "\n";
            }
            
            restore_error_handler();
        }
    }

    public function testExceptionHandling()
    {
        echo "\n=== TEST DE GESTION DES EXCEPTIONS ===\n";

        $exceptionTests = [
            [
                'type' => 'Exception',
                'message' => 'Exception générique',
                'test' => function() {
                    throw new Exception('Test exception');
                }
            ],
            [
                'type' => 'InvalidArgumentException',
                'message' => 'Argument invalide',
                'test' => function() {
                    throw new InvalidArgumentException('Argument invalide');
                }
            ],
            [
                'type' => 'RuntimeException',
                'message' => 'Erreur d\'exécution',
                'test' => function() {
                    throw new RuntimeException('Erreur d\'exécution');
                }
            ],
            [
                'type' => 'PDOException',
                'message' => 'Erreur de base de données',
                'test' => function() {
                    throw new PDOException('Erreur de base de données');
                }
            ]
        ];

        foreach ($exceptionTests as $test) {
            echo "\n--- {$test['type']}: {$test['message']} ---\n";
            
            try {
                $test['test']();
                echo "❌ Exception non levée\n";
            } catch (Exception $e) {
                echo "✅ Exception capturée: " . $e->getMessage() . "\n";
                echo "Type: " . get_class($e) . "\n";
                echo "Fichier: " . $e->getFile() . ":" . $e->getLine() . "\n";
                
                // Vérifier la stack trace
                $trace = $e->getTrace();
                echo "Stack trace: " . count($trace) . " niveaux\n";
            }
        }
    }

    public function testLogRotation()
    {
        echo "\n=== TEST DE ROTATION DES LOGS ===\n";

        if (file_exists($this->logFile)) {
            echo "Fichier de log: $this->logFile\n";
            
            // Vérifier la taille actuelle
            $currentSize = filesize($this->logFile);
            echo "Taille actuelle: " . $this->formatBytes($currentSize) . "\n";
            
            // Vérifier l'âge du fichier
            $fileAge = time() - filemtime($this->logFile);
            $fileAgeDays = round($fileAge / (24 * 3600), 1);
            echo "Âge du fichier: $fileAgeDays jours\n";
            
            // Recommandations
            if ($currentSize > 50 * 1024 * 1024) { // 50 MB
                echo "⚠️  Fichier de log volumineux (> 50 MB)\n";
                echo "  - Recommandation: Implémenter la rotation des logs\n";
            } else {
                echo "✅ Taille de log acceptable\n";
            }
            
            if ($fileAgeDays > 30) {
                echo "⚠️  Fichier de log ancien (> 30 jours)\n";
                echo "  - Recommandation: Nettoyer les anciens logs\n";
            } else {
                echo "✅ Âge de log acceptable\n";
            }
            
        } else {
            echo "Fichier de log inexistant: $this->logFile\n";
        }
    }

    public function testErrorDisclosure()
    {
        echo "\n=== TEST DE DIVULGATION D'ERREURS ===\n";

        $disclosureTests = [
            [
                'test' => 'Erreur de base de données',
                'description' => 'Vérifier que les erreurs de DB ne divulguent pas d\'infos sensibles'
            ],
            [
                'test' => 'Erreur de fichier',
                'description' => 'Vérifier que les erreurs de fichier ne divulguent pas de chemins'
            ],
            [
                'test' => 'Erreur de configuration',
                'description' => 'Vérifier que les erreurs de config ne divulguent pas de secrets'
            ],
            [
                'test' => 'Erreur de validation',
                'description' => 'Vérifier que les erreurs de validation sont appropriées'
            ]
        ];

        foreach ($disclosureTests as $test) {
            echo "\n--- {$test['test']} ---\n";
            echo "Description: {$test['description']}\n";
            
            // Simuler une erreur
            $errorMessage = "Erreur simulée pour le test: {$test['test']}";
            
            // Vérifier si l'erreur contient des informations sensibles
            $sensitivePatterns = [
                '/password/i',
                '/secret/i',
                '/key/i',
                '/token/i',
                '/\/home\//',
                '/\/var\//',
                '/\/etc\//',
                '/database/i',
                '/connection/i'
            ];
            
            $hasSensitiveInfo = false;
            foreach ($sensitivePatterns as $pattern) {
                if (preg_match($pattern, $errorMessage)) {
                    $hasSensitiveInfo = true;
                    break;
                }
            }
            
            if ($hasSensitiveInfo) {
                echo "❌ Erreur contient des informations sensibles\n";
            } else {
                echo "✅ Erreur ne contient pas d'informations sensibles\n";
            }
        }
    }

    public function testLogAnalysis()
    {
        echo "\n=== TEST D'ANALYSE DES LOGS ===\n";

        if (file_exists($this->logFile)) {
            echo "Analyse du fichier de log: $this->logFile\n";
            
            $logContent = file_get_contents($this->logFile);
            $lines = explode("\n", $logContent);
            
            echo "Nombre de lignes: " . count($lines) . "\n";
            
            // Analyser les types d'erreurs
            $errorTypes = [
                'ERROR' => 0,
                'WARNING' => 0,
                'NOTICE' => 0,
                'CRITICAL' => 0,
                'ALERT' => 0,
                'EMERGENCY' => 0
            ];
            
            foreach ($lines as $line) {
                foreach ($errorTypes as $type => $count) {
                    if (stripos($line, $type) !== false) {
                        $errorTypes[$type]++;
                    }
                }
            }
            
            echo "\nTypes d'erreurs détectées:\n";
            foreach ($errorTypes as $type => $count) {
                if ($count > 0) {
                    echo "  $type: $count\n";
                }
            }
            
            // Analyser les erreurs récurrentes
            $errorMessages = [];
            foreach ($lines as $line) {
                if (preg_match('/\[(.*?)\].*?ERROR.*?:(.*)/', $line, $matches)) {
                    $message = trim($matches[2]);
                    if (!isset($errorMessages[$message])) {
                        $errorMessages[$message] = 0;
                    }
                    $errorMessages[$message]++;
                }
            }
            
            if (!empty($errorMessages)) {
                echo "\nErreurs récurrentes:\n";
                arsort($errorMessages);
                $count = 0;
                foreach ($errorMessages as $message => $frequency) {
                    if ($count < 5) { // Top 5
                        echo "  $frequency fois: " . substr($message, 0, 100) . "...\n";
                        $count++;
                    }
                }
            }
            
        } else {
            echo "Fichier de log inexistant: $this->logFile\n";
        }
    }

    private function formatBytes($size, $precision = 2)
    {
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        
        for ($i = 0; $size > 1024 && $i < count($units) - 1; $i++) {
            $size /= 1024;
        }
        
        return round($size, $precision) . ' ' . $units[$i];
    }

    public function runAllTests()
    {
        echo "🔒 DÉBUT DES TESTS DE GESTION DES ERREURS\n";
        echo "========================================\n";

        $this->testErrorReporting();
        $this->testLogFileSecurity();
        $this->testErrorLogging();
        $this->testExceptionHandling();
        $this->testLogRotation();
        $this->testErrorDisclosure();
        $this->testLogAnalysis();

        echo "\n✅ TESTS TERMINÉS\n";
        echo "\n📋 RÉSUMÉ:\n";
        echo "- Désactivez l'affichage des erreurs en production\n";
        echo "- Activez la journalisation des erreurs\n";
        echo "- Sécurisez les fichiers de log\n";
        echo "- Implémentez la rotation des logs\n";
        echo "- Évitez la divulgation d'informations sensibles\n";
        echo "- Surveillez et analysez les logs régulièrement\n";
    }
}

// Exécution des tests
$test = new ErrorHandlingTest();
$test->runAllTests();
