#!/usr/bin/env bash
# Temporary diagnostic runner: full Pest/PHPUnit suite inside the Sail container.
cd /home/user/projects/kotabaru-site/inotekda-app-dev || exit 1
docker compose exec -T inotekda php artisan test 2>&1 | tail -160
