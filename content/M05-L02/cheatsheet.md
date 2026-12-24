# M05-L02 Cheat Sheet — Kriptoqrafiya

| Məqsəd | Tövsiyə Olunan Standart |
|---|---|
| Simmetrik şifrələmə | **AES-256-GCM** və ya **ChaCha20-Poly1305** (ECB QADAĞAN) |
| Asimmetrik / İmza | **X25519 / Ed25519**, RSA >= 2048 |
| Parol saxlanması | **Argon2id** + unikal Salt |
| Bütövlük / Token | **SHA-256** / **HMAC-SHA256** |
| OpenSSL CA yaratmaq | `openssl req -x509 -newkey rsa:2048 -keyout ca.key -out ca.crt` |
| OpenSSL Sertifikat imzalama | `openssl x509 -req -in srv.csr -CA ca.crt -CAkey ca.key -CAcreateserial -out srv.crt` |
