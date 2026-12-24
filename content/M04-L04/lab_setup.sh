#!/bin/bash
set -eu
mkdir -p /lab/fixtures
cat <<'JS' > /lab/fixtures/frontend_bundle.js
// İstehsal build-də unudulmuş frontend sirri nümunəsi
const APP_CONFIG = {
  apiEndpoint: "/api/v1/status",
  // Base64 encoded dev key:
  _devSecretB64: "Q1lCRVJMQUItSlMtU09QLUNPUlMtMjAyNg=="
};
module.exports = APP_CONFIG;
JS
