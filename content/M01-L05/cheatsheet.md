# M01-L05 Cheat Sheet — Paketlər və disklər

| Əmr | Parametrlər | İzah |
|---|---|---|
| `apt-get install -y --no-install-recommends` | minimal quraşdırma | Hücum səthini kiçildir |
| `dpkg -s <paket>` / `dpkg -l` | paket statusu | Quraşdırılmış paketlər |
| `sha256sum fayl` | SHA256 digest | Bütövlük yoxlaması |
| `fdisk -l` / `lsblk -f` | `-f` UUID & FS | Disk və bölmə cədvəli |
| `lvextend -r -L +5G <LV>` | `-r` resizefs | LVM həcm böyütmə |
| `tar -tf arxiv.tar.gz` | `-t` siyahı | Açmazdan əvvəl `../` yoxla |
| `tar -xf arxiv.tar.xz` | `-x` extract, `-f` fayl | Avtomatik format tanıma |
