#!/usr/bin/env bash
# Render every route to static HTML in docs/ for GitHub Pages (free hosting).
# Usage: PAGES_URL=https://user.github.io/repo bash scripts/export-pages.sh
set -euo pipefail
cd "$(dirname "$0")/.."

BASE="${PAGES_URL:?set PAGES_URL, e.g. https://rendiwkus.github.io/website-personal}"
BASE="${BASE%/}"
PORT="${PORT:-8199}"
PHP="${PHP:-php}"
OUT=docs
loc=http://127.0.0.1:$PORT

rm -rf "$OUT"
mkdir -p "$OUT"

APP_URL="$BASE" "$PHP" artisan config:clear >/dev/null
APP_URL="$BASE" "$PHP" artisan serve --host=127.0.0.1 --port="$PORT" >/dev/null 2>&1 &
server=$!
trap 'kill $server 2>/dev/null || true' EXIT

for _ in $(seq 1 40); do curl -fsS "$loc/" >/dev/null 2>&1 && break; sleep 0.25; done

# Pages URLs straight from the server-generated sitemap
curl -fsS "$loc/sitemap.xml" | grep -o '<loc>[^<]*</loc>' | sed 's|</\?loc>||g' | while read -r url; do
    p="${url#$loc}"
    [ -z "$p" ] && p=/
    case "$p" in
        *.xml|*.txt) f="$OUT$p" ;;
        /) f="$OUT/index.html" ;;
        *) f="$OUT$p/index.html" ;;
    esac
    mkdir -p "$(dirname "$f")"
    curl -fsS "$loc$p" -o "$f"
    echo "  $p -> $f"
done

curl -sS "$loc/halaman-tidak-ada" -o "$OUT/404.html"
[ -s "$OUT/404.html" ] || { echo "empty 404 page"; exit 1; }
curl -fsS "$loc/sitemap.xml" -o "$OUT/sitemap.xml"

cp -r public/css public/js public/images "$OUT"/
cp public/favicon.ico public/favicon.svg public/robots.txt "$OUT"/
touch "$OUT/.nojekyll"

# robots.txt ships a root-relative sitemap path; Pages needs it absolute
sed -i "s|^Sitemap: .*|Sitemap: $BASE/sitemap.xml|" "$OUT/robots.txt"

# pages were rendered against the local dev server; repoint absolute URLs at Pages
grep -rl "$loc" "$OUT" | while read -r f; do sed -i "s|$loc|$BASE|g" "$f"; done

grep -q "$BASE/css/site.css" "$OUT/index.html" || { echo "asset URLs not rewritten to $BASE"; exit 1; }
echo "OK: $(find "$OUT" -name index.html | wc -l) pages, $(du -sh "$OUT" | cut -f1) -> $BASE"
