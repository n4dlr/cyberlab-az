---
code: M01-L06
slug: m01-l06-ssh-ve-uzaqdan-idare
title: "SSH və uzaqdan idarə"
track_slug: core-foundations
track_title: "Baza Təlim Yolu (Core Foundations)"
track_position: 1
module_code: M01
module_slug: linux-fundamentals
module_title: "Linux"
module_position: 2
phase: 2
difficulty: 2
est_minutes: 55
version: 1
status: published
prerequisites:
  - M01-L05
---

<!-- section:intro -->
## Bu nədir və niyə lazımdır?

**SSH (Secure Shell)** uzaq Linux/Unix serverlərini şifrələnmiş kanal üzərindən idarə etmək üçün əsas protokoldur (default TCP port `22`). Köhnə Telnet-dən fərqli olaraq bütün trafik (parollar, əmrlər, fayl köçürmələri) şifrələnir. Lakin səhv konfiqurasiya edilmiş `sshd_config` (`PermitRootLogin yes`, parol ilə girişin açıq qalması) brute-force və icazəsiz girişin əsas qapısıdır.

### Gündəlik həyatdan bənzətmə (Analogy)

SSH-ı **iki hissəli seyf açarına** bənzədin:
- **Açıq açar (`id_ed25519.pub`):** Seyfin qıfıl mexanizmidir — onu istənilən serverə (`~/.ssh/authorized_keys`) qoymaq təhlükəsizdir.
- **Gizli açar (`id_ed25519`):** Yalnız sizin cibinizdə qalmalıdır (`0600`).
- **`known_hosts`:** Qarşı tərəfin üzünü tanıyan yaddaş dəftəridir — kimsə arada özünü server kimi təqdim etsə (MitM), xəbərdarlıq verir.

### SSH Açar və Tunel Diaqramı

```text
[Klient: id_ed25519 (0600)] ====(Şifrəli SSH, Port 22)====> [Server: sshd + authorized_keys]
         |                                                             |
         +--- Lokal Tunel (-L 8080:127.0.0.1:5432) -------------------+-> [Daxili DB: 5432]
```

<!-- section:subtopic-keys -->
## 1. Açar Cütü (Key Pair — Ed25519)

Müasir tövsiyə edilən alqoritm **Ed25519**-dur (RSA 2048-dən həm sürətli, həm daha təhlükəsiz).

```bash
ssh-keygen -t ed25519 -a 64 -f /tmp/demo_ed25519 -N "" -C "student@cyberlab"
```
- `-t ed25519`: Açar alqoritmi.
- `-a 64`: Şəxsi açar parolu (passphrase) üçün KDF dövr sayı.
- `-f`: Çıxış faylının yolu (həm `demo_ed25519`, həm `demo_ed25519.pub` yaranır).
- `-N ""`: Passphrase (real mühitdə güclü passphrase verilməlidir).
- `-C`: Şərh (`comment`) sahəsi.

**Praktik yoxlama:** `ls -l /tmp/demo_ed25519*` ilə özəl açarın `0600`, açıq açarın `0644` olduğunu görün.

<!-- section:subtopic-sshd -->
## 2. `sshd_config` (SSH Server Sərtləşdirməsi)

Əsas server konfiqurasiyası `/etc/ssh/sshd_config` faylındadır. Təhlükəsiz baza parametrləri:
- `PermitRootLogin no`
- `PasswordAuthentication no`
- `PubkeyAuthentication yes`
- `MaxAuthTries 3`
- `PermitEmptyPasswords no`

```bash
grep -E '^(PermitRootLogin|PasswordAuthentication|PermitEmptyPasswords)' /lab/fixtures/weak_sshd_config
```
**Praktik yoxlama:** `sshd -t -f /etc/ssh/sshd_config` komandasının konfiqurasiya sintaksisini test etdiyini qeyd edin.

<!-- section:subtopic-scp -->
## 3. `scp` (Təhlükəsiz Fayl Köçürmə)

`scp` SSH üzərindən faylları şifrəli köçürür (müasir OpenSSH-də SFTP protokolu işlədilir).

```text
scp -P 2222 -i ~/.ssh/id_ed25519 -r ./report.pdf student@10.10.1.5:/tmp/
```
- `-P 2222`: Qeyri-standart SSH portu (diqqət: `ssh`-da `-p`, `scp`-də böyük `-P`!).
- `-i`: İstifadə olunacaq özəl açar faylı.
- `-r`: Qovluğu rekursiv köçürür.

<!-- section:subtopic-tunnel -->
## 4. SSH Tunel (Port Forwarding)

- **Local (`-L`):** `ssh -N -L 127.0.0.1:9000:127.0.0.1:5432 user@bastion` — uzaq serverdəki daxili portu yerli kompüterə gətirir.
- **Dynamic SOCKS (`-D`):** `ssh -N -D 127.0.0.1:1080 user@bastion` — bütün trafiki pivot/bastion üzərindən yönləndirən SOCKS5 proxy açır.
- `-N`: Uzaq shell açmadan yalnız tuneli saxlayır.

<!-- section:subtopic-known-hosts -->
## 5. `known_hosts` (Host Kimlik Yoxlaması)

İlk qoşulmada serverin açıq host açarı `~/.ssh/known_hosts` faylına yazılır. Sonrakı qoşulmalarda açar dəyişərsə, SSH **`REMOTE HOST IDENTIFICATION HAS CHANGED!`** xəbərdarlığı verib bağlantını kəsir (MitM qorunması).

```bash
ssh-keygen -l -f /tmp/demo_ed25519.pub
```
- `-l`: Açarın barmaq izini (`SHA256:...` fingerprint) göstərir.

**Nümunə çıxış:**
```text
256 SHA256:... student@cyberlab (ED25519)
```

<!-- section:subtopic-fail2ban -->
## 6. `fail2ban` (Brute-Force Qorunması)

`fail2ban` `/var/log/auth.log` faylını izləyir və qısa müddətdə ardıcıl uğursuz giriş cəhdi (`maxretry`) edən IP-ni müvəqqəti (`bantime`) firewall (`nftables`/`iptables`) ilə bloklayır.

```text
[sshd]
enabled = true
maxretry = 5
findtime = 10m
bantime = 1h
```
**Praktik yoxlama:** `fail2ban-client status sshd` ilə bloklanmış IP siyahısını yoxlayın.

<!-- section:troubleshooting -->
## Tipik Səhvlər və Nasazlıq Axtarışı (Troubleshooting)

1. **`Permission denied (publickey)`:** Serverdə `~/.ssh` (`0700`) və `~/.ssh/authorized_keys` (`0600`) icazələri həddindən artıq açıqdır (`777` və ya `666` olsa `sshd` açarı rədd edir!).
2. **`Host key verification failed`:** Server yenidən qurulubsa, köhnə qeydi `ssh-keygen -R <ip>` ilə təmizləməzdən əvvəl barmaq izini admin kanalından təsdiqləyin.
3. **`sshd` yeni portu dinləmir:** `sshd -t` ilə test edib `systemctl reload ssh` etmək lazımdır.

<!-- section:security -->
## Hücum Baxışı, Aşkarlama və Müdafiə

- **Hücum baxışı (Red Team):** Serverlərdə unudulmuş parolsuz SSH açarları (`~/.ssh/id_rsa`) axtarmaq, `PermitRootLogin yes` və `PasswordAuthentication yes` olan sistemlərə brute-force etmək, və ya `-o StrictHostKeyChecking=no` istifadə edən skriptlərə MitM etmək.
- **Aşkarlama (Blue Team):** `auth.log`-da `Failed password`, `Accepted publickey`, qeyri-standart saatlarda root girişlərini və `authorized_keys` faylındakı dəyişiklikləri izləmək.
- **Müdafiə (Hardening):** Yalnız Ed25519/FIDO2 açarları, `PasswordAuthentication no`, `PermitRootLogin no`, `AllowUsers`, `fail2ban` və ya bastion/VPN arxasında SSH.

<!-- section:lab -->
## Praktiki Lab və CTF Tapşırığı

- **Lab:** `/workspace/student_ed25519` açar cütü yaradın (`0600`), zəif `/lab/fixtures/weak_sshd_config` faylını sərtləşdirib `/workspace/hardened_sshd_config` kimi yazın.
- **CTF:** `/lab/fixtures/weak_sshd_config` faylındakı bütün təhlükəsizlik pozuntularını aşkarlayıb `/workspace/sshd_audit.json` faylına `issues` siyahısı və `flag` dəyərini yazın.

<!-- section:summary -->
## Xülasə və Rəsmi Mənbələr

- Parolsuz açar (`Ed25519`) + `PasswordAuthentication no` + `PermitRootLogin no` + `fail2ban` SSH təhlükəsizliyinin standartıdır.
- **Rəsmi mənbələr:** OpenSSH Manual (`sshd_config(5)`, `ssh(1)`, `ssh-keygen(1)`, `scp(1)`), Fail2ban Documentation.
- **Yoxlanma tarixi:** `2026-12-24`
