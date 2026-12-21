# CyberTech URL and hyperlink rules

- Always generate application hyperlinks and form actions with Laravel `route()`, `url()`, or relative URLs. Never hardcode `localhost`, `127.0.0.1`, a Codespaces hostname, or port `8000` in application views/controllers.
- Treat the browser-facing request origin as authoritative in local and Codespaces environments. Keep `ConfigureRequestUrl` middleware enabled for request-aware URL generation.
- Do not generate or preserve redirect locations containing an explicit default HTTPS port (`:443`) or default HTTP port (`:80`).
- Keep forwarded-proxy handling restricted to the application hostname/protocol needs; use trusted proxy headers rather than rewriting application links manually.
- Environment-specific `APP_URL` values are deployment configuration, not source-code hyperlink targets. Update them for the active deployment when needed, and restart/reload Laravel configuration after changes.
- After URL or proxy changes, verify `/`, `/login`, `/register`, representative POST actions/assets, and redirects using both the local and public Codespaces URLs.
- Codespaces port visibility and public/private URL policy must be checked explicitly; do not expose phpMyAdmin publicly unless the user requests it and the change is intentional.
- Keep these rules for all future changes to this repository.
