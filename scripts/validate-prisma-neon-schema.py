#!/usr/bin/env python3
"""Validate that Neon can receive every column exported from Prisma."""

import sys


def load(path):
    columns = {}
    with open(path, encoding="utf-8") as schema:
        for line in schema:
            table, ordinal, column, data_type, nullable, default = line.rstrip("\n").split("|", 5)
            columns[(table, column)] = {
                "type": data_type,
                "nullable": nullable,
                "default": default,
                "ordinal": ordinal,
            }
    return columns


source = load("database-backups/prisma-schema.txt")
target = load("database-backups/neon-schema.txt")
errors = []
tolerated = []

for key, src in source.items():
    dst = target.get(key)
    if dst is None:
        errors.append(f"Coluna ausente no Neon: {key[0]}.{key[1]}")
        continue
    if src["type"] != dst["type"]:
        errors.append(
            f"Tipo incompatível em {key[0]}.{key[1]}: "
            f"Prisma={src['type']} / Neon={dst['type']}"
        )
    if src["nullable"] == "YES" and dst["nullable"] == "NO":
        errors.append(
            f"Neon exige valor em {key[0]}.{key[1]}, mas Prisma permite NULL."
        )
    if src["default"] != dst["default"]:
        tolerated.append(
            f"default diferente em {key[0]}.{key[1]} "
            f"(Prisma={src['default'] or 'nenhum'}; Neon={dst['default'] or 'nenhum'})"
        )

for key, dst in target.items():
    if key not in source and dst["nullable"] == "NO" and not dst["default"]:
        errors.append(
            f"Coluna adicional obrigatória no Neon sem default: {key[0]}.{key[1]}"
        )

if errors:
    for error in errors:
        print(f"ERRO: {error}")
    print("::error::Schemas incompatíveis para importar os dados. Neon não foi alterado.")
    sys.exit(1)

print("Compatibilidade confirmada: todas as colunas de origem existem no Neon e aceitam os dados.")
print("Colunas extras no Neon são permitidas quando aceitam NULL ou possuem default.")
for item in tolerated:
    print(f"AVISO: {item}")
