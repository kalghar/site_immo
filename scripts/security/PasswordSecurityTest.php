<?php

/**
 * Script de test de sécurité des mots de passe
 * Vérifie que les mots de passe sont correctement sécurisés
 */

class PasswordSecurityTest
{
    public function testPasswordComplexity()
    {
        echo "=== TEST DE COMPLEXITÉ DES MOTS DE PASSE ===\n";

        $passwordTests = [
            [
                'password' => '123',
                'description' => 'Mot de passe très court',
                'expected' => 'faible'
            ],
            [
                'password' => 'password',
                'description' => 'Mot de passe simple',
                'expected' => 'faible'
            ],
            [
                'password' => 'Password',
                'description' => 'Mot de passe avec majuscule',
                'expected' => 'faible'
            ],
            [
                'password' => 'Password123',
                'description' => 'Mot de passe avec chiffre',
                'expected' => 'faible'
            ],
            [
                'password' => 'Password123!',
                'description' => 'Mot de passe avec caractère spécial',
                'expected' => 'fort'
            ],
            [
                'password' => 'MySecureP@ssw0rd!',
                'description' => 'Mot de passe très sécurisé',
                'expected' => 'très fort'
            ],
            [
                'password' => 'admin',
                'description' => 'Mot de passe commun',
                'expected' => 'très faible'
            ],
            [
                'password' => 'qwerty',
                'description' => 'Mot de passe de clavier',
                'expected' => 'très faible'
            ],
            [
                'password' => '12345678',
                'description' => 'Mot de passe numérique',
                'expected' => 'très faible'
            ],
            [
                'password' => 'abcdefgh',
                'description' => 'Mot de passe alphabétique',
                'expected' => 'très faible'
            ],
            [
                'password' => 'Password123!@#',
                'description' => 'Mot de passe avec plusieurs caractères spéciaux',
                'expected' => 'très fort'
            ],
            [
                'password' => 'MyVeryLongPassword123!@#',
                'description' => 'Mot de passe très long',
                'expected' => 'très fort'
            ]
        ];

        foreach ($passwordTests as $test) {
            echo "\n--- {$test['description']} ---\n";
            echo "Mot de passe: {$test['password']}\n";
            
            $strength = $this->calculatePasswordStrength($test['password']);
            $expected = $test['expected'];
            
            echo "Force calculée: $strength\n";
            echo "Force attendue: $expected\n";
            
            if ($this->matchesExpectedStrength($strength, $expected)) {
                echo "✅ Force correspond à l'attente\n";
            } else {
                echo "⚠️  Force ne correspond pas à l'attente\n";
            }
        }
    }

    public function testPasswordHashing()
    {
        echo "\n=== TEST DE HACHAGE DES MOTS DE PASSE ===\n";

        $passwords = [
            'Password123!',
            'MySecureP@ssw0rd!',
            'admin',
            'qwerty',
            '12345678'
        ];

        foreach ($passwords as $password) {
            echo "\n--- Mot de passe: $password ---\n";
            
            // Simuler le hachage avec password_hash
            $hash = password_hash($password, PASSWORD_DEFAULT);
            echo "Hash généré: " . substr($hash, 0, 20) . "...\n";
            
            // Vérifier la longueur du hash
            $hashLength = strlen($hash);
            echo "Longueur du hash: $hashLength caractères\n";
            
            if ($hashLength >= 60) {
                echo "✅ Hash de longueur appropriée\n";
            } else {
                echo "❌ Hash trop court\n";
            }
            
            // Vérifier que le hash est différent du mot de passe original
            if ($hash !== $password) {
                echo "✅ Hash différent du mot de passe original\n";
            } else {
                echo "❌ Hash identique au mot de passe original\n";
            }
            
            // Vérifier la vérification du mot de passe
            if (password_verify($password, $hash)) {
                echo "✅ Vérification du mot de passe réussie\n";
            } else {
                echo "❌ Échec de la vérification du mot de passe\n";
            }
            
            // Vérifier avec un mauvais mot de passe
            $wrongPassword = $password . 'wrong';
            if (!password_verify($wrongPassword, $hash)) {
                echo "✅ Rejet du mauvais mot de passe\n";
            } else {
                echo "❌ Acceptation du mauvais mot de passe\n";
            }
        }
    }

    public function testPasswordReuse()
    {
        echo "\n=== TEST DE RÉUTILISATION DES MOTS DE PASSE ===\n";

        $userPasswords = [
            'user1' => 'Password123!',
            'user2' => 'Password123!', // Même mot de passe
            'user3' => 'MySecureP@ssw0rd!',
            'user4' => 'Password123!', // Même mot de passe
            'user5' => 'AnotherPassword456!'
        ];

        $passwordHashes = [];
        $duplicatePasswords = [];

        foreach ($userPasswords as $user => $password) {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $passwordHashes[$user] = $hash;
            
            // Vérifier si ce mot de passe a déjà été utilisé
            $found = false;
            foreach ($passwordHashes as $otherUser => $otherHash) {
                if ($otherUser !== $user && password_verify($password, $otherHash)) {
                    $found = true;
                    $duplicatePasswords[] = [
                        'user1' => $otherUser,
                        'user2' => $user,
                        'password' => $password
                    ];
                    break;
                }
            }
            
            if ($found) {
                echo "⚠️  Mot de passe réutilisé par $user\n";
            } else {
                echo "✅ Mot de passe unique pour $user\n";
            }
        }

        if (!empty($duplicatePasswords)) {
            echo "\n--- Mots de passe dupliqués détectés ---\n";
            foreach ($duplicatePasswords as $duplicate) {
                echo "Utilisateurs: {$duplicate['user1']} et {$duplicate['user2']}\n";
                echo "Mot de passe: {$duplicate['password']}\n";
            }
        }
    }

    public function testPasswordPolicies()
    {
        echo "\n=== TEST DES POLITIQUES DE MOTS DE PASSE ===\n";

        $policies = [
            [
                'name' => 'Longueur minimale',
                'description' => 'Au moins 8 caractères',
                'test' => function($password) {
                    return strlen($password) >= 8;
                }
            ],
            [
                'name' => 'Majuscule requise',
                'description' => 'Au moins une lettre majuscule',
                'test' => function($password) {
                    return preg_match('/[A-Z]/', $password);
                }
            ],
            [
                'name' => 'Minuscule requise',
                'description' => 'Au moins une lettre minuscule',
                'test' => function($password) {
                    return preg_match('/[a-z]/', $password);
                }
            ],
            [
                'name' => 'Chiffre requis',
                'description' => 'Au moins un chiffre',
                'test' => function($password) {
                    return preg_match('/[0-9]/', $password);
                }
            ],
            [
                'name' => 'Caractère spécial requis',
                'description' => 'Au moins un caractère spécial',
                'test' => function($password) {
                    return preg_match('/[^A-Za-z0-9]/', $password);
                }
            ],
            [
                'name' => 'Pas de mots communs',
                'description' => 'Pas de mots du dictionnaire',
                'test' => function($password) {
                    $commonWords = ['password', 'admin', 'qwerty', '123456', 'abc123'];
                    $lowerPassword = strtolower($password);
                    foreach ($commonWords as $word) {
                        if (strpos($lowerPassword, $word) !== false) {
                            return false;
                        }
                    }
                    return true;
                }
            ]
        ];

        $testPasswords = [
            'Password123!',
            'MySecureP@ssw0rd!',
            'admin',
            'qwerty',
            '12345678',
            'abcdefgh'
        ];

        foreach ($testPasswords as $password) {
            echo "\n--- Mot de passe: $password ---\n";
            
            $passedPolicies = 0;
            $totalPolicies = count($policies);
            
            foreach ($policies as $policy) {
                $result = $policy['test']($password);
                $status = $result ? '✅' : '❌';
                echo "$status {$policy['name']}: {$policy['description']}\n";
                
                if ($result) {
                    $passedPolicies++;
                }
            }
            
            $percentage = round(($passedPolicies / $totalPolicies) * 100, 1);
            echo "Politiques respectées: $passedPolicies/$totalPolicies ($percentage%)\n";
        }
    }

    public function testPasswordBruteForce()
    {
        echo "\n=== TEST DE PROTECTION CONTRE LA FORCE BRUTE ===\n";

        $commonPasswords = [
            '123456',
            'password',
            '123456789',
            '12345678',
            '12345',
            '1234567',
            '1234567890',
            'qwerty',
            'abc123',
            'admin',
            'letmein',
            'welcome',
            'monkey',
            '1234',
            'dragon',
            'master',
            'hello',
            'login',
            'princess',
            'qwertyuiop'
        ];

        echo "Test de protection contre les mots de passe communs:\n";
        
        $blockedCount = 0;
        foreach ($commonPasswords as $password) {
            $strength = $this->calculatePasswordStrength($password);
            
            if ($strength === 'très faible' || $strength === 'faible') {
                $blockedCount++;
                echo "❌ Mot de passe bloqué: $password (force: $strength)\n";
            } else {
                echo "✅ Mot de passe accepté: $password (force: $strength)\n";
            }
        }
        
        $blockedPercentage = round(($blockedCount / count($commonPasswords)) * 100, 1);
        echo "\nMots de passe bloqués: $blockedCount/" . count($commonPasswords) . " ($blockedPercentage%)\n";
        
        if ($blockedPercentage >= 80) {
            echo "✅ Protection efficace contre les mots de passe communs\n";
        } else {
            echo "⚠️  Protection insuffisante contre les mots de passe communs\n";
        }
    }

    public function testPasswordExpiration()
    {
        echo "\n=== TEST D'EXPIRATION DES MOTS DE PASSE ===\n";

        $expirationTests = [
            [
                'days' => 30,
                'description' => 'Expiration après 30 jours',
                'security' => 'faible'
            ],
            [
                'days' => 90,
                'description' => 'Expiration après 90 jours',
                'security' => 'moyenne'
            ],
            [
                'days' => 180,
                'description' => 'Expiration après 180 jours',
                'security' => 'bonne'
            ],
            [
                'days' => 365,
                'description' => 'Expiration après 1 an',
                'security' => 'faible'
            ],
            [
                'days' => 0,
                'description' => 'Pas d\'expiration',
                'security' => 'très faible'
            ]
        ];

        foreach ($expirationTests as $test) {
            echo "\n--- {$test['description']} ---\n";
            echo "Durée: {$test['days']} jours\n";
            echo "Sécurité: {$test['security']}\n";
            
            if ($test['days'] === 0) {
                echo "❌ Aucune expiration (très risqué)\n";
            } elseif ($test['days'] <= 30) {
                echo "⚠️  Expiration très courte (peut être gênant)\n";
            } elseif ($test['days'] <= 90) {
                echo "✅ Expiration appropriée\n";
            } elseif ($test['days'] <= 180) {
                echo "✅ Expiration raisonnable\n";
            } else {
                echo "⚠️  Expiration trop longue\n";
            }
        }
    }

    private function calculatePasswordStrength($password)
    {
        $score = 0;
        $length = strlen($password);
        
        // Longueur
        if ($length >= 8) $score++;
        if ($length >= 12) $score++;
        if ($length >= 16) $score++;
        
        // Complexité
        if (preg_match('/[a-z]/', $password)) $score++;
        if (preg_match('/[A-Z]/', $password)) $score++;
        if (preg_match('/[0-9]/', $password)) $score++;
        if (preg_match('/[^A-Za-z0-9]/', $password)) $score++;
        
        // Mots communs
        $commonWords = ['password', 'admin', 'qwerty', '123456', 'abc123'];
        $lowerPassword = strtolower($password);
        $hasCommonWord = false;
        foreach ($commonWords as $word) {
            if (strpos($lowerPassword, $word) !== false) {
                $hasCommonWord = true;
                break;
            }
        }
        
        if ($hasCommonWord) {
            $score -= 2;
        }
        
        // Évaluation finale
        if ($score <= 2) return 'très faible';
        if ($score <= 4) return 'faible';
        if ($score <= 6) return 'moyen';
        if ($score <= 8) return 'fort';
        return 'très fort';
    }

    private function matchesExpectedStrength($actual, $expected)
    {
        $strengthOrder = ['très faible', 'faible', 'moyen', 'fort', 'très fort'];
        $actualIndex = array_search($actual, $strengthOrder);
        $expectedIndex = array_search($expected, $strengthOrder);
        
        return $actualIndex >= $expectedIndex;
    }

    public function runAllTests()
    {
        echo "🔒 DÉBUT DES TESTS DE SÉCURITÉ DES MOTS DE PASSE\n";
        echo "==============================================\n";

        $this->testPasswordComplexity();
        $this->testPasswordHashing();
        $this->testPasswordReuse();
        $this->testPasswordPolicies();
        $this->testPasswordBruteForce();
        $this->testPasswordExpiration();

        echo "\n✅ TESTS TERMINÉS\n";
        echo "\n📋 RÉSUMÉ:\n";
        echo "- Implémentez des politiques de mots de passe strictes\n";
        echo "- Utilisez le hachage sécurisé (password_hash)\n";
        echo "- Détectez la réutilisatio des mots de passe\n";
        echo "- Protégez contre les attaques par force brute\n";
        echo "- Considérez l'expiration des mots de passe\n";
        echo "- Éduquez les utilisateurs sur la sécurité\n";
    }
}

// Exécution des tests
$test = new PasswordSecurityTest();
$test->runAllTests();
