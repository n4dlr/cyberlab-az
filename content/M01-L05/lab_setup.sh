#!/bin/bash
set -eu
mkdir -p /lab/fixtures /tmp/build_chain
echo "CYBERLAB-TAR-CHAIN-XZ-BZ2-GZ-2026" > /tmp/build_chain/flag.txt
tar -czf /tmp/build_chain/step3.tar.gz -C /tmp/build_chain flag.txt
tar -cjf /tmp/build_chain/step2.tar.bz2 -C /tmp/build_chain step3.tar.gz
tar -cJf /lab/fixtures/chain_step1.tar.xz -C /tmp/build_chain step2.tar.bz2
rm -rf /tmp/build_chain
