FROM debian:trixie-slim

ENV DEBIAN_FRONTEND=noninteractive

RUN apt-get update && apt-get install -y --no-install-recommends \
    xvfb \
    openbox \
    x11vnc \
    novnc \
    websockify \
    xterm \
    bash \
    coreutils \
    python3 \
    && rm -rf /var/lib/apt/lists/*

RUN groupadd -r student && useradd -r -g student -m -d /home/student -s /bin/bash student \
    && mkdir -p /lab/workspace /lab/fixtures \
    && chown -R student:student /lab /home/student

COPY start-novnc.sh /usr/local/bin/start-novnc.sh
RUN chmod +x /usr/local/bin/start-novnc.sh

USER student
WORKDIR /lab/workspace
EXPOSE 6080
CMD ["/usr/local/bin/start-novnc.sh"]
