#!/bin/bash
set -eu
mkdir -p /lab/fixtures
cat <<'JSON' > /lab/fixtures/ntfs_meta.json
{
  "accounts": {
    "SYSTEM": "S-1-5-18",
    "Administrators": "S-1-5-32-544",
    "Analyst": "S-1-5-21-1000-2000-1001"
  },
  "acl_rule": "Deny overrides Allow"
}
JSON

cat <<'JSON' > /lab/fixtures/ads_volume.json
{
  "files": [
    {
      "name": "C:\\Users\\Analyst\\notes.txt",
      "streams": {
        "$DATA": "Normal gundelik qeydler.",
        "Zone.Identifier": "[ZoneTransfer]\nZoneId=3",
        "secret_ads": "CYBERLAB-NTFS-ADS-STREAM-2026"
      }
    }
  ]
}
JSON

cat <<'PY' > /lab/fixtures/ntfs_sim.py
import argparse, json
from pathlib import Path

p = argparse.ArgumentParser()
p.add_argument("--list", action="store_true")
p.add_argument("--stream", default=None)
args = p.parse_args()

vol = json.loads(Path("/lab/fixtures/ads_volume.json").read_text())
if args.list:
    for f in vol["files"]:
        print(f["name"], "-> streams:", list(f["streams"].keys()))
if args.stream:
    for f in vol["files"]:
        if args.stream in f["streams"]:
            print(f["streams"][args.stream])
PY
