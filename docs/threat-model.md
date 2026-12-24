# Təhlükə Modeli (Threat Model — STRIDE)

Bu sənəd CyberLab AZ platformasının məcburi təhlükəsizlik tələblərini (Bölmə 6) və STRIDE təhlükə analizini sənədləşdirir.

| Kateqoriya | Təhlükə | Tətbiq edilən Nəzarət |
|---|---|---|
| **Spoofing (Saxtalaşdırma)** | Zəif parollar, sessiya oğurluğu, admin hesabına giriş | `Argon2id` parol hash, HttpOnly/SameSite cookie, rate limiting (`throttle:auth`), admin üçün məcburi `TOTP 2FA`, `sessions` cədvəlində ləğv edilə bilən token hash-ləri. |
| **Tampering (Dəyişdirmə)** | XSS, CSRF, lab fayl/şəbəkə müdaxiləsi | Blade avtomatik HTML escaping, CommonMark `html_input=strip` & `allow_unsafe_links=false`, CSP başlığı, `VerifyCsrfUnlessBearer` CSRF müdafiəsi, read-only lab verification mount. |
| **Repudiation (İnkar etmə)** | İnzibati və autentifikasiya əməliyyatlarının izsiz qalması | `audit_logs` cədvəli (`actor_id`, `action`, `ip`, `metadata`), gizli açarların və parolların redaktə edilməsi (`[REDACTED]`). |
| **Information Disclosure (Məlumat sızması)** | Flag, TOTP açarı və ya bazaya sızma | `totp_secret` Laravel `encrypted` cast ilə şifrələnir; lab şəbəkələri `internal: true` ilə platforma DB və internetdən təcrid olunur; Nginx yalnız `127.0.0.1` üzərində dinləyir. |
| **Denial of Service (Xidmətdən imtina)** | Sonsuz lab, fork bomb, login brute-force | `throttle:auth` (10/dəq), `throttle:api` (60/dəq), konteynerlərdə `--cpus`, `--memory`, `--pids-limit`, 60 dəqiqəlik TTL. |
| **Elevation of Privilege (İmtiyaz yüksəltmə)** | Konteyner qaçışı (Container Escape), RBAC yayınması | `privileged`, `host` network/PID və `docker.sock` qadağan; `cap_drop: ALL`, `no-new-privileges: true`, non-root `student` istifadəçisi; `EnsureRole` middleware. |
