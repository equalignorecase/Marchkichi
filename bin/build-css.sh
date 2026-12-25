#!/bin/sh
# Builds public/assets/css/app.css. Pass --watch to rebuild while editing.
set -e
cd "$(dirname "$0")/.."
if [ ! -x bin/tailwindcss ]; then
  curl -fL -o bin/tailwindcss https://github.com/tailwindlabs/tailwindcss/releases/download/v4.3.5/tailwindcss-macos-arm64
  chmod +x bin/tailwindcss
fi
exec bin/tailwindcss -i resources/css/app.css -o public/assets/css/app.css --minify "$@"
