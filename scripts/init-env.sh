#!/usr/bin/env bash
set -euo pipefail

ENV_FILE="${1:-.env}"
EXAMPLE_FILE="${2:-.env.example}"

if [[ ! -f "$ENV_FILE" ]]; then
  cp "$EXAMPLE_FILE" "$ENV_FILE"
  echo "Created $ENV_FILE from $EXAMPLE_FILE"
fi

rand_hex() {
  openssl rand -hex "$1"
}

rand_app_key() {
  printf 'base64:%s' "$(openssl rand -base64 32)"
}

ensure_secret() {
  local key="$1"
  local val="$2"
  local current=""
  if grep -qE "^${key}=" "$ENV_FILE"; then
    current="$(grep -E "^${key}=" "$ENV_FILE" | head -n1 | cut -d'=' -f2-)"
  fi
  if [[ -z "$current" || "$current" == *"change-me"* || "$current" == "CHANGE_ME" ]]; then
    local escaped
    escaped="$(printf '%s' "$val" | sed 's/[&/\]/\\&/g')"
    if grep -qE "^${key}=" "$ENV_FILE"; then
      sed -i "s|^${key}=.*|${key}=${escaped}|" "$ENV_FILE"
    else
      printf '\n%s=%s\n' "$key" "$val" >> "$ENV_FILE"
    fi
    echo "Generated strong random value for $key"
  fi
}

ensure_secret "APP_KEY" "$(rand_app_key)"
ensure_secret "DB_PASSWORD" "$(rand_hex 24)"
ensure_secret "ORCH_SERVICE_TOKEN" "$(rand_hex 32)"
ensure_secret "ORCH_TERMINAL_SECRET" "$(rand_hex 32)"
ensure_secret "FLAG_HMAC_SECRET" "$(rand_hex 32)"

chmod 600 "$ENV_FILE"
echo "Environment secrets verified in $ENV_FILE (permissions set to 600)."
