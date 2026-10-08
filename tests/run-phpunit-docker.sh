#!/bin/bash
set -euo pipefail

PHP_IMAGE='php@sha256:6ce95208609dc66df163ab936c970b3b34cd901b85c747102c5999f08ade9143'
PHAR_NAME='phpunit-4.8.36.phar'
PHAR_SHA256='ab8bc3017a64cf75a2112f5e089a1d5b0c4cc2116556d60c1af5e3f584e85c5e'
REPO_ROOT="$(cd "$(dirname "$0")/.." && pwd)"

if ! command -v docker >/dev/null 2>&1; then
    echo "Docker is required to run PHPUnit on PHP 5.6." >&2
    exit 1
fi

if [ ! -f "$REPO_ROOT/tests/$PHAR_NAME" ]; then
    wget -q -O "$REPO_ROOT/tests/$PHAR_NAME" "https://phar.phpunit.de/$PHAR_NAME"
fi

ACTUAL_SHA256="$(sha256sum "$REPO_ROOT/tests/$PHAR_NAME" | awk '{print $1}')"
if [ "$ACTUAL_SHA256" != "$PHAR_SHA256" ]; then
    echo "PHPUnit PHAR checksum mismatch (expected $PHAR_SHA256, got $ACTUAL_SHA256)" >&2
    exit 1
fi

run_in_container() {
    sudo docker run --rm \
        -v "$REPO_ROOT:/workspace" \
        -w /workspace \
        "$PHP_IMAGE" \
        php -d error_reporting=-1 -d display_errors=1 "$@"
}

if [ "$#" -eq 0 ]; then
    run_in_container "tests/$PHAR_NAME" -c phpunit.xml.dist
    exit 0
fi

if [ "$1" = "shuffle" ]; then
    if [ "${2:-}" = "" ]; then
        echo "Usage: $0 shuffle <seed>" >&2
        exit 1
    fi
    run_in_container tests/run-shuffled.php "$2"
    exit 0
fi

run_in_container "$@"