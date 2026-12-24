---
code: M05-L02
slug: m05-l02-kriptoqrafiya
title: "Kriptoqrafiya"
track_slug: core-foundations
track_title: "Baza Təlim Yolu (Core Foundations)"
track_position: 1
module_code: M05
module_slug: security-foundations
module_title: "Təhlükəsizlik əsasları"
module_position: 6
phase: 2
difficulty: 2
est_minutes: 60
version: 1
status: published
prerequisites:
  - M05-L01
---

<!-- section:intro -->
## Bu nədir və niyə lazımdır?

**Kriptoqrafiya** məlumatın məxfiliyini, bütövlüyünü və autentifikasiyasını riyazi alqoritmlərlə qoruyur. **AES** (simmetrik), **RSA/ECC** (asimmetrik), **Hash + Salt** (parollar), **HMAC** (bütövlük + açarlı autentifikasiya), **Rəqəmsal İmza** və **PKI** olmadan nə TLS, nə 2FA, nə də dinamik CTF flag sistemi işləyə bilməz.

### Gündəlik həyatdan bənzətmə (Analogy)

- **Simmetrik (AES):** Eyni açarla həm bağlanan, həm açılan seyf qapısı.
- **Asimmetrik (RSA/ECC):** Hamının məktub ata bildiyi **açıq poçt qutusu (Public Key)**, lakin yalnız sizin **özəl açarınızla (Private Key)** açılan qıfıl.
- **Hash:** Mətni ətçəkən maşından keçirməkdir — geri qaytarmaq olmur, amma eyni ət həmişə eyni nəticə verir.

### Kriptoqrafik Alqoritm Xəritəsi Diaqramı

```text
Məxfilik (Confidentiality) ──> Simmetrik: AES-256-GCM (AEAD) | Asimmetrik: RSA / ECC (X25519)
Bütövlük (Integrity)       ──> Hash: SHA-256 | Açarlı: HMAC-SHA256 | Parol: Argon2id + Salt
Kimlik (Authenticity)      ──> İmza: Ed25519 / ECDSA | PKI: Root CA -> Server Cert (X.509)
```

<!-- section:subtopic-aes -->
## 1. AES (Advanced Encryption Standard — Simmetrik)

**AES-128 / AES-256** blok şifrəsidir. **Xəbərdarlıq:** Heç vaxt **AES-ECB** istifadə etməyin (eyni blokları eyni şifrələyir — şəkil naxışı görünür!). Həmişə **AES-GCM** (həm şifrələyən, həm bütövlüyü yoxlayan AEAD rejimi) və unikal IV/Nonce işlədin.

<!-- section:subtopic-rsa-ecc -->
## 2. RSA və ECC (Asimmetrik)

- **RSA (2048/3072-bit):** Böyük ədədlərin faktorizasiyasına əsaslanır.
- **ECC (Elliptic Curve — P-256, Curve25519):** Eyni təhlükəsizliyi çox kiçik açarla verir (256-bit ECC ≈ 3072-bit RSA) və sürətlidir.

<!-- section:subtopic-hash-salt -->
## 3. Hash və Salt (Parollar)

**SHA-256** sürətli hash-dir (fayl bütövlüyü üçün əladır, **parollar üçün YOX**!). Parollar üçün təsadüfi **Salt** (Rainbow Table əleyhinə) + yaddaş-çətin **Argon2id** (və ya `bcrypt`) istifadə olunur.

<!-- section:subtopic-hmac -->
## 4. HMAC (Hash-based Message Authentication Code)

`HMAC-SHA256(key, message)` gizli açar olmadan saxtalaşdırıla bilməyən bütövlük möhürüdür (məs. CyberLab AZ-də per-user dinamik CTF flagları və Terminal WebSocket biletləri). **Length Extension Attack**-a davamlıdır.

<!-- section:subtopic-signature -->
## 5. Rəqəmsal İmza (Digital Signature)

Göndərici mesajın hash-ini öz **Private Key**-i ilə imzalayır; hamı **Public Key** ilə yoxlaya bilir (**Non-repudiation**).

<!-- section:subtopic-pki -->
## 6. PKI (Public Key Infrastructure & OpenSSL)

**CA (Certificate Authority)** öz kök sertifikatı ilə server sertifikatlarını imzalayır.

```bash
openssl req -x509 -newkey rsa:2048 -nodes -keyout /tmp/ca.key -out /tmp/ca.crt -days 30 -subj "/CN=CyberLab Demo CA"
```
- `-x509`: Öz-özünə imzalanmış kök CA sertifikatı yaradır.
- `-newkey rsa:2048`: Yeni 2048-bit RSA açarı yaradır.
- `-nodes`: Özəl açarı şifrəsiz saxlayır (avtomatik test üçün; prod-da parollu olmalıdır).
- `-subj`: Sertifikatın subyekt adını (`CN`) verir.

<!-- section:troubleshooting -->
## Tipik Səhvlər və Nasazlıq Axtarışı (Troubleshooting)

1. **`bad decrypt` OpenSSL xətası:** Səhv şifrə/rejim və ya `pbkdf2` əvəzinə köhnə MD5 açar törəməsi işlənib (`openssl enc -aes-256-cbc -pbkdf2` işlədin).
2. **AES-GCM-də eyni Nonce təkrarlanır:** Fəlakətli zəiflikdir (açar axını sızır) — hər şifrələmədə unikal CSPRNG nonce yaradın.

<!-- section:security -->
## Hücum Baxışı, Aşkarlama və Müdafiə

- **Hücum baxışı (Red Team):** **AES-ECB** naxış sızması, **Padding Oracle** (AES-CBC + MAC yoxdursa), **MD5/SHA1** toqquşması, salting olmadan saxlanmış parolların Rainbow Table/Hashcat ilə qırılması, **XOR açar təkrarı**.
- **Aşkarlama (Blue Team):** Kod auditində `MD5`, `SHA1`, `DES`, `RC4`, `AES/ECB`, `random.randint` (CSPRNG yerinə) axtarışı.
- **Müdafiə (Hardening):** Simmetrik üçün **AES-256-GCM / ChaCha20-Poly1305**, parol üçün **Argon2id**, imza/açar üçün **Ed25519 / X25519**, təsadüfilik üçün `secrets` (`os.urandom`), əlaqə üçün **TLS 1.3**.

<!-- section:lab -->
## Praktiki Lab və CTF Tapşırığı

- **Lab:** `openssl` ilə özəl kök **CA** (`/workspace/ca.key`, `/workspace/ca.crt`) və onunla imzalanmış server sertifikatı (`/workspace/server.crt`) yaradın.
- **CTF:** `/lab/fixtures/weak_cipher.json` faylında təkrarlanan 1-baytlı / qısa XOR açarı ilə şifrələnmiş mətni açaraq flagı tapın və `/workspace/crypto_report.json` faylına yazın.

<!-- section:summary -->
## Xülasə və Rəsmi Mənbələr

- AES-GCM (AEAD), ECC/RSA, Argon2id+Salt, HMAC-SHA256 və PKI müasir kriptoqrafiyanın əsasıdır.
- **Rəsmi mənbələr:** NIST FIPS 197 (AES), RFC 2104 (HMAC), RFC 9106 (Argon2), OpenSSL Documentation (`openssl-req(1)`).
- **Yoxlanma tarixi:** `2026-12-24`
