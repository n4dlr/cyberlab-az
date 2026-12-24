# M01-L04 Cheat Sheet — Proseslər və servislər

| Əmr | Parametrlər | Məqsəd |
|---|---|---|
| `ps aux --sort=-%cpu` | `-a,-u,-x`, `--sort` | Proses və CPU/RAM siyahısı |
| `ps -ef --forest` | `--forest` | Valideyn-övlad ağacı |
| `top -b -n 1` | `-b` batch, `-n 1` bir dövr | Anlıq resurs görüntüsü |
| `kill -15 <PID>` / `kill -9 <PID>` | `SIGTERM` / `SIGKILL` | Prosesi dayandırmaq |
| `systemctl status\|restart <unit>` | `enable --now` | Systemd servis idarəsi |
| `journalctl -u <unit> -p err -n 50` | `-u` unit, `-p` səviyyə | Servis xəta logları |
| `crontab -l` / `ls /etc/cron.d` | `-l` siyahı | Cron persistence yoxlaması |
