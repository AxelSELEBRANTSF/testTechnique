#!/bin/sh
echo "Waiting for database..."
until pg_isready -h db -p 5432 -U user; do
  sleep 2
done

echo "Database ready, applying migrations..."
dotnet ef database update

echo "Starting application..."
dotnet CrudApp.dll
