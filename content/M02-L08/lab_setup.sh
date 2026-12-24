#!/bin/bash
set -eu
mkdir -p /lab/fixtures
cat <<'NFT' > /lab/fixtures/broken_firewall.nft
table inet filter {
  chain input {
    type filter hook input priority 0; policy accept;
    tcp dport 8443 drop
    tcp dport 8443 accept
    # FLAG: CYBERLAB-NFT-DENY-DEFAULT-2026
  }
}
NFT
