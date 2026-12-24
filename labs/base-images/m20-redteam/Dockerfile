FROM python:3.12-slim

ENV DEBIAN_FRONTEND=noninteractive

RUN apt-get update && apt-get install -y --no-install-recommends \
    bash \
    coreutils \
    findutils \
    grep \
    gawk \
    sed \
    jq \
    file \
    binutils \
    openssl \
    xxd \
    curl \
    sqlite3 \
    && rm -rf /var/lib/apt/lists/* \
    && pip install --no-cache-dir pyyaml

RUN groupadd -r student && useradd -r -g student -m -d /home/student -s /bin/bash student \
    && mkdir -p /lab/workspace /lab/fixtures \
    && chown -R student:student /lab /home/student

USER student
WORKDIR /lab/workspace
CMD ["sleep", "infinity"]
