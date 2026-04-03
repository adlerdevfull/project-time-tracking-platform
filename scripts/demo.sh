#!/bin/bash
# Demo: Plataforma de Gestão de Projetos e Controle de Tempo
# Uso: ./scripts/demo.sh

BASE_URL="http://localhost:8000/api"
echo "=== project-time-tracking-platform ==="
echo ""

echo "1. Health Check"
curl -s $BASE_URL/v1/health | jq .
echo ""

echo "2. Login (manager@platform.test / password)"
TOKEN=$(curl -s -X POST $BASE_URL/v1/auth/login \
  -H "Content-Type: application/json" \
  -d '{"email":"manager@platform.test","password":"password"}' | jq -r '.token // .access_token')
echo "   Token: ${TOKEN:0:30}..."
echo ""

echo "3. Listar Proyectos"
curl -s $BASE_URL/v1/projects \
  -H "Authorization: Bearer $TOKEN" | jq '.data'
echo ""

echo "4. Dashboard del Proyecto 1"
curl -s $BASE_URL/v1/projects/1/dashboard \
  -H "Authorization: Bearer $TOKEN" | jq .
echo ""

echo "5. Listar Tareas"
curl -s $BASE_URL/v1/tasks \
  -H "Authorization: Bearer $TOKEN" | jq '.data[:3]'
echo ""

echo "6. Crear Tarea"
curl -s -X POST $BASE_URL/v1/tasks \
  -H "Authorization: Bearer $TOKEN" \
  -H "Content-Type: application/json" \
  -d '{"project_id":1,"title":"Implementar tests E2E","priority":"medium","estimated_minutes":360}' | jq .
echo ""

echo "7. Registrar Tiempo"
curl -s -X POST $BASE_URL/v1/time-entries \
  -H "Authorization: Bearer $TOKEN" \
  -H "Content-Type: application/json" \
  -d '{"task_id":1,"project_id":1,"minutes":90,"date":"'$(date +%Y-%m-%d)'","description":"Code review y refactoring"}' | jq .
echo ""

echo "8. Listar Time Entries"
curl -s $BASE_URL/v1/time-entries \
  -H "Authorization: Bearer $TOKEN" | jq '.data'
echo ""

echo "9. Aprobar Time Entry (como manager)"
curl -s -X PATCH $BASE_URL/v1/time-entries/2/approve \
  -H "Authorization: Bearer $TOKEN" | jq .
echo ""

echo "=== Demo completada ==="
