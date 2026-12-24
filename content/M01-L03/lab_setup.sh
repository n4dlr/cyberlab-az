#!/bin/bash
set -eu
mkdir -p /lab/fixtures/broken_perms/shared_drop /lab/fixtures/group_vault
echo "DUMMY-KEY-DATA" > /lab/fixtures/broken_perms/private.key
echo "#!/bin/sh" > /lab/fixtures/broken_perms/run_audit.sh
chmod 0777 /lab/fixtures/broken_perms/private.key
chmod 0777 /lab/fixtures/broken_perms/run_audit.sh
chmod 0777 /lab/fixtures/broken_perms/shared_drop

echo "CYBERLAB-ACL-GROUP-PERM-2026" > /lab/fixtures/group_vault/secret.txt
chmod 0640 /lab/fixtures/group_vault/secret.txt
setfacl -m u:student:r /lab/fixtures/group_vault/secret.txt || true
