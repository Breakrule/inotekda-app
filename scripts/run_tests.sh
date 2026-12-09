#!/usr/bin/env bash
# Temporary diagnostic runner: full Pest/PHPUnit suite inside the Sail container.
DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
cd "$DIR" || exit 1
docker compose exec -T inotekda php artisan test 2>&1 | tail -160
