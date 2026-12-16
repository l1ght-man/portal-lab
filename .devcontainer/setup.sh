#!/usr/bin/env bash
# Builds and starts the lab on every codespace start. The portal (web + internal)
# comes up first so students can begin the SSRF/upload chain within a couple of
# minutes; the XSS staff bot (a large image) is then built and started too.
set -u
cd "$(dirname "$0")/.."

echo "[setup] building + starting the portal (web + internal)..."
docker compose up -d --build web internal

echo "[setup] waiting for the portal..."
for i in $(seq 1 90); do
  curl -fsS "http://localhost:8080/login.php" >/dev/null 2>&1 && break
  sleep 2
done
echo "[setup] portal is up on port 8080 — you can start now."

# Build + start the staff bot. Done in the foreground (not backgrounded) so it
# actually runs; it only gates the XSS exercise, and the portal is already live.
echo "[setup] building the staff bot (large image, ~2-4 min)..."
docker compose up -d --build bot

echo "[setup] all services up:"
docker compose ps
