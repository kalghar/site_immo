#!/bin/bash

echo "🗄️ Configuration de la base de données Symfony..."

# Vérifier que Docker est en cours d'exécution
if ! docker-compose ps | grep -q "Up"; then
    echo "❌ Docker n'est pas démarré. Démarrage..."
    docker-compose up -d
fi

# Attendre que la base de données soit prête
echo "⏳ Attente de la base de données..."
until docker-compose exec -T database pg_isready -U symfony_user -d symfony_app 2>/dev/null; do
    echo "⏳ Base de données en cours de démarrage..."
    sleep 3
done

echo "✅ Base de données prête !"

# Créer le fichier .env.local s'il n'existe pas
if [ ! -f .env.local ]; then
    echo "📝 Création du fichier .env.local..."
    cat > .env.local << 'EOF'
# Symfony
APP_ENV=dev
APP_SECRET=ma_cle_secrete_symfony_2024_changez_la_en_production

# Base de données PostgreSQL
DATABASE_URL="postgresql://symfony_user:symfony_password@127.0.0.1:5432/symfony_app?serverVersion=16&charset=utf8"

# Docker PostgreSQL
POSTGRES_DB=symfony_app
POSTGRES_USER=symfony_user
POSTGRES_PASSWORD=symfony_password
POSTGRES_VERSION=16

# Configuration de développement
SYMFONY_DEPRECATIONS_HELPER=999999
EOF
    echo "✅ Fichier .env.local créé !"
else
    echo "ℹ️  Fichier .env.local existe déjà"
fi

# Installer les dépendances Composer si nécessaire
if [ ! -d "vendor" ]; then
    echo "📦 Installation des dépendances Composer..."
    docker-compose exec php composer install
fi

# Créer la base de données
echo "🗄️ Création de la base de données..."
docker-compose exec php bin/console doctrine:database:create --if-not-exists

# Vérifier la connexion
echo "🔍 Vérification de la connexion..."
docker-compose exec php bin/console doctrine:query:sql "SELECT version()"

# Vider le cache
echo "🧹 Nettoyage du cache..."
docker-compose exec php bin/console cache:clear

echo ""
echo "🎉 Configuration de la base de données terminée !"
echo ""
echo "📍 Informations :"
echo "   🗄️ Base de données : symfony_app"
echo "   👤 Utilisateur : symfony_user"
echo "   🔑 Mot de passe : symfony_password"
echo "   🌐 Port : 5432"
echo ""
echo "🔧 Commandes utiles :"
echo "   docker-compose exec php bin/console doctrine:database:info"
echo "   docker-compose exec php bin/console doctrine:schema:validate"
echo "   docker-compose exec php bin/console make:entity"
