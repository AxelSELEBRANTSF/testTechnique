#!/bin/bash
# Script pour démarrer l'application complète avec Docker Compose

set -e  # Arrête le script si une commande échoue

echo "🔄 Démarrage des conteneurs..."
docker compose up --build -d

echo "⏳ Attente que MySQL soit prêt..."
# Attente active pour MySQL
until docker exec mysql-db mysqladmin ping -h "localhost" --silent; do
  echo "   ➡️  MySQL n'est pas encore prêt, on attend..."
  sleep 2
done

echo "✅ Base de données prête !"

echo "📦 Installation des dépendances backend..."
docker exec movieapp-backend composer install --no-interaction --prefer-dist --optimize-autoloader

echo "📦 Installation des dépendances frontend..."
docker exec movieapp-frontend npm install

echo "🚀 Application lancée !"
echo "   ➡️ Backend : http://localhost:8000"
echo "   ➡️ Frontend : http://localhost:5173"
