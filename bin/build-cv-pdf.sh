#!/usr/bin/env bash
# Builds the downloadable CV PDF (the "pdf" path in inc/content.php, e.g. assets/cv/…-CV.pdf) from the CV page,
# using headless Chrome, so it matches the page exactly: real, selectable text and three 8.5 × 13 in pages.
#
# Run it after changing the CV, then commit the PDF. Needs a local WordPress install with this theme and a
# published page using the "CV" template, WP-CLI, and Google Chrome (or CHROME=/path/to/chrome).
#
#   bin/build-cv-pdf.sh                 # theme inside wp-content/themes of the install
#   WP_ROOT=/path/to/wordpress bin/build-cv-pdf.sh
set -euo pipefail

THEME="$(cd "$(dirname "$0")/.." && pwd)"
WP_ROOT="${WP_ROOT:-$(cd "$THEME/../../.." && pwd)}"
CHROME="${CHROME:-/Applications/Google Chrome.app/Contents/MacOS/Google Chrome}"
[ -x "$CHROME" ] || CHROME="$(command -v google-chrome || command -v chromium || true)"
[ -n "$CHROME" ] || { echo "Google Chrome not found; set CHROME=/path/to/chrome" >&2; exit 1; }

TMP="$(mktemp -d)"
trap 'rm -rf "$TMP"' EXIT

REL="$(wp --path="$WP_ROOT" --require="$THEME/bin/cli-theme.php" eval-file "$THEME/bin/render-cv.php" "$TMP/cv.html" | tail -n 1)"
[ -n "$REL" ] || { echo "Could not render the CV page (no PDF path returned)" >&2; exit 1; }
mkdir -p "$(dirname "$THEME/$REL")"

"$CHROME" --headless=new --disable-gpu --allow-file-access-from-files --no-pdf-header-footer \
	--virtual-time-budget=10000 --print-to-pdf="$THEME/$REL" "file://$TMP/cv.html" 2>/dev/null

echo "Built $REL ($(du -h "$THEME/$REL" | cut -f1))"
