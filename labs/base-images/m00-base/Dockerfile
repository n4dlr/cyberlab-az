FROM python:3.12-slim

ENV DEBIAN_FRONTEND=noninteractive \
    PATH="/usr/local/sbin:/usr/local/bin:/usr/sbin:/usr/bin:/sbin:/bin"

RUN apt-get update && apt-get install -y --no-install-recommends \
    procps \
    util-linux \
    fdisk \
    file \
    binutils \
    bsdmainutils \
    xxd \
    iproute2 \
    iputils-ping \
    qemu-system-x86 \
    qemu-utils \
    && rm -rf /var/lib/apt/lists/*

RUN useradd -m -s /bin/bash student \
    && mkdir -p /lab/workspace /lab/fixtures /workspace \
    && chown -R student:student /lab /workspace

WORKDIR /workspace
USER student

CMD ["sleep", "infinity"]
