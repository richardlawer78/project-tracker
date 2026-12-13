#!/bin/sh
set -eu

case "${PORT:-}" in
    ''|*[!0-9]*)
        echo "PORT must be a non-empty numeric value" >&2
        exit 1
        ;;
esac

sed -i "s/__PORT__/${PORT}/g" \
    /etc/apache2/ports.conf \
    /etc/apache2/sites-available/000-default.conf

exec "$@"
