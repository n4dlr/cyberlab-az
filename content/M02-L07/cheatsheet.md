# M02-L07 Cheat Sheet — HTTP və TLS

| Əmr / Başlıq | İzah |
|---|---|
| `curl -i -s -X GET -H "A: B" URL` | Başlıqları göstər, xüsusi metod/header göndər |
| `curl -I URL` | Yalnız `HEAD` başlıqları |
| `openssl s_client -connect host:443 -servername host` | SNI ilə TLS sertifikat yoxlaması |
| `Set-Cookie: ...; HttpOnly; Secure; SameSite=Lax` | Sessiya cookie təhlükəsizliyi |
| `Strict-Transport-Security: max-age=31536000` | HSTS (HTTPS məcburiyyəti) |
