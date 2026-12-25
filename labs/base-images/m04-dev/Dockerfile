FROM debian:bookworm-slim

ENV DEBIAN_FRONTEND=noninteractive

RUN apt-get update && apt-get install -y --no-install-recommends \
    python3 \
    python3-venv \
    python3-requests \
    bash \
    sqlite3 \
    nodejs \
    git \
    gcc \
    libc6-dev \
    gdb \
    binutils \
    file \
    && rm -rf /var/lib/apt/lists/* \
    && git config --system safe.directory '*'

RUN useradd -m -s /bin/bash student \
    && mkdir -p /lab/workspace /lab/fixtures /workspace \
    && chown -R student:student /lab /workspace

WORKDIR /workspace
USER student

CMD ["sleep", "infinity"]
