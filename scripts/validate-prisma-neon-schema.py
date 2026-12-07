#!/usr/bin/env python3
"""Validate that the target database can receive every column exported from the source.

Uso:
    validate-prisma-neon-schema.py
        Prisma -> Neon (padrão, usado por copy-prisma-to-neon.yml).
    validate-prisma-neon-schema.py <arquivo_origem> <arquivo_destino> <rotulo_origem> <rotulo_destino>
        Qualquer sentido, ex.: Neon -> Prisma (copy-neon-to-prisma.yml).
"""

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


if len(sys.argv) == 1:
    source_path = "database-backups/prisma-schema.txt"
    target_path = "database-backups/neon-schema.txt"
    source_label = "Prisma"
    target_label = "Neon"
elif len(sys.argv) == 5:
    source_path, target_path, source_label, target_label = sys.argv[1:5]
else:
    raise SystemExit(
        "Uso: validate-prisma-neon-schema.py [origem.txt destino.txt rotulo_origem rotulo_destino]"
    )

source = load(source_path)
target = load(target_path)
errors = []
tolerated = []

for key, src in source.items():
    dst = target.get(key)
    if dst is None:
        errors.append(f"Coluna ausente no {target_label}: {key[0]}.{key[1]}")
        continue
    if src["type"] != dst["type"]:
        errors.append(
            f"Tipo incompatível em {key[0]}.{key[1]}: "
            f"{source_label}={src['type']} / {target_label}={dst['type']}"
        )
    if src["nullable"] == "YES" and dst["nullable"] == "NO":
        errors.append(
            f"{target_label} exige valor em {key[0]}.{key[1]}, mas {source_label} permite NULL."
        )
    if src["default"] != dst["default"]:
        tolerated.append(
            f"default diferente em {key[0]}.{key[1]} "
            f"({source_label}={src['default'] or 'nenhum'}; {target_label}={dst['default'] or 'nenhum'})"
        )

for key, dst in target.items():
    if key not in source and dst["nullable"] == "NO" and not dst["default"]:
        errors.append(
            f"Coluna adicional obrigatória no {target_label} sem default: {key[0]}.{key[1]}"
        )

if errors:
    for error in errors:
        print(f"ERRO: {error}")
    print(f"::error::Schemas incompatíveis para importar os dados. {target_label} não foi alterado.")
    sys.exit(1)

print(f"Compatibilidade confirmada: todas as colunas de origem existem no {target_label} e aceitam os dados.")
print(f"Colunas extras no {target_label} são permitidas quando aceitam NULL ou possuem default.")
for item in tolerated:
    print(f"AVISO: {item}")
