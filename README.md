# Palmers Lodge

WordPress site for Palmers Lodge Swiss Cottage with:

- `wp-content/plugins/mews-connector` — server-side Mews Connector API sync
- `wp-content/themes/palmers-lodge` — Elementor-compatible theme based on the Palmers Lodge Figma design

Public events are WordPress-managed. The Mews Connector API does not provide a public events calendar.

## Local setup

```bash
chmod +x scripts/setup-local.sh
./scripts/setup-local.sh
```

- Site: http://localhost:8080
- Events: http://localhost:8080/events/
- Admin: http://localhost:8080/wp-admin (`admin` / `admin`)
- Mews settings: WP Admin → Mews Connector

Demo credentials are the public Gross Pricing tokens from the [Mews environments documentation](https://docs.mews.com/connector-api/guidelines/environments). Replace them with certified production tokens before go-live.
