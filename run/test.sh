#!/usr/bin/env bash
# Run Composer install and execute Pest tests inside Docker containers.

set -euo pipefail

# 1) Install dependencies using the Composer container.
docker compose run --rm composer install --no-interaction --prefer-dist

# 2) Run the Pest test suite using the PHP container.
docker compose run --rm php php -d display_errors=1 -d error_reporting=32767 ./vendor/bin/pest -vv --colors=always
