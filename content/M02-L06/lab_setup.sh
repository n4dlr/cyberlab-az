#!/bin/bash
set -eu
mkdir -p /lab/fixtures
cat <<'ZONE' > /lab/fixtures/dns_zone.txt
$ORIGIN cyberlab.local.
$TTL 300
@       IN SOA  ns1.cyberlab.local. admin.cyberlab.local. (2026122401 3600 900 604800 300)
@       IN NS   ns1.cyberlab.local.
ns1     IN A    10.60.0.10
web     IN A    10.60.0.20
internal-db IN A 10.60.0.99
@       IN MX   10 mail.cyberlab.local.
vault-txt IN TXT "flag=CYBERLAB-DNS-AXFR-TXT-2026"
ZONE
