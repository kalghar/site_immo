# Tests de Sécurité

Cette suite de tests de sécurité permet de vérifier que l'application est protégée contre les vulnérabilités courantes.

## Scripts de Test Disponibles

### 1. EntityValidationTest.php
- **Objectif** : Vérifier la validation des entités
- **Tests** : Contraintes de validation, types de données, longueurs
- **Usage** : `php EntityValidationTest.php`

### 2. SqlInjectionTest.php
- **Objectif** : Tester la protection contre les injections SQL
- **Tests** : Payloads SQL malveillants, requêtes dangereuses
- **Usage** : `php SqlInjectionTest.php`

### 3. AccessControlTest.php
- **Objectif** : Vérifier le contrôle d'accès
- **Tests** : Authentification, autorisation, routes protégées
- **Usage** : `php AccessControlTest.php`

### 4. SecurityHeadersTest.php
- **Objectif** : Vérifier les en-têtes de sécurité
- **Tests** : X-Frame-Options, X-Content-Type-Options, CSP
- **Usage** : `php SecurityHeadersTest.php`

### 5. FormSecurityTest.php
- **Objectif** : Tester la sécurité des formulaires
- **Tests** : Tokens CSRF, validation côté serveur
- **Usage** : `php FormSecurityTest.php`

### 6. SessionSecurityTest.php
- **Objectif** : Vérifier la sécurité des sessions
- **Tests** : IDs de session, timeouts, régénération
- **Usage** : `php SessionSecurityTest.php`

### 7. RouteSecurityTest.php
- **Objectif** : Tester la sécurité des routes
- **Tests** : Routes protégées, redirections, accès non autorisé
- **Usage** : `php RouteSecurityTest.php`

### 8. FileUploadTest.php
- **Objectif** : Vérifier la sécurité des uploads
- **Tests** : Types de fichiers, tailles, validation
- **Usage** : `php FileUploadTest.php`

### 9. PasswordSecurityTest.php
- **Objectif** : Tester la sécurité des mots de passe
- **Tests** : Complexité, hachage, stockage
- **Usage** : `php PasswordSecurityTest.php`

### 10. ErrorHandlingTest.php
- **Objectif** : Vérifier la gestion des erreurs
- **Tests** : Messages d'erreur, divulgation d'informations
- **Usage** : `php ErrorHandlingTest.php`

### 11. PerformanceSecurityTest.php
- **Objectif** : Tester la sécurité et les performances
- **Tests** : DDoS, rate limiting, timeouts
- **Usage** : `php PerformanceSecurityTest.php`

### 12. CommonVulnerabilitiesTest.php
- **Objectif** : Tester les vulnérabilités communes
- **Tests** : OWASP Top 10, bonnes pratiques
- **Usage** : `php CommonVulnerabilitiesTest.php`

### 13. HttpSecurityHeadersTest.php
- **Objectif** : Vérifier les en-têtes HTTP de sécurité
- **Tests** : CORS, cache, HTTPS, en-têtes personnalisés
- **Usage** : `php HttpSecurityHeadersTest.php`

### 14. PermissionsTest.php
- **Objectif** : Vérifier les permissions de fichiers
- **Tests** : Permissions, propriété, fichiers sensibles
- **Usage** : `php PermissionsTest.php`

### 15. SecurityVulnerabilitiesTest.php
- **Objectif** : Tester les vulnérabilités de sécurité
- **Tests** : SQL injection, XSS, CSRF, uploads malveillants
- **Usage** : `php SecurityVulnerabilitiesTest.php`

## Exécution de Tous les Tests

Pour exécuter tous les tests en une seule fois :

```bash
php run-all-security-tests.php
```

## Configuration

### URL de Base
Par défaut, les tests utilisent `http://localhost:8080`. Pour changer l'URL :

```php
$test = new SecurityVulnerabilitiesTest('http://votre-domaine.com');
```

### Timeout
Les tests ont un timeout de 10 secondes par défaut. Pour le modifier, éditez la méthode `makeRequest()` dans chaque script.

## Interprétation des Résultats

### ✅ Succès
- Aucune vulnérabilité détectée
- Protection active et fonctionnelle

### ❌ Échec
- Vulnérabilité détectée
- Action corrective requise

### ⚠️ Avertissement
- Problème potentiel
- Recommandation d'amélioration

## Bonnes Pratiques

1. **Exécutez les tests régulièrement** (idéalement à chaque déploiement)
2. **Corrigez immédiatement** les vulnérabilités critiques
3. **Documentez les corrections** apportées
4. **Mettez à jour les tests** quand de nouvelles fonctionnalités sont ajoutées
5. **Formez l'équipe** aux bonnes pratiques de sécurité

## Dépannage

### Erreur de connexion
- Vérifiez que l'application est démarrée
- Vérifiez l'URL de base dans les tests
- Vérifiez les paramètres de proxy/firewall

### Tests qui échouent
- Consultez les logs de l'application
- Vérifiez la configuration de sécurité
- Testez manuellement les fonctionnalités concernées

### Performance lente
- Réduisez le nombre de tests simultanés
- Augmentez le timeout si nécessaire
- Vérifiez les ressources serveur

## Support

Pour toute question ou problème avec ces tests de sécurité, consultez :
- La documentation Symfony Security
- Les guides OWASP
- Les bonnes pratiques de sécurité PHP
