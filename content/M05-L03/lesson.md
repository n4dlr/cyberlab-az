---
code: M05-L03
slug: m05-l03-autentifikasiya-ve-giris-idaresi
title: "Autentifikasiya və giriş idarəsi"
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
  - M05-L02
---

<!-- section:intro -->
## Bu nədir və niyə lazımdır?

**Autentifikasiya (Authentication — "Sən kimsən?")** və **Avtorizasiya (Authorization — "Nə etməyə icazən var?")** istənilən tətbiqin əsas müdafiə qapısıdır. **MFA**, **TOTP**, **FIDO2**, **RBAC**, **ABAC**, **SSO**, **OAuth2** və **OIDC** standartlarını, eləcə də **JWT `alg=none`** kimi zəiflikləri bilmək həm təhlükəsiz sistem qurmaq, həm də onları test etmək üçün zəruridir.

### Gündəlik həyatdan bənzətmə (Analogy)

- **Autentifikasiya:** Hava limanında pasport göstərmək (üstəgəl telefonunuza gələn 2FA kodu).
- **Avtorizasiya (RBAC):** Pasportunuz yoxlandıqdan sonra biletinizə görə yalnız Ekonom salona yoxsa Pilot kabinəsinə buraxılmağınız.
- **OAuth2 vs OIDC:** OAuth2 otelin valet işçisinə maşını park etmək üçün məhdud açar verməkdir (**icazə delegasiyası**); OIDC isə həmin açarla birlikdə sizin kimlik vəsiqənizi (**ID Token**) təsdiqləməkdir!

### OAuth2 / OIDC və JWT Axını Diaqramı

```text
[İstifadəçi] ---> [IdP (OIDC: Auth Code + PKCE)] ---> [ID Token (JWT) + Access Token]
                                                             |
[API Server] <--- JWT İmza Yoxlaması (alg=RS256/HS256, NEVER 'none'!) <---+
```

<!-- section:subtopic-mfa-totp -->
## 1. MFA və TOTP (`RFC 6238`)

**MFA** ən azı iki fərqli faktor tələb edir: bildiyiniz (parol), sahib olduğunuz (TOTP tətbiqi / FIDO2 açar) və ya olduğunuz (biometriya). **TOTP** paylaşılan gizli açar və 30 saniyəlik zaman pəncərəsi (`floor(time / 30)`) üzərindən HMAC-SHA1 ilə 6 rəqəmli kod hesablayır.

<!-- section:subtopic-fido2 -->
## 2. FIDO2 / WebAuthn (Phishing-Resistant MFA)

SMS və TOTP kodu phishing saytına yazıla bilər, lakin **FIDO2/Passkey** kriptoqrafik imzanı birbaşa brauzerdəki domenə (`origin`) bağladığı üçün **phishing-ə qarşı tam davamlıdır**.

<!-- section:subtopic-rbac-abac -->
## 3. RBAC və ABAC

- **RBAC (Role-Based Access Control):** İcazələr rollara (`student`, `instructor`, `admin`) verilir.
- **ABAC (Attribute-Based Access Control):** İcazə obyektin/istifadəçinin atributlarına (`department == 'SOC' && clearance >= 3 && time == 'work_hours'`) görə dinamik hesablanır.

<!-- section:subtopic-sso-oauth-oidc -->
## 4. SSO, OAuth2 və OIDC

- **SSO:** Bir dəfə daxil olub bütün şirkət tətbiqlərinə keçid (SAML 2.0 / OIDC).
- **OAuth 2.0:** Avtorizasiya çərçivəsidir (`Authorization Code + PKCE` müasir standartdır; `Implicit` köhnəlib).
- **OIDC (OpenID Connect):** OAuth 2.0 üzərində qurulmuş **Autentifikasiya** qatıdır (`ID Token` JWT formatında gəlir).

<!-- section:subtopic-jwt -->
## 5. JWT (JSON Web Token) Təhlükəsizliyi

JWT üç Base64Url hissədən ibarətdir: `Header.Payload.Signature`.
**Klassik zəifliklər:**
1. **`alg: "none"` hücumu:** Server JWT başlığındakı `alg` dəyərinə kor-koranə inanıb imzasız tokeni qəbul edir!
2. **Zəif HMAC sirri (`HS256`):** `secret123` kimi açarlar offline brute-force ilə sındırılır.
3. **RS256 -> HS256 qarışığı:** Serverin açıq açarı (`public.pem`) HMAC açarı kimi işlədilir.

```bash
python3 -c "import hmac, hashlib, time; print('TOTP time slice:', int(time.time() // 30))"
```

<!-- section:troubleshooting -->
## Tipik Səhvlər və Nasazlıq Axtarışı (Troubleshooting)

1. **TOTP kodları qəbul edilmir:** Serverin və ya istifadəçinin saatı NTP ilə sinxron deyil (`±30s` pəncərədən kənara çıxır).
2. **JWT Payload-ı oxumaq olur, "şifrələmə qırılıb?":** Xeyr, standart JWS JWT yalnız Base64Url kodlanıb və **imzalanıb** (şifrələnməyib — JWE deyil); JWT payload-a heç vaxt gizli parol qoymayın!

<!-- section:security -->
## Hücum Baxışı, Aşkarlama və Müdafiə

- **Hücum baxışı (Red Team):** JWT-də `alg: none` dəyişimi və `role: "admin"` yazılması, OAuth `redirect_uri` manipuliyasiyası, MFA fatigue (push bombing), IDOR/BOLA ilə obyekt sahibliyini yoxlamamaq.
- **Aşkarlama (Blue Team):** İmzasız/`alg=none` JWT cəhdlərini, qısa müddətdə çoxlu 2FA uğursuz cəhdlərini və imtiyazlı rol dəyişikliklərini audit loglarda izləmək.
- **Müdafiə (Hardening):** JWT doğrulamada alqoritmi serverdə sərt sabitləmək (`algorithms=["HS256"]` / `["RS256"]`), `alg=none` rədd etmək, OAuth2-də **PKCE** + `state` (CSRF qoruması) + dəqiq `redirect_uri` allowlist, adminlər üçün məcburi MFA/FIDO2.

<!-- section:lab -->
## Praktiki Lab və CTF Tapşırığı

- **Lab:** Python ilə `RFC 6238` TOTP kodu yaradan və doğrulayan mini skript (`/workspace/totp_demo.py`) yazın.
- **CTF:** `/lab/fixtures/jwt_lab.json` faylındakı zəif JWT yoxlama səhvini (`alg: none` qəbul edən validator və zəif token) analiz edərək `/workspace/jwt_report.json` faylına düzəldilmiş yoxlama nəticəsini və flagı yazın.

<!-- section:summary -->
## Xülasə və Rəsmi Mənbələr

- TOTP (`RFC 6238`) saat sinxronizasiyasına əsaslanır; FIDO2 phishing-ə davamlıdır.
- OAuth2 icazə delegasiyası, OIDC autentifikasiya üçündür; JWT doğrulamada `alg` həmişə server tərəfində məcburi təyin edilməlidir.
- **Rəsmi mənbələr:** RFC 6238 (TOTP), RFC 7519 (JWT), RFC 7636 (PKCE), OpenID Connect Core, OWASP Authentication Cheat Sheet.
- **Yoxlanma tarixi:** `2026-12-24`
