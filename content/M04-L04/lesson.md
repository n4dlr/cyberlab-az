---
code: M04-L04
slug: m04-l04-javascript-ve-veb
title: "JavaScript və veb"
track_slug: core-foundations
track_title: "Baza Təlim Yolu (Core Foundations)"
track_position: 1
module_code: M04
module_slug: programming-and-web
module_title: "Proqramlaşdırma və veb"
module_position: 5
phase: 2
difficulty: 2
est_minutes: 55
version: 1
status: published
prerequisites:
  - M04-L03
---

<!-- section:intro -->
## Bu nədir və niyə lazımdır?

**JavaScript** brauzerin proqramlaşdırma dilidir. Müasir veb tətbiqlərdə **DOM** manipulyasiyası, `fetch` ilə API sorğuları, **Same-Origin Policy (SOP)**, **CORS**, `localStorage/sessionStorage`, **CSP** və **JSON** brauzer təhlükəsizliyinin nüvəsini təşkil edir. Vebdə XSS, CORS səhvləri və frontend-də unudulmuş gizli açarların tapılması məhz bu mexanizmlərin başa düşülməsinə əsaslanır.

### Gündəlik həyatdan bənzətmə (Analogy)

- **Same-Origin Policy (SOP):** Brauzerdəki hər tab ayrıca izolyasiyalı otaqdır — `evil.com` tabı açıq olan `bank.az` tabının DOM-unu və məlumatını oxuya bilməz.
- **CORS (`Access-Control-Allow-Origin`):** Bankın qapısında asılmış qonaq siyahısıdır — yalnız icazə verilən domenlərə API cavabını oxumaq hüququ verir.

### SOP, CORS və DOM Diaqramı

```text
Origin = (Protokol + Domen + Port)   məs: https://app.az:443
[https://app.az] ---fetch()---> [https://api.app.az]
                                      |
             CORS: Access-Control-Allow-Origin: https://app.az (OK)
             Səhv: Access-Control-Allow-Origin: * + Credentials (TƏHLÜKƏ!)
```

<!-- section:subtopic-dom -->
## 1. DOM (Document Object Model)

Brauzer HTML-i ağac strukturuna (**DOM**) çevirir. Təhlükəsizlikdə kritik fərq: **`textContent`** mətni təhlükəsiz (HTML-siz) yazır, **`innerHTML`** isə HTML/JS icra edə bildiyi üçün **DOM XSS** mənbəyidir!

<!-- section:subtopic-fetch -->
## 2. `fetch()` API

Asinxron HTTP sorğuları göndərir (`fetch(url, { method: 'POST', credentials: 'include', headers: {'Content-Type': 'application/json'} })`).

<!-- section:subtopic-sop -->
## 3. Same-Origin Policy (SOP)

İki ünvanın **Origin**-i yalnız `scheme + host + port` üçlüyü tam eyni olduqda bərabər sayılır (`http://a.az` != `https://a.az`). SOP bir origin-in digər origin-in cavabını oxumasını bloklayır.

<!-- section:subtopic-cors -->
## 4. CORS (Cross-Origin Resource Sharing)

Server `Access-Control-Allow-Origin` başlığı ilə hansı xarici origin-ə oxuma icazəsi verdiyini bildirir. **Təhlükə:** Gələn `Origin` başlığını yoxlamadan geri əks etdirmək (`echo`) + `Access-Control-Allow-Credentials: true` qoymaq istənilən saytın autentifikasiyalı API datanı oğurlamasına imkan verir!

<!-- section:subtopic-storage -->
## 5. Browser Storage (`localStorage`, `sessionStorage`, Cookies)

- **`localStorage` / `sessionStorage`:** JavaScript tərəfindən tam oxunur (`window.localStorage`). **JWT və ya həssas tokenləri `localStorage`-də saxlamayın** (hər hansı XSS onu dərhal oxuyar); `HttpOnly` cookie üstündür.

<!-- section:subtopic-csp -->
## 6. CSP (Content Security Policy)

`Content-Security-Policy: default-src 'self'; script-src 'self'; object-src 'none'` — brauzerə yalnız öz domenindən skript icrasına icazə verib inline/kənar XSS skriptlərini bloklayır.

<!-- section:subtopic-json -->
## 7. JSON (`JSON.parse` / `JSON.stringify`)

Strukturlaşdırılmış data mübadiləsidir. Heç vaxt JSON-u `eval()` ilə açmayın — həmişə `JSON.parse()` işlədin. Frontend JS bundle-larına (`app.js`) heç vaxt API secret və ya daxili açar qoymayın, çünki brauzerdəki kod hər kəsə açıqdır!

```bash
node -e "const d = JSON.parse('{\"ok\":true}'); console.log(d.ok)"
```

<!-- section:troubleshooting -->
## Tipik Səhvlər və Nasazlıq Axtarışı (Troubleshooting)

1. **`CORS policy: No 'Access-Control-Allow-Origin'`:** Brauzer sorğunu göndərib, amma cavabı JS-ə vermir; serverdə allowlist origin başlığı təyin edilməlidir.
2. **Backend sirri `vite` / frontend `.env`-ə qoyulub (`VITE_SECRET`):** Bu sirr build olunmuş JS faylına düşür və istifadəçilərə görünür.

<!-- section:security -->
## Hücum Baxışı, Aşkarlama və Müdafiə

- **Hücum baxışı (Red Team):** `innerHTML` / `location.hash` üzərindən **DOM XSS**, `localStorage`-dən token oğurluğu, səhv CORS (`Allow-Origin: *` / reflected Origin) ilə cross-origin data sızması, frontend JS fayllarında hardcoded sirlərin axtarışı.
- **Aşkarlama (Blue Team):** CSP violation hesabatları (`report-uri` / `report-to`), kod auditində `innerHTML`, `dangerouslySetInnerHTML`, `eval()` axtarışı.
- **Müdafiə (Hardening):** `textContent` istifadə etmək, güclü **CSP** (nonce/strict), `HttpOnly; Secure; SameSite` cookie, dəqiq CORS allowlist, frontend kodunda sıfır sirr.

<!-- section:lab -->
## Praktiki Lab və CTF Tapşırığı

- **Lab:** `/workspace/spa_demo.html` kiçik təhlükəsiz SPA yaradın (`textContent` istifadə edən, `innerHTML`-siz).
- **CTF:** `/lab/fixtures/frontend_bundle.js` faylındakı obfuskasiya olunmuş/kodlanmış frontend sirrini (hardcoded flag) tapıb `/workspace/js_report.json` faylına yazın.

<!-- section:summary -->
## Xülasə və Rəsmi Mənbələr

- `textContent` DOM XSS-dən qoruyur; SOP/CORS origin izolyasiyasını idarə edir; `HttpOnly` cookie `localStorage`-dən təhlükəsizdir; CSP XSS təsirini azaldır.
- **Rəsmi mənbələr:** MDN Web Docs (SOP, CORS, CSP, DOM), OWASP DOM-based XSS Prevention Cheat Sheet.
- **Yoxlanma tarixi:** `2026-12-24`
