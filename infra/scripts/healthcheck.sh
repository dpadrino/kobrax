#!/usr/bin/env bash
set -euo pipefail

API_URL="${1:-http://127.0.0.1:8000/api/v1/health}"
OLLAMA_URL="${2:-http://127.0.0.1:11434/api/tags}"

echo "Checking Core API: ${API_URL}"
curl -fsS "${API_URL}" >/dev/null && echo "OK: Core API"

echo "Checking Ollama local: ${OLLAMA_URL}"
curl -fsS "${OLLAMA_URL}" >/dev/null && echo "OK: Ollama"
