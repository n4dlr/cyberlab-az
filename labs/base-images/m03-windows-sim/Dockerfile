FROM debian:bookworm-slim

ENV DEBIAN_FRONTEND=noninteractive

RUN apt-get update && apt-get install -y --no-install-recommends \
    python3 \
    bash \
    sqlite3 \
    ldap-utils \
    && rm -rf /var/lib/apt/lists/*

RUN useradd -m -s /bin/bash student \
    && mkdir -p /lab/workspace /lab/fixtures /workspace \
    && chown -R student:student /lab /workspace

WORKDIR /workspace
USER student

CMD ["sleep", "infinity"]
