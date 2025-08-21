# Étape 1 : build
FROM mcr.microsoft.com/dotnet/sdk:8.0 AS build
WORKDIR /src

# Copier le fichier projet et restaurer les dépendances
COPY CrudApp.csproj ./
RUN dotnet restore "CrudApp.csproj"

# Copier tout le code
COPY . ./

# Compiler et publier
RUN dotnet publish "CrudApp.csproj" -c Release -o /app/publish /p:UseAppHost=false

# Étape 2 : runtime
FROM mcr.microsoft.com/dotnet/aspnet:8.0 AS final
WORKDIR /app
COPY --from=build /app/publish ./

# Exposer les ports
EXPOSE 5000
EXPOSE 5001

ENTRYPOINT ["dotnet", "CrudApp.dll"]
