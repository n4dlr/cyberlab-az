#!/bin/bash
set -euo pipefail
mkdir -p /lab/fixtures /lab/workspace
cat <<'EOF' > /lab/fixtures/suspicious.eml
From: "CEO Office" <ceo@company.az>
Return-Path: <bounce@evil-lab.invalid>
Authentication-Results: mx.company.az; spf=fail; dkim=fail; dmarc=fail
Subject: Urgent Wire Transfer

Please review invoice.
EOF
chmod -R a+rX /lab/fixtures
