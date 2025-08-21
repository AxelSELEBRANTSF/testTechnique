# Étape 1 : Utiliser Node.js pour builder l'app
FROM node:20 AS build

WORKDIR /app

# Copier les fichiers de dépendances
COPY package*.json ./
COPY tsconfig.json ./
COPY vite.config.ts ./
COPY svelte.config.js ./

# Installer les dépendances
RUN npm install

# Copier le reste du code
COPY . .

# Builder l'application pour la production
RUN npm run build

# Étape 2 : Utiliser Nginx pour servir l'app
FROM nginx:alpine

# Copier le build de Vite vers le dossier par défaut de Nginx
COPY --from=build /app/dist /usr/share/nginx/html

# Exposer le port 5173 (frontend)
EXPOSE 5173

# Lancer Nginx
CMD ["nginx", "-g", "daemon off;"]
