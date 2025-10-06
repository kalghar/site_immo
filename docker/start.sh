#!/bin/bash

echo "🚀 Démarrage de l'environnement Symfony Docker..."

# Vérifier si Docker est en cours d'exécution
if ! docker info > /dev/null 2>&1; then
    echo "❌ Docker n'est pas en cours d'exécution. Veuillez démarrer Docker Desktop."
    exit 1
fi

# Arrêter et supprimer les conteneurs existants
echo "🔄 Arrêt des conteneurs existants..."
docker-compose down

# Construire les images
echo "🔨 Construction des images Docker..."
docker-compose build --no-cache

# Démarrer les services
echo "▶️  Démarrage des services..."
docker-compose up -d

# Attendre que la base de données soit prête
echo "⏳ Attente de la base de données..."
until docker-compose exec -T database pg_isready -U symfony_user -d symfony_app; do
    echo "⏳ Base de données en cours de démarrage..."
    sleep 2
done

echo "✅ Base de données prête !"

# Installer les dépendances Composer
echo "📦 Installation des dépendances Composer..."
docker-compose exec php composer install

# Vérifier les services
echo "🔍 Vérification des services..."
docker-compose ps

echo ""
echo "🎉 Environnement Symfony prêt !"
echo ""
echo "📍 URL d'accès :"
echo "   🌐 Application Symfony : http://localhost:8080"
echo ""
echo "🔧 Commandes utiles :"
echo "   docker-compose logs -f [service]  # Voir les logs"
echo "   docker-compose exec php composer [commande]  # Exécuter Composer"
echo "   docker-compose exec php bin/console [commande]  # Exécuter Symfony Console"
echo "   docker-compose down  # Arrêter l'environnement"
