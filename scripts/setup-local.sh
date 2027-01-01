#!/usr/bin/env bash
set -euo pipefail

ROOT="$(cd "$(dirname "$0")/.." && pwd)"
cd "$ROOT"

docker compose up -d db wordpress

echo "Waiting for WordPress..."
for i in $(seq 1 40); do
  if docker compose run --rm wpcli core version >/dev/null 2>&1; then
    break
  fi
  sleep 3
done

if ! docker compose run --rm wpcli core is-installed >/dev/null 2>&1; then
  docker compose run --rm wpcli core install \
    --url="http://localhost:8080" \
    --title="Palmers Lodge Swiss Cottage" \
    --admin_user="admin" \
    --admin_password="admin" \
    --admin_email="hello@example.com" \
    --skip-email
fi

docker compose run --rm wpcli theme activate palmers-lodge
docker compose run --rm wpcli plugin activate mews-connector
docker compose run --rm wpcli plugin install elementor --activate || true
docker compose run --rm wpcli rewrite structure '/%postname%/' --hard
docker compose run --rm wpcli rewrite flush --hard

# Public Mews demo Gross Pricing tokens, documented at:
# https://docs.mews.com/connector-api/guidelines/environments
docker compose run --rm wpcli option update mews_connector_bootstrap 1
docker compose run --rm wpcli eval '
$settings = get_option("mews_connector_settings", []);
if (empty($settings["client_token"])) {
  $settings["environment"] = "demo";
  $settings["client_name"] = "Palmers Lodge Connector 1.0.0";
  $settings["language_code"] = "en-GB";
  $settings["culture_code"] = "en-GB";
  $settings["sync_interval"] = "hourly";
  $settings["client_token"] = mews_connector_encrypt("E0D439EE522F44368DC78E1BFB03710C-D24FB11DBE31D4621C4817E028D9E1D");
  $settings["access_token"] = mews_connector_encrypt("C66EF7B239D24632943D115EDE9CB810-EA00F8FD8294692C940F6B5A8F9453D");
  update_option("mews_connector_settings", $settings, false);
}
'

docker compose run --rm wpcli mews sync || true
docker compose run --rm wpcli eval 'if (function_exists("pl_seed_demo_events")) { pl_seed_demo_events(); }'

echo "Ready at http://localhost:8080"
echo "Admin: http://localhost:8080/wp-admin  (admin / admin)"
echo "Events: http://localhost:8080/events/"
