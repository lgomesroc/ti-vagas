#!/usr/bin/env bash
set -euo pipefail

PROJECT_DIR="${HOME}/projetos/ti-vagas"
UNIT_DIR="${HOME}/.config/systemd/user"

if [[ ! -f "${PROJECT_DIR}/package.json" ]]; then
  echo "Projeto não encontrado em ${PROJECT_DIR}."
  echo "Ajuste PROJECT_DIR neste instalador para o diretório local do TI Vagas."
  exit 1
fi

mkdir -p "${UNIT_DIR}"
systemctl --user import-environment DISPLAY WAYLAND_DISPLAY XAUTHORITY DBUS_SESSION_BUS_ADDRESS 2>/dev/null || true

cat > "${UNIT_DIR}/ti-vagas-linkedin-secondary.service" <<'SERVICE'
[Unit]
Description=Coleta local de publicações da conta secundária do LinkedIn

[Service]
Type=oneshot
WorkingDirectory=%h/projetos/ti-vagas
ExecStart=/bin/bash -lc 'cd "$HOME/projetos/ti-vagas" && npm run linkedin:secondary:collect'
Environment=LINKEDIN_HEADLESS=false
SERVICE

cat > "${UNIT_DIR}/ti-vagas-linkedin-secondary.timer" <<'TIMER'
[Unit]
Description=Agenda coleta local do LinkedIn aos domingos, segundas e terças às 02h

[Timer]
OnCalendar=Sun,Mon,Tue *-*-* 02:00:00
Persistent=true
Unit=ti-vagas-linkedin-secondary.service

[Install]
WantedBy=timers.target
TIMER

systemctl --user daemon-reload
systemctl --user enable --now ti-vagas-linkedin-secondary.timer

echo "Agendamento instalado: domingo, segunda e terça às 02:00 (fuso local do notebook)."
systemctl --user list-timers ti-vagas-linkedin-secondary.timer
