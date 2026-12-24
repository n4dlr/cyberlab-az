#!/bin/bash
set -eu
mkdir -p /lab/fixtures
cat <<'LDIF' > /lab/fixtures/ad_directory.ldif
dn: DC=cyberlab,DC=local
objectClass: domain
dc: cyberlab

dn: OU=Services,DC=cyberlab,DC=local
objectClass: organizationalUnit
ou: Services

dn: CN=alice,OU=Services,DC=cyberlab,DC=local
objectClass: user
sAMAccountName: alice
description: Helpdesk analyst

dn: CN=svc_vault,OU=Services,DC=cyberlab,DC=local
objectClass: user
sAMAccountName: svc_vault
servicePrincipalName: HTTP/vault.cyberlab.local
description: Flag=CYBERLAB-AD-LDAP-SAMBA-2026
LDIF

cat <<'PY' > /lab/fixtures/ldap_sim.py
import argparse
from pathlib import Path

p = argparse.ArgumentParser()
p.add_argument("--filter", default="")
p.add_argument("--all", action="store_true")
args = p.parse_args()

blocks = Path("/lab/fixtures/ad_directory.ldif").read_text().strip().split("\n\n")
for b in blocks:
    if args.all or not args.filter or args.filter.strip("()") in b:
        print(b)
        print("---")
PY
