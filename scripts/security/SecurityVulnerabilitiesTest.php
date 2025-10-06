<?php

/**
 * Script de test des vulnérabilités de sécurité
 * Vérifie que l'application est protégée contre les attaques courantes
 */

class SecurityVulnerabilitiesTest
{
    private $baseUrl;

    public function __construct($baseUrl = 'http://localhost:8080')
    {
        $this->baseUrl = $baseUrl;
    }

    public function testSqlInjection()
    {
        echo "=== TEST D'INJECTION SQL ===\n";

        $sqlPayloads = [
            "'; DROP TABLE users; --",
            "admin' OR '1'='1",
            "1' UNION SELECT password FROM users --"
        ];

        $testEndpoints = [
            '/login' => 'Page de connexion',
            '/register' => 'Page d\'inscription'
        ];

        foreach ($testEndpoints as $endpoint => $description) {
            echo "\n--- $description ($endpoint) ---\n";
            
            $vulnerableCount = 0;
            foreach ($sqlPayloads as $payload) {
                $url = $this->baseUrl . $endpoint;
                $response = $this->makeRequest($url, 'POST', [
                    'email' => $payload,
                    'password' => $payload
                ]);
                
                if ($this->detectSqlInjection($response)) {
                    $vulnerableCount++;
                    echo "❌ Vulnérabilité détectée avec: " . substr($payload, 0, 30) . "...\n";
                }
            }
            
            if ($vulnerableCount === 0) {
                echo "✅ Aucune vulnérabilité SQL détectée\n";
            } else {
                echo "⚠️  $vulnerableCount vulnérabilité(s) SQL détectée(s)\n";
            }
        }
    }

    public function testXssVulnerabilities()
    {
        echo "\n=== TEST DE VULNÉRABILITÉS XSS ===\n";

        $xssPayloads = [
            "<script>alert('XSS')</script>",
            "<img src=x onerror=alert('XSS')>",
            "<svg onload=alert('XSS')>"
        ];

        $testEndpoints = [
            '/register' => 'Page d\'inscription',
            '/contact' => 'Page de contact'
        ];

        foreach ($testEndpoints as $endpoint => $description) {
            echo "\n--- $description ($endpoint) ---\n";
            
            $vulnerableCount = 0;
            foreach ($xssPayloads as $payload) {
                $url = $this->baseUrl . $endpoint;
                $response = $this->makeRequest($url, 'POST', [
                    'title' => $payload,
                    'description' => $payload,
                    'name' => $payload,
                    'message' => $payload
                ]);
                
                if ($this->detectXss($response, $payload)) {
                    $vulnerableCount++;
                    echo "❌ Vulnérabilité XSS détectée avec: " . substr($payload, 0, 30) . "...\n";
                }
            }
            
            if ($vulnerableCount === 0) {
                echo "✅ Aucune vulnérabilité XSS détectée\n";
            } else {
                echo "⚠️  $vulnerableCount vulnérabilité(s) XSS détectée(s)\n";
            }
        }
    }

    public function testCsrfVulnerabilities()
    {
        echo "\n=== TEST DE VULNÉRABILITÉS CSRF ===\n";

        $csrfEndpoints = [
            '/listing/new' => 'Création d\'annonce',
            '/contact' => 'Page de contact'
        ];

        foreach ($csrfEndpoints as $endpoint => $description) {
            echo "\n--- $description ($endpoint) ---\n";
            
            $url = $this->baseUrl . $endpoint;
            
            // Test sans token CSRF
            $response = $this->makeRequest($url, 'POST', [
                'title' => 'Test CSRF',
                'description' => 'Test de vulnérabilité CSRF'
            ]);
            
            if ($this->detectCsrfVulnerability($response)) {
                echo "❌ Vulnérabilité CSRF détectée\n";
            } else {
                echo "✅ Protection CSRF active\n";
            }
        }
    }

    private function makeRequest($url, $method = 'GET', $data = [])
    {
        $context = stream_context_create([
            'http' => [
                'method' => $method,
                'timeout' => 10,
                'ignore_errors' => true,
                'header' => "User-Agent: SecurityTest/1.0\r\n"
            ]
        ]);

        if ($method === 'POST' && !empty($data)) {
            $postData = http_build_query($data);
            $context = stream_context_create([
                'http' => [
                    'method' => 'POST',
                    'timeout' => 10,
                    'ignore_errors' => true,
                    'header' => "User-Agent: SecurityTest/1.0\r\nContent-Type: application/x-www-form-urlencoded\r\n",
                    'content' => $postData
                ]
            ]);
        }

        $response = file_get_contents($url, false, $context);
        return $response;
    }

    private function detectSqlInjection($response)
    {
        $sqlErrorPatterns = [
            '/SQL syntax/i',
            '/MySQL server version/i',
            '/PostgreSQL query failed/i',
            '/Incorrect syntax near/i'
        ];

        foreach ($sqlErrorPatterns as $pattern) {
            if (preg_match($pattern, $response)) {
                return true;
            }
        }

        return false;
    }

    private function detectXss($response, $payload)
    {
        // Vérifier si le payload est présent dans la réponse sans échappement
        $escapedPayload = htmlspecialchars($payload, ENT_QUOTES, 'UTF-8');
        
        if (strpos($response, $payload) !== false && strpos($response, $escapedPayload) === false) {
            return true;
        }

        return false;
    }

    private function detectCsrfVulnerability($response)
    {
        // Vérifier si la réponse indique une vulnérabilité CSRF
        $csrfPatterns = [
            '/CSRF token/i',
            '/Invalid CSRF token/i',
            '/CSRF protection/i'
        ];

        foreach ($csrfPatterns as $pattern) {
            if (preg_match($pattern, $response)) {
                return false; // Protection CSRF active
            }
        }

        // Si aucune mention de CSRF, considérer comme vulnérable
        return true;
    }

    public function runAllTests()
    {
        echo "🔒 DÉBUT DES TESTS DE VULNÉRABILITÉS DE SÉCURITÉ\n";
        echo "==============================================\n";

        $this->testSqlInjection();
        $this->testXssVulnerabilities();
        $this->testCsrfVulnerabilities();

        echo "\n✅ TESTS TERMINÉS\n";
        echo "\n📋 RÉSUMÉ:\n";
        echo "- Protégez contre les injections SQL\n";
        echo "- Échappez le contenu HTML (XSS)\n";
        echo "- Implémentez la protection CSRF\n";
    }
}

// Exécution des tests
$test = new SecurityVulnerabilitiesTest();
$test->runAllTests();