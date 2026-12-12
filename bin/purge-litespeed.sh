#!/usr/bin/env bash
# Runs LiteSpeed Cache's "Purge All" on the live site, the same as Toolbar > LiteSpeed Cache > Purge All.
#
# It connects to the Spaceship hosting account over SSH, the same way the deploy job in
# .github/workflows/main.yml does, and uses the same settings, as environment variables:
#
#   SPACESHIP_HOST         e.g. server12.shared.spaceship.host
#   SPACESHIP_USER         the cPanel username
#   SPACESHIP_PORT         the SSH port (22 if empty)
#   SPACESHIP_THEMES_PATH  e.g. public_html/wp-content/themes (the WordPress root is two levels up)
#   WP_PATH                optional: the WordPress root (relative to home, or absolute), instead of
#                          working it out from SPACESHIP_THEMES_PATH
#   SSH_KEY                optional: path to the private key to log in with
#
#   SPACESHIP_HOST=… SPACESHIP_USER=… SPACESHIP_PORT=… SPACESHIP_THEMES_PATH=… bin/purge-litespeed.sh
#
# Run on the server itself (in an SSH or cPanel Terminal session), pass --local to skip SSH:
#
#   WP_PATH=public_html bin/purge-litespeed.sh --local
#
# Each deploy installs a copy at ~/.nexs-deploy/bin/purge-litespeed.sh, beside a purge-litespeed.conf
# that holds the WordPress root, so on the server this is enough:
#
#   ~/.nexs-deploy/bin/purge-litespeed.sh --local
#
# On the server it uses WP-CLI's "wp litespeed-purge all" when WP-CLI is installed, and otherwise
# loads WordPress with PHP and fires the plugin's own "litespeed_purge_all" action.
set -euo pipefail

# The part that runs on the server. Argument: the WordPress root (relative to home, or absolute).
remote_script() {
	cat <<'REMOTE'
set -eu
root=$(printf '%s' "$1" | tr -d '\r\n' | sed -e 's/^[[:space:]]*//' -e 's/[[:space:]]*$//' -e 's#^~/##' -e 's#/*$##')
case "$root" in /*) ;; *) root="$HOME/$root" ;; esac
[ -f "$root/wp-load.php" ] || { echo "No WordPress install at $root (wp-load.php not found). Set WP_PATH." >&2; exit 1; }

if command -v wp > /dev/null 2>&1; then
	wp --path="$root" plugin is-active litespeed-cache \
		|| { echo "The LiteSpeed Cache plugin isn't active on $root." >&2; exit 1; }
	wp --path="$root" litespeed-purge all
else
	echo "WP-CLI not found; purging through PHP instead."
	php -r '
		$_SERVER["SERVER_NAME"] = $_SERVER["SERVER_NAME"] ?? "localhost";
		define( "WP_USE_THEMES", false );
		require $argv[1] . "/wp-load.php";
		if ( ! defined( "LSCWP_V" ) ) { fwrite( STDERR, "The LiteSpeed Cache plugin isn'"'"'t active.\n" ); exit( 1 ); }
		do_action( "litespeed_purge_all", "bin/purge-litespeed.sh" );
		echo "Success: Purged all.\n";
	' "$root"
fi
REMOTE
}

wp_path() {
	if [ -n "${WP_PATH:-}" ]; then
		printf '%s' "$WP_PATH"
	elif [ -n "${SPACESHIP_THEMES_PATH:-}" ]; then
		# public_html/wp-content/themes -> public_html
		printf '%s' "${SPACESHIP_THEMES_PATH%/}" | sed -E 's#/?wp-content/themes$##'
	else
		echo "Set WP_PATH or SPACESHIP_THEMES_PATH so the WordPress install can be found." >&2
		exit 1
	fi
}

if [ "${1:-}" = "--local" ]; then
	conf="$(dirname "$0")/purge-litespeed.conf"
	if [ -z "${WP_PATH:-}${SPACESHIP_THEMES_PATH:-}" ] && [ -f "$conf" ]; then
		WP_PATH="$(sed -n 's/^WP_PATH=//p' "$conf" | head -n 1)"
	fi
	sh -s -- "$(wp_path)" <<<"$(remote_script)"
	exit
fi

missing=""
[ -n "${SPACESHIP_HOST:-}" ] || missing="$missing SPACESHIP_HOST"
[ -n "${SPACESHIP_USER:-}" ] || missing="$missing SPACESHIP_USER"
[ -z "$missing" ] || { echo "Missing:$missing (see the notes at the top of $0)." >&2; exit 1; }

root="$(wp_path)"
ssh_args=(-p "${SPACESHIP_PORT:-22}" -o ConnectTimeout=20 -o BatchMode=yes)
[ -z "${SSH_KEY:-}" ] || ssh_args+=(-i "$SSH_KEY" -o IdentitiesOnly=yes)

echo "Purging LiteSpeed Cache on $SPACESHIP_USER@$SPACESHIP_HOST (WordPress at ${root:-~})…"
ssh "${ssh_args[@]}" "$SPACESHIP_USER@$SPACESHIP_HOST" "sh -s -- $(printf '%q' "$root")" <<<"$(remote_script)"
