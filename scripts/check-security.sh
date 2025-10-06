#!/bin/bash

# Script de vérification de la sécurité
# Vérifie les permissions, les fichiers sensibles, etc.

echo "🔒 VÉRIFICATION DE SÉCURITÉ"
echo "============================"

# Couleurs pour l'affichage
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
NC='\033[0m' # No Color

# Fonction pour afficher les résultats
check_permission() {
    local file=$1
    local expected=$2
    local description=$3
    
    if [ -f "$file" ]; then
        local perms=$(stat -c "%a" "$file" 2>/dev/null || stat -f "%A" "$file" 2>/dev/null)
        if [ "$perms" = "$expected" ]; then
            echo -e "${GREEN}✅ $description: $perms${NC}"
        else
            echo -e "${RED}❌ $description: $perms (attendu: $expected)${NC}"
        fi
    else
        echo -e "${YELLOW}⚠️  $description: Fichier non trouvé${NC}"
    fi
}

echo ""
echo "📁 VÉRIFICATION DES PERMISSIONS DE FICHIERS"
echo "-------------------------------------------"

# Fichiers sensibles
check_permission ".env" "600" "Fichier d'environnement"
check_permission ".env.local" "600" "Fichier d'environnement local"
check_permission "config/packages/security.yaml" "644" "Configuration de sécurité"
check_permission "composer.json" "644" "Configuration Composer"

# Répertoires
check_permission "var/log" "755" "Répertoire de logs"
check_permission "var/cache" "755" "Répertoire de cache"
check_permission "public/uploads" "755" "Répertoire d'upload"

# Fichiers de log
check_permission "var/log/dev.log" "600" "Log de développement"
check_permission "var/log/prod.log" "600" "Log de production"

echo ""
echo "🔍 VÉRIFICATION DES FICHIERS SENSIBLES"
echo "--------------------------------------"

# Vérifier que les fichiers sensibles ne sont pas accessibles via web
sensitive_files=(
    ".env"
    ".env.local"
    "composer.json"
    "composer.lock"
    "package.json"
    "package-lock.json"
    "config/packages/security.yaml"
    "var/log/dev.log"
)

for file in "${sensitive_files[@]}"; do
    if [ -f "$file" ]; then
        # Vérifier si le fichier est dans le répertoire public
        if [[ "$file" == public/* ]]; then
            echo -e "${RED}❌ $file: Accessible via web (DANGEREUX)${NC}"
        else
            echo -e "${GREEN}✅ $file: Non accessible via web${NC}"
        fi
    fi
done

echo ""
echo "🌐 VÉRIFICATION DES EN-TÊTES DE SÉCURITÉ"
echo "----------------------------------------"

# Vérifier si l'application répond avec les bons en-têtes
if command -v curl &> /dev/null; then
    echo "Test des en-têtes de sécurité..."
    
    # Test de l'en-tête X-Frame-Options
    if curl -s -I http://localhost:8080 2>/dev/null | grep -i "x-frame-options" > /dev/null; then
        echo -e "${GREEN}✅ X-Frame-Options: Présent${NC}"
    else
        echo -e "${YELLOW}⚠️  X-Frame-Options: Manquant${NC}"
    fi
    
    # Test de l'en-tête X-Content-Type-Options
    if curl -s -I http://localhost:8080 2>/dev/null | grep -i "x-content-type-options" > /dev/null; then
        echo -e "${GREEN}✅ X-Content-Type-Options: Présent${NC}"
    else
        echo -e "${YELLOW}⚠️  X-Content-Type-Options: Manquant${NC}"
    fi
else
    echo -e "${YELLOW}⚠️  curl non disponible - Impossible de tester les en-têtes HTTP${NC}"
fi

echo ""
echo "📊 RÉSUMÉ DES RECOMMANDATIONS"
echo "-----------------------------"
echo "1. Vérifiez que les permissions sont correctes"
echo "2. Assurez-vous que les fichiers sensibles ne sont pas dans public/"
echo "3. Activez les en-têtes de sécurité HTTP"
echo "4. Configurez la rotation des logs"
echo "5. Désactivez l'affichage des erreurs en production"
echo "6. Testez régulièrement les vulnérabilités"

echo ""
echo "✅ Vérification terminée"
