<?php

/**
 * Script principal pour exécuter tous les tests de sécurité
 */

echo "🔒 SUITE COMPLÈTE DE TESTS DE SÉCURITÉ\n";
echo "======================================\n\n";

// Liste des tests à exécuter
$tests = [
    'EntityValidationTest.php' => 'Validation des entités',
    'SqlInjectionTest.php' => 'Tests d\'injection SQL',
    'AccessControlTest.php' => 'Contrôle d\'accès',
    'SecurityHeadersTest.php' => 'En-têtes de sécurité',
    'FormSecurityTest.php' => 'Sécurité des formulaires',
    'SessionSecurityTest.php' => 'Sécurité des sessions',
    'RouteSecurityTest.php' => 'Sécurité des routes',
    'FileUploadTest.php' => 'Tests d\'upload de fichiers',
    'PasswordSecurityTest.php' => 'Sécurité des mots de passe',
    'ErrorHandlingTest.php' => 'Gestion des erreurs',
    'PerformanceSecurityTest.php' => 'Sécurité et performance',
    'CommonVulnerabilitiesTest.php' => 'Vulnérabilités communes',
    'HttpSecurityHeadersTest.php' => 'En-têtes HTTP de sécurité',
    'PermissionsTest.php' => 'Permissions de fichiers',
    'SecurityVulnerabilitiesTest.php' => 'Vulnérabilités de sécurité'
];

$totalTests = count($tests);
$currentTest = 0;

foreach ($tests as $testFile => $description) {
    $currentTest++;
    echo "📋 Test $currentTest/$totalTests: $description\n";
    echo str_repeat('-', 50) . "\n";
    
    if (file_exists($testFile)) {
        try {
            include $testFile;
            echo "✅ Test terminé avec succès\n";
        } catch (Exception $e) {
            echo "❌ Erreur lors de l'exécution: " . $e->getMessage() . "\n";
        }
    } else {
        echo "⚠️  Fichier de test non trouvé: $testFile\n";
    }
    
    echo "\n" . str_repeat('=', 60) . "\n\n";
}

echo "🎯 RÉSUMÉ FINAL\n";
echo "===============\n";
echo "Tous les tests de sécurité ont été exécutés.\n";
echo "Consultez les résultats ci-dessus pour identifier les problèmes de sécurité.\n\n";
echo "📝 RECOMMANDATIONS GÉNÉRALES:\n";
echo "- Vérifiez régulièrement les logs de sécurité\n";
echo "- Mettez à jour les dépendances régulièrement\n";
echo "- Effectuez des audits de sécurité périodiques\n";
echo "- Testez les nouvelles fonctionnalités avant déploiement\n";
echo "- Formez l'équipe aux bonnes pratiques de sécurité\n";
