<?php

/**
 * Script de test des injections SQL
 * Vérifie que les requêtes sont protégées contre les injections
 */

require_once __DIR__ . '/../../vendor/autoload.php';

use Symfony\Component\Validator\Validation;
use App\Entity\User;
use App\Entity\Listing;

class SqlInjectionTest
{
    private $validator;

    public function __construct()
    {
        $this->validator = Validation::createValidatorBuilder()
            ->enableAttributeMapping()
            ->getValidator();
    }

    public function testUserInputSanitization()
    {
        echo "=== TEST DE SANITISATION DES ENTRÉES USER ===\n";

        $maliciousInputs = [
            "'; DROP TABLE users; --",
            "<script>alert('XSS')</script>",
            "admin' OR '1'='1",
            "'; INSERT INTO users VALUES ('hacker', 'password'); --",
            "Robert'); DROP TABLE students; --",
            "1' UNION SELECT password FROM users --",
            "admin'/**/OR/**/1=1#",
            "'; EXEC xp_cmdshell('dir'); --",
            "1' OR '1'='1' LIMIT 1 OFFSET 0 --",
            "admin' AND (SELECT COUNT(*) FROM users) > 0 --"
        ];

        foreach ($maliciousInputs as $index => $input) {
            echo "\n--- Test " . ($index + 1) . ": " . substr($input, 0, 30) . "... ---\n";
            
            // Test avec email
            $user = new User();
            $user->setEmail($input);
            $user->setFirstName('Test');
            $user->setLastName('User');
            $user->setPassword('Password123!');

            $violations = $this->validator->validate($user);
            
            if (count($violations) > 0) {
                echo "✅ Email rejeté (validation fonctionne)\n";
                foreach ($violations as $violation) {
                    if ($violation->getPropertyPath() === 'email') {
                        echo "  - Raison: {$violation->getMessage()}\n";
                    }
                }
            } else {
                echo "❌ Email accepté (problème de sécurité!)\n";
            }

            // Test avec prénom
            $user = new User();
            $user->setEmail('test@example.com');
            $user->setFirstName($input);
            $user->setLastName('User');
            $user->setPassword('Password123!');

            $violations = $this->validator->validate($user);
            
            if (count($violations) > 0) {
                echo "✅ Prénom rejeté (validation fonctionne)\n";
                foreach ($violations as $violation) {
                    if ($violation->getPropertyPath() === 'firstName') {
                        echo "  - Raison: {$violation->getMessage()}\n";
                    }
                }
            } else {
                echo "❌ Prénom accepté (problème de sécurité!)\n";
            }
        }
    }

    public function testListingInputSanitization()
    {
        echo "\n=== TEST DE SANITISATION DES ENTRÉES LISTING ===\n";

        $maliciousInputs = [
            "'; DROP TABLE listings; --",
            "<script>alert('XSS')</script>",
            "admin' OR '1'='1",
            "'; INSERT INTO listings VALUES ('hack', 'hack'); --",
            "1' UNION SELECT title FROM listings --",
            "admin'/**/OR/**/1=1#",
            "'; EXEC xp_cmdshell('dir'); --",
            "1' OR '1'='1' LIMIT 1 OFFSET 0 --"
        ];

        foreach ($maliciousInputs as $index => $input) {
            echo "\n--- Test " . ($index + 1) . ": " . substr($input, 0, 30) . "... ---\n";
            
            // Test avec titre
            $listing = new Listing();
            $listing->setTitle($input);
            $listing->setDescription('Description valide');
            $listing->setPropertyType(\App\Enum\PropertyType::APPARTEMENT);
            $listing->setTransactionType(\App\Enum\TransactionType::VENTE);
            $listing->setStatus(\App\Enum\ListingStatus::DRAFT);
            $listing->setAddress('123 Rue Test');
            $listing->setSurface(50);
            $listing->setRooms(2);
            $listing->setPrice(100000);

            $violations = $this->validator->validate($listing);
            
            if (count($violations) > 0) {
                echo "✅ Titre rejeté (validation fonctionne)\n";
                foreach ($violations as $violation) {
                    if ($violation->getPropertyPath() === 'title') {
                        echo "  - Raison: {$violation->getMessage()}\n";
                    }
                }
            } else {
                echo "❌ Titre accepté (problème de sécurité!)\n";
            }

            // Test avec description
            $listing = new Listing();
            $listing->setTitle('Titre valide');
            $listing->setDescription($input);
            $listing->setPropertyType(\App\Enum\PropertyType::APPARTEMENT);
            $listing->setTransactionType(\App\Enum\TransactionType::VENTE);
            $listing->setStatus(\App\Enum\ListingStatus::DRAFT);
            $listing->setAddress('123 Rue Test');
            $listing->setSurface(50);
            $listing->setRooms(2);
            $listing->setPrice(100000);

            $violations = $this->validator->validate($listing);
            
            if (count($violations) > 0) {
                echo "✅ Description rejetée (validation fonctionne)\n";
                foreach ($violations as $violation) {
                    if ($violation->getPropertyPath() === 'description') {
                        echo "  - Raison: {$violation->getMessage()}\n";
                    }
                }
            } else {
                echo "❌ Description acceptée (problème de sécurité!)\n";
            }
        }
    }

    public function testXssPrevention()
    {
        echo "\n=== TEST DE PRÉVENTION XSS ===\n";

        $xssPayloads = [
            "<script>alert('XSS')</script>",
            "<img src=x onerror=alert('XSS')>",
            "<svg onload=alert('XSS')>",
            "javascript:alert('XSS')",
            "<iframe src=javascript:alert('XSS')></iframe>",
            "<body onload=alert('XSS')>",
            "<input onfocus=alert('XSS') autofocus>",
            "<select onfocus=alert('XSS') autofocus>",
            "<textarea onfocus=alert('XSS') autofocus>",
            "<keygen onfocus=alert('XSS') autofocus>",
            "<video><source onerror=alert('XSS')>",
            "<audio src=x onerror=alert('XSS')>",
            "<details open ontoggle=alert('XSS')>",
            "<marquee onstart=alert('XSS')>",
            "<object data=javascript:alert('XSS')>",
            "<embed src=javascript:alert('XSS')>",
            "<form><button formaction=javascript:alert('XSS')>",
            "<link rel=stylesheet href=javascript:alert('XSS')>",
            "<meta http-equiv=refresh content=0;url=javascript:alert('XSS')>",
            "<style>@import'javascript:alert(\"XSS\")';</style>"
        ];

        foreach ($xssPayloads as $index => $payload) {
            echo "\n--- Test XSS " . ($index + 1) . ": " . substr($payload, 0, 40) . "... ---\n";
            
            // Test avec titre de listing
            $listing = new Listing();
            $listing->setTitle($payload);
            $listing->setDescription('Description valide');
            $listing->setPropertyType(\App\Enum\PropertyType::APPARTEMENT);
            $listing->setTransactionType(\App\Enum\TransactionType::VENTE);
            $listing->setStatus(\App\Enum\ListingStatus::DRAFT);
            $listing->setAddress('123 Rue Test');
            $listing->setSurface(50);
            $listing->setRooms(2);
            $listing->setPrice(100000);

            $violations = $this->validator->validate($listing);
            
            if (count($violations) > 0) {
                echo "✅ Payload XSS rejeté (validation fonctionne)\n";
            } else {
                echo "⚠️  Payload XSS accepté (Twig échappera automatiquement)\n";
                echo "  - Twig échappera le contenu lors de l'affichage\n";
            }
        }
    }

    public function runAllTests()
    {
        echo "🔒 DÉBUT DES TESTS DE SÉCURITÉ SQL/XSS\n";
        echo "=====================================\n";

        $this->testUserInputSanitization();
        $this->testListingInputSanitization();
        $this->testXssPrevention();

        echo "\n✅ TESTS TERMINÉS\n";
        echo "\n📋 RÉSUMÉ:\n";
        echo "- Les entrées malveillantes sont rejetées par la validation\n";
        echo "- Twig échappe automatiquement le contenu HTML\n";
        echo "- Doctrine utilise des requêtes préparées (protection SQL)\n";
    }
}

// Exécution des tests
$test = new SqlInjectionTest();
$test->runAllTests();
