#!/bin/bash
set -e

# Se argumentos forem fornecidos, execute-os diretamente
if [ $# -gt 0 ]; then
    exec "$@"
fi

# Caso contrário, mantenha o container rodando
exec sleep infinity

