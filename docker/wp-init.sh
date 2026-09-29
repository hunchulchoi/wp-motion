#!/usr/bin/env bash
# Boot wrapper: start Apache via the stock entrypoint, then install WordPress,
# activate the morrow theme, and seed demo content. Idempotent per container.
set -euo pipefail

docker-entrypoint.sh "$@" &
server_pid=$!

wp() { runuser -u www-data -- wp --path=/var/www/html "$@"; }

# The wordpress image declares /var/www/html a VOLUME, so the docroot may be a
# reused anonymous volume holding stale theme code. Force-sync the baked-in theme.
until [ -d /var/www/html/wp-content ]; do sleep 1; done
rm -rf /var/www/html/wp-content/themes/morrow /var/www/html/wp-content/plugins/polylang
cp -a /usr/src/wordpress/wp-content/themes/morrow /var/www/html/wp-content/themes/
cp -a /usr/src/wordpress/wp-content/plugins/polylang /var/www/html/wp-content/plugins/
chown -R www-data:www-data /var/www/html/wp-content/themes/morrow /var/www/html/wp-content/plugins/polylang

# Wait until wp-config.php exists and the DB answers. Pure-PHP probe: the image
# has no mysql client binary (so `wp db *` is out) and `wp eval` cannot load
# WordPress before it is installed.
tries=0
until php -r '
	$h = getenv("WORDPRESS_DB_HOST");
	$p = 3306;
	if (str_contains($h, ":")) { [$h, $p] = explode(":", $h); }
	try { new mysqli($h, getenv("WORDPRESS_DB_USER"), getenv("WORDPRESS_DB_PASSWORD"), getenv("WORDPRESS_DB_NAME"), (int) $p); exit(0); }
	catch (Throwable $e) { exit(1); }
' >/dev/null 2>&1 && [ -f /var/www/html/wp-config.php ]; do
	tries=$(( tries + 1 ))
	if [ "$tries" -gt 100 ]; then
		echo "wp-init: database unreachable, giving up" >&2
		exit 1
	fi
	sleep 3
done

WP_URL="${WP_URL:-http://localhost:8080}"

if ! wp core is-installed >/dev/null 2>&1; then
	if [ -z "${WP_ADMIN_PASSWORD:-}" ]; then
		WP_ADMIN_PASSWORD="$(php -r 'echo bin2hex(random_bytes(12));')"
		printf '%s\n' "$WP_ADMIN_PASSWORD" > /root/wp-admin-pass.txt
		echo "wp-init: WP_ADMIN_PASSWORD not set — generated one, see /root/wp-admin-pass.txt" >&2
	fi
	wp core install \
		--url="$WP_URL" \
		--title="${WP_TITLE:-Morrow Studio}" \
		--admin_user="${WP_ADMIN_USER:-admin}" \
		--admin_password="$WP_ADMIN_PASSWORD" \
		--admin_email="${WP_ADMIN_EMAIL:-demo@example.com}" \
		--skip-email
fi

wp option update home "$WP_URL" >/dev/null
wp option update siteurl "$WP_URL" >/dev/null
wp option update blogdescription "Make tomorrow move" >/dev/null
wp option update permalink_structure "/%postname%/" >/dev/null
wp option update timezone_string "Asia/Seoul" >/dev/null
wp theme activate morrow >/dev/null
wp plugin activate polylang >/dev/null || echo "wp-init: polylang activation failed" >&2
wp eval-file /usr/local/share/morrow-seed.php
wp eval-file /usr/local/share/morrow-languages.php
wp rewrite flush >/dev/null

echo "wp-init: ready at $WP_URL"
wait "$server_pid"
