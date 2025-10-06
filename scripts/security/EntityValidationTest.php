<?php

/**
 * Script de test des validations d'entités
 * Vérifie que toutes les contraintes de validation fonctionnent
 */

require_once __DIR__ . '/../../vendor/autoload.php';

use Symfony\Component\Validator\Validation;
use App\Entity\User;
use App\Entity\Listing;
use App\Entity\Photo;
use App\Enum\PropertyType;
use App\Enum\TransactionType;
use App\Enum\ListingStatus;

class EntityValidationTest
{
    private $validator;

    public function __construct()
    {
        $this->validator = Validation::createValidatorBuilder()
            ->enableAttributeMapping()
            ->getValidator();
    }

    public function testUserValidation()
    {
        echo "=== TEST DE VALIDATION USER ===\n";

        // Test 1: Email invalide
        $user = new User();
        $user->setEmail('email-invalide');
        $user->setFirstName('John');
        $user->setLastName('Doe');
        $user->setPassword('password123');

        $violations = $this->validator->validate($user);
        $this->displayViolations('Email invalide', $violations);

        // Test 2: Prénom trop court
        $user = new User();
        $user->setEmail('test@example.com');
        $user->setFirstName('A'); // Trop court
        $user->setLastName('Doe');
        $user->setPassword('password123');

        $violations = $this->validator->validate($user);
        $this->displayViolations('Prénom trop court', $violations);

        // Test 3: Mot de passe trop simple
        $user = new User();
        $user->setEmail('test@example.com');
        $user->setFirstName('John');
        $user->setLastName('Doe');
        $user->setPassword('123'); // Trop simple

        $violations = $this->validator->validate($user);
        $this->displayViolations('Mot de passe trop simple', $violations);

        // Test 4: Utilisateur valide
        $user = new User();
        $user->setEmail('test@example.com');
        $user->setFirstName('John');
        $user->setLastName('Doe');
        $user->setPassword('Password123!');

        $violations = $this->validator->validate($user);
        $this->displayViolations('Utilisateur valide', $violations);
    }

    public function testListingValidation()
    {
        echo "\n=== TEST DE VALIDATION LISTING ===\n";

        // Test 1: Titre vide
        $listing = new Listing();
        $listing->setTitle(''); // Vide
        $listing->setDescription('Description valide');
        $listing->setPropertyType(PropertyType::APPARTEMENT);
        $listing->setTransactionType(TransactionType::VENTE);
        $listing->setStatus(ListingStatus::DRAFT);
        $listing->setAddress('123 Rue Test');
        $listing->setSurface(50);
        $listing->setRooms(2);
        $listing->setPrice(100000);

        $violations = $this->validator->validate($listing);
        $this->displayViolations('Titre vide', $violations);

        // Test 2: Prix négatif
        $listing = new Listing();
        $listing->setTitle('Titre valide');
        $listing->setDescription('Description valide');
        $listing->setPropertyType(PropertyType::APPARTEMENT);
        $listing->setTransactionType(TransactionType::VENTE);
        $listing->setStatus(ListingStatus::DRAFT);
        $listing->setAddress('123 Rue Test');
        $listing->setSurface(50);
        $listing->setRooms(2);
        $listing->setPrice(-1000); // Négatif

        $violations = $this->validator->validate($listing);
        $this->displayViolations('Prix négatif', $violations);

        // Test 3: Surface nulle
        $listing = new Listing();
        $listing->setTitle('Titre valide');
        $listing->setDescription('Description valide');
        $listing->setPropertyType(PropertyType::APPARTEMENT);
        $listing->setTransactionType(TransactionType::VENTE);
        $listing->setStatus(ListingStatus::DRAFT);
        $listing->setAddress('123 Rue Test');
        $listing->setSurface(0); // Nul
        $listing->setRooms(2);
        $listing->setPrice(100000);

        $violations = $this->validator->validate($listing);
        $this->displayViolations('Surface nulle', $violations);

        // Test 4: Listing valide
        $listing = new Listing();
        $listing->setTitle('Titre valide');
        $listing->setDescription('Description valide');
        $listing->setPropertyType(PropertyType::APPARTEMENT);
        $listing->setTransactionType(TransactionType::VENTE);
        $listing->setStatus(ListingStatus::DRAFT);
        $listing->setAddress('123 Rue Test');
        $listing->setSurface(50);
        $listing->setRooms(2);
        $listing->setPrice(100000);

        $violations = $this->validator->validate($listing);
        $this->displayViolations('Listing valide', $violations);
    }

    public function testPhotoValidation()
    {
        echo "\n=== TEST DE VALIDATION PHOTO ===\n";

        // Test 1: Nom vide
        $photo = new Photo();
        $photo->setName(''); // Vide
        $photo->setAlt('Alt valide');
        $photo->setDisplayOrder(1);

        $violations = $this->validator->validate($photo);
        $this->displayViolations('Nom de photo vide', $violations);

        // Test 2: Alt vide
        $photo = new Photo();
        $photo->setName('photo.jpg');
        $photo->setAlt(''); // Vide
        $photo->setDisplayOrder(1);

        $violations = $this->validator->validate($photo);
        $this->displayViolations('Alt de photo vide', $violations);

        // Test 3: Photo valide
        $photo = new Photo();
        $photo->setName('photo.jpg');
        $photo->setAlt('Description de la photo');
        $photo->setDisplayOrder(1);

        $violations = $this->validator->validate($photo);
        $this->displayViolations('Photo valide', $violations);
    }

    private function displayViolations($testName, $violations)
    {
        echo "\n--- $testName ---\n";
        
        if (count($violations) === 0) {
            echo "✅ Aucune violation (valide)\n";
        } else {
            echo "❌ Violations détectées:\n";
            foreach ($violations as $violation) {
                echo "  - {$violation->getPropertyPath()}: {$violation->getMessage()}\n";
            }
        }
    }

    public function runAllTests()
    {
        echo "🔒 DÉBUT DES TESTS DE VALIDATION D'ENTITÉS\n";
        echo "==========================================\n";

        $this->testUserValidation();
        $this->testListingValidation();
        $this->testPhotoValidation();

        echo "\n✅ TESTS TERMINÉS\n";
    }
}

// Exécution des tests
$test = new EntityValidationTest();
$test->runAllTests();
