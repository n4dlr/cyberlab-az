# M01-L06 Cheat Sheet — SSH və uzaqdan idarə

| Əmr / Parametr | İzah |
|---|---|
| `ssh-keygen -t ed25519 -a 64` | Güclü Ed25519 açar cütü yaratmaq |
| `ssh-keygen -l -f key.pub` | Host/istifadəçi açar barmaq izi |
| `scp -P 2222 -i ~/.ssh/key fayl u@host:/tmp` | SSH üzərindən fayl köçürmə |
| `ssh -N -L 15432:127.0.0.1:5432 u@host` | Local port forwarding tuneli |
| `ssh -N -D 127.0.0.1:1080 u@host` | Dinamik SOCKS5 proxy tuneli |
| `sshd -t` | `sshd_config` sintaksis yoxlaması |
| `PermitRootLogin no` / `PasswordAuthentication no` | Əsas `sshd_config` sərtləşdirməsi |
