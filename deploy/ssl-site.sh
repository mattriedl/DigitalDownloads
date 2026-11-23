#!/usr/bin/env bash
# Give a site created by new-site.sh its HTTPS certificate and HTTPS vhost.
#
#   sudo dd-ssl-site example.com            # example.com + www.example.com
#   sudo dd-ssl-site downloads.example.com  # a subdomain: no www
#
# Uses certbot's Cloudflare DNS check with the token in /root/.secrets/cloudflare.ini
# (works while the site is proxied by Cloudflare), then serves the site on 443 and sends
# plain HTTP to HTTPS. Renewals are handled by the existing certbot timer.
set -euo pipefail
cd "$(dirname "$0")"
. ./common.sh

DOMAIN="${1:-}"
[ -n "$DOMAIN" ] || die "Usage: sudo dd-ssl-site example.com"
require_root
APP="$WEB_ROOT/$DOMAIN/app"
[ -d "$APP/public" ] || die "$APP doesn't exist. Run dd-new-site $DOMAIN first."

CF_INI="${CF_INI:-/root/.secrets/cloudflare.ini}"
[ -f "$CF_INI" ] || die "$CF_INI is missing (needed for the Cloudflare DNS check)."

# A bare domain also gets www; a subdomain doesn't.
NAMES=(-d "$DOMAIN")
ALIAS=""
if [ "$(echo "$DOMAIN" | tr -cd '.' | wc -c)" -eq 1 ]; then
    NAMES+=(-d "www.$DOMAIN")
    ALIAS="ServerAlias www.$DOMAIN"
fi

log "[$DOMAIN] Requesting certificate for ${NAMES[*]}"
certbot certonly --non-interactive --agree-tos --keep-until-expiring \
    --dns-cloudflare --dns-cloudflare-credentials "$CF_INI" --dns-cloudflare-propagation-seconds 30 \
    --cert-name "$DOMAIN" "${NAMES[@]}"

VHOST="/etc/apache2/sites-available/dd-$DOMAIN.conf"
cp "$VHOST" "$VHOST.bak-$(date +%Y%m%d%H%M%S)"
cat > "$VHOST" <<APACHE
<VirtualHost *:80>
    ServerName $DOMAIN
    $ALIAS
    RewriteEngine On
    RewriteRule ^ https://%{HTTP_HOST}%{REQUEST_URI} [R=301,L]
</VirtualHost>

<VirtualHost *:443>
    ServerName $DOMAIN
    $ALIAS
    DocumentRoot $APP/public

    SSLEngine on
    SSLCertificateFile /etc/letsencrypt/live/$DOMAIN/fullchain.pem
    SSLCertificateKeyFile /etc/letsencrypt/live/$DOMAIN/privkey.pem

    <Directory $APP/public>
        AllowOverride All
        Require all granted
        Options -Indexes +FollowSymLinks
    </Directory>

    ErrorLog \${APACHE_LOG_DIR}/dd-$DOMAIN-error.log
    CustomLog \${APACHE_LOG_DIR}/dd-$DOMAIN-access.log combined
</VirtualHost>
APACHE

a2enmod ssl >/dev/null
if apachectl configtest; then
    systemctl reload apache2
    log "[$DOMAIN] HTTPS is on"
else
    mv "$VHOST" "$VHOST.failed"
    cp "$(ls -t "$VHOST".bak-* | head -1)" "$VHOST"
    die "Apache rejected the HTTPS vhost; the previous one is restored (see $VHOST.failed)."
fi
