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

COPY vuln_app.py /opt/cyberlab/vuln_app.py
COPY start-lab.sh /usr/local/bin/start-lab.sh
RUN chmod +x /usr/local/bin/start-lab.sh && chmod 644 /opt/cyberlab/vuln_app.py

RUN groupadd -r student && useradd -r -g student -m -d /home/student -s /bin/bash student \
    && mkdir -p /lab/workspace /lab/fixtures \
    && chown -R student:student /lab /home/student

USER student
WORKDIR /lab/workspace
CMD ["/usr/local/bin/start-lab.sh"]
