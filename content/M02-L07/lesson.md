---
code: M02-L07
slug: m02-l07-http-ve-tls
title: "HTTP və TLS"
track_slug: core-foundations
track_title: "Baza Təlim Yolu (Core Foundations)"
track_position: 1
module_code: M02
module_slug: networking-fundamentals
module_title: "Şəbəkə"
module_position: 3
phase: 2
difficulty: 2
est_minutes: 55
version: 1
status: published
prerequisites:
  - M02-L06
---

<!-- section:intro -->
## Bu nədir və niyə lazımdır?

**HTTP (Hypertext Transfer Protocol)** veb tətbiqlərin və API-lərin əsas dilidir, **TLS (Transport Layer Security)** isə bu əlaqəni şifrələyərək dinlənmə və dəyişdirilmədən qoruyur (HTTPS, port `443`). Veb hücumları, API testləri (`curl`, Burp Suite), cookie oğurluğu və sertifikat yoxlamaları birbaşa HTTP və TLS biliklərinə söykənir.

### Gündəlik həyatdan bənzətmə (Analogy)

- **HTTP:** Restoranda ofisianta sifariş verməkdir (`GET` menyunu gətir, `POST` sifariş ver).
- **TLS:** Sifarişi şəffaf şüşə qutuda deyil, yalnız sizin və restoranın aça bildiyi **möhürlü zərfdə** göndərməkdir; sertifikat isə restoranın rəsmi lisenziyasıdır.

### TLS Handshake və HTTP Diaqramı

```text
[Brauzer / curl]                              [HTTPS Server]
   | --- 1. ClientHello (TLS 1.3, Cipher) --------> |
   | <-- 2. ServerHello + Sertifikat (X.509) ------ |
   | --- 3. Açar Mübadiləsi (ECDHE) + Finished ---> |
   | === 4. Şifrələnmiş HTTP (GET / HSTS / Cookie) =|
```

<!-- section:subtopic-methods -->
## 1. HTTP Metodları (`GET`, `POST`, `PUT`, `DELETE`, `OPTIONS`)

- **`GET`:** Məlumat oxumaq (body olmamalıdır; idempotent/safe).
- **`POST`:** Yeni resurs yaratmaq və ya əməliyyat icra etmək.
- **`PUT` / `PATCH`:** Mövcud resursu tam/qismən yeniləmək.
- **`DELETE`:** Resurs silmək.
- **`OPTIONS`:** Serverin icazə verdiyi metodları və CORS başlıqlarını sorğulamaq.

```bash
curl -i -s -X GET -H "X-Custom: Demo" http://127.0.0.1:18080/
```
- `-i`: Cavabın HTTP başlıqlarını (`Headers`) da göstərir.
- `-s`: Tərəqqi zolağını gizlədir (`silent`).
- `-X`: HTTP metodunu təyin edir.
- `-H`: Xüsusi sorğu başlığı əlavə edir.

<!-- section:subtopic-status -->
## 2. HTTP Status Kodları

- **`2xx` (Uğur):** `200 OK`, `201 Created`, `204 No Content`.
- **`3xx` (Yönləndirmə):** `301 Moved Permanently`, `302 Found`.
- **`4xx` (Klient Xətası):** `400 Bad Request`, `401 Unauthorized` (login yoxdur), `403 Forbidden` (icazə yoxdur), `404 Not Found`, `429 Too Many Requests`.
- **`5xx` (Server Xətası):** `500 Internal Server Error`, `502 Bad Gateway`.

<!-- section:subtopic-headers -->
## 3. HTTP Başlıqları (Headers)

`Host`, `User-Agent`, `Authorization`, `Content-Type` sorğuda; `Set-Cookie`, `Cache-Control`, `Content-Security-Policy`, `X-Frame-Options` cavabda əsas təhlükəsizlik başlıqlarıdır.

<!-- section:subtopic-cookie -->
## 4. Cookie və Təhlükəsizlik Bayraqları

Sessiya cookie-lərində üç məcburi bayraq olmalıdır:
- **`HttpOnly`:** JavaScript (`document.cookie`) ilə oxunmasını bloklayır (XSS müdafiəsi).
- **`Secure`:** Yalnız HTTPS üzərindən göndərilir.
- **`SameSite=Lax` və ya `Strict`:** Saytlararası sorğularda (CSRF) cookie göndərilməsini məhdudlaşdırır.

<!-- section:subtopic-cert -->
## 5. X.509 Sertifikatları

Sertifikat domen adını (`SAN — Subject Alternative Name`), açıq açarı, etibarlılıq müddətini və onu imzalayan **CA (Certificate Authority)** imzasını saxlayır.

```bash
openssl s_client -connect example.com:443 -servername example.com </dev/null 2>/dev/null | openssl x509 -noout -subject -dates
```
- `-servername`: **SNI (Server Name Indication)** ötürür (eyni IP-də bir neçə HTTPS sayt olduqda vacibdir).

<!-- section:subtopic-tls -->
## 6. TLS Handshake (TLS 1.2 vs TLS 1.3)

**TLS 1.3** əl sıxmanı **1-RTT**-yə endirib, köhnə zəif alqoritmləri (RC4, 3DES, CBC, RSA key exchange) çıxarıb və məcburi **Forward Secrecy (ECDHE)** təmin edir (köhnə açar sızsa belə keçmiş trafik açılmır).

<!-- section:subtopic-hsts -->
## 7. HSTS (`Strict-Transport-Security`)

`Strict-Transport-Security: max-age=31536000; includeSubDomains` brauzerə sayta heç vaxt şifrəsiz HTTP ilə qoşulmamağı əmr edir (**SSL Stripping** hücumunun qarşısını alır).

<!-- section:troubleshooting -->
## Tipik Səhvlər və Nasazlıq Axtarışı (Troubleshooting)

1. **`curl: (60) SSL certificate problem`:** Öz-özünə imzalanmış (self-signed) sertifikat və ya aralıq sertifikat (intermediate CA) əskikdir.
2. **Sertifikat domenlə uyğun gəlmir:** `SAN` siyahısında domen adı yoxdur (müasir brauzerlər `CN`-ə deyil, `SAN`-a baxır).

<!-- section:security -->
## Hücum Baxışı, Aşkarlama və Müdafiə

- **Hücum baxışı (Red Team):** HTTP-də **SSL Stripping** (HSTS olmadıqda HTTPS-i HTTP-yə endirmək), `X-Forwarded-For` / `X-Admin` başlıqlarının saxtalaşdırılması, `HttpOnly` olmayan cookie-nin XSS ilə oğurlanması, köhnə TLS 1.0/1.1 zəif şifrələri.
- **Aşkarlama (Blue Team):** TLS handshake uğursuzluqları, vaxtı bitmiş sertifikatlar, HSTS/CSP çatışmazlıqları (`curl -I`), şübhəli `User-Agent` və header manipulyasiyaları.
- **Müdafiə (Hardening):** Yalnız **TLS 1.2/1.3** (AEAD şifrələr), **HSTS**, `HttpOnly; Secure; SameSite`, `X-Content-Type-Options: nosniff`, `CSP`.

<!-- section:lab -->
## Praktiki Lab və CTF Tapşırığı

- **Lab:** Lokal Python HTTP serverini (`/lab/fixtures/mini_http.py`) işə salın və `curl -i` ilə sorğu göndərib başlıqları analiz edin.
- **CTF:** Server `403` cavabı verir; yalnız xüsusi HTTP metodu və gizli sorğu başlığı (`X-CyberLab-Access: Allow-M02`) göndərildikdə flagı açır. Flagı tapıb `/workspace/http_flag.txt` faylına yazın.

<!-- section:summary -->
## Xülasə və Rəsmi Mənbələr

- HTTP metodları (`GET/POST/PUT/DELETE`), status kodları (`2xx/3xx/4xx/5xx`) və `Cookie` bayraqları (`HttpOnly`, `Secure`, `SameSite`) veb təhlükəsizliyinin əsasıdır.
- TLS 1.3 Forward Secrecy verir; HSTS downgrade hücumlarını bloklayır.
- **Rəsmi mənbələr:** RFC 9110 (HTTP Semantics), RFC 8446 (TLS 1.3), RFC 6797 (HSTS), OWASP Secure Headers Project.
- **Yoxlanma tarixi:** `2026-12-24`
