#!/usr/bin/env bash
#
# Pratinjau tema CMS Sekolahku — satu server PHP per tema, berjalan barengan.
#
#   ./tools/themes/serve.sh start [slug...]   # default: 18 tema Colorlib
#   ./tools/themes/serve.sh stop
#   ./tools/themes/serve.sh status
#
# Tiap tema:http://127.0.0.1:<port>/ — port 8200+ mengikuti urutan daftar di
# bawah (stabil, sebagian tema tetap mendapat port kanoniknya).
# Tema per proses dipilih lewat env CMS_THEME (app/Helpers/theme_helper.php);
# router public/preview.php membuat baseURL mengikuti host:port proses.
# Log per tema: writable/themes/logs/<slug>.log · PID: writable/themes/pids/<slug>.pid
#
# Butuh: MySQL cms-sekolahku-mysql :3311 berjalan (lihat README proyek).

set -u

ROOT="$(cd "$(dirname "$0")/../.." && pwd)"
PORT_BASE=8200

# 18 tema Colorlib "18 Best School Website Templates 2026", urut artikel.
THEMES=(divi jevelin pallikoodam maxcoach ecademy kingster turitor briny
        academix learnhub edulearn shiksha udema kids-pro little-ones
        educan academics smart)

PID_DIR="$ROOT/writable/themes/pids"
LOG_DIR="$ROOT/writable/themes/logs"

alive() { [ -f "$1" ] && kill -0 "$(cat "$1" 2>/dev/null)" 2>/dev/null; }

port_of() {
    local slug="$1" i
    for i in "${!THEMES[@]}"; do
        [ "${THEMES[$i]}" = "$slug" ] && { echo $((PORT_BASE + i)); return 0; }
    done
    return 1
}

title_of() {
    local f="$ROOT/app/Views/themes/$1/theme.json"
    [ -f "$f" ] && sed -n 's/.*"title"[[:space:]]*:[[:space:]]*"\([^"]*\)".*/\1/p' "$f" | head -1
}

cmd_start() {
    local slugs=("$@")
    [ ${#slugs[@]} -eq 0 ] && slugs=("${THEMES[@]}")
    mkdir -p "$PID_DIR" "$LOG_DIR"

    local slug port pid pidfile tries
    for slug in "${slugs[@]}"; do
        if ! port=$(port_of "$slug"); then
            echo "  $slug : slug tidak dikenal (lihat \$THEMES) — dilewati"
            continue
        fi
        pidfile="$PID_DIR/$slug.pid"
        if alive "$pidfile"; then
            echo "  $slug : sudah jalan di :$port (pid $(cat "$pidfile"))"
            continue
        fi
        ( cd "$ROOT" && CMS_THEME="$slug" php -S "127.0.0.1:$port" -t public \
            public/preview.php >>"$LOG_DIR/$slug.log" 2>&1 & )
        # php -S menulis PID-nya sendiri; ambil proses php -S ter-anyar di port.
        pid=""
        for _ in 1 2 3 4 5 6 7 8 9 10; do
            pid=$(lsof -ti tcp:"$port" -s tcp:LISTEN 2>/dev/null | head -1)
            [ -n "$pid" ] && break
            sleep 0.3
        done
        [ -n "$pid" ] && echo "$pid" >"$pidfile"
        tries=0
        while [ $tries -lt 12 ]; do
            [ "$(curl -s -o /dev/null -w '%{http_code}' "http://127.0.0.1:$port/" 2>/dev/null)" = "200" ] && break
            tries=$((tries + 1)); sleep 0.5
        done
        if [ "$tries" -lt 12 ]; then
            echo "  $slug : http://127.0.0.1:$port/  OK"
        else
            echo "  $slug : http://127.0.0.1:$port/  GAGAL (lihat $LOG_DIR/$slug.log)"
        fi
    done
}

cmd_stop() {
    local slugs=("$@")
    [ ${#slugs[@]} -eq 0 ] && slugs=("${THEMES[@]}")
    local slug pidfile port
    for slug in "${slugs[@]}"; do
        pidfile="$PID_DIR/$slug.pid"
        if alive "$pidfile"; then
            kill "$(cat "$pidfile")" 2>/dev/null
            echo "  $slug : dihentikan (port $(port_of "$slug" 2>/dev/null || echo '?'))"
        else
            echo "  $slug : tidak jalan"
        fi
        rm -f "$pidfile"
    done
}

cmd_status() {
    local slug port pid code title
    printf '  %-14s %-7s %-6s %s\n' "SLUG" "PORT" "HTTP" "JUDUL"
    for slug in "${THEMES[@]}"; do
        port=$(port_of "$slug")
        pidfile="$PID_DIR/$slug.pid"
        if alive "$pidfile"; then
            pid=$(cat "$pidfile")
            code=$(curl -s -o /dev/null -w '%{http_code}' "http://127.0.0.1:$port/" 2>/dev/null || echo "-")
        else
            pid="-"; code="-"
        fi
        title=$(title_of "$slug")
        printf '  %-14s :%-6s %-6s %s%s\n' "$slug" "$port" "$code" "$title" \
            "$( [ "$pid" = "-" ] && echo '   (stop)' )"
    done
}

case "${1:-}" in
    start)  shift; cmd_start "$@" ;;
    stop)   shift; cmd_stop  "$@" ;;
    status) cmd_status ;;
    *) sed -n '2,16p' "$0" | sed 's/^# \{0,1\}//' ;;
esac