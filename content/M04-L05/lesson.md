---
code: M04-L05
slug: m04-l05-git
title: "Git"
track_slug: core-foundations
track_title: "Baza Təlim Yolu (Core Foundations)"
track_position: 1
module_code: M04
module_slug: programming-and-web
module_title: "Proqramlaşdırma və veb"
module_position: 5
phase: 2
difficulty: 2
est_minutes: 50
version: 1
status: published
prerequisites:
  - M04-L04
---

<!-- section:intro -->
## Bu nədir və niyə lazımdır?

**Git** kodun bütün dəyişiklik tarixini saxlayan paylanmış versiya idarəetmə sistemidir. Kibertəhlükəsizlikdə Git iki səbəbdən kritikdir: birincisi, proqramçılar təsadüfən `.env`, API açarı və ya parol commit etdikdən sonra növbəti commit-də onu silsələr belə, **sirr Git tarixində (`git log -p`) qalır**; ikincisi, veb serverdə açıq qalmış `.git/` qovluğu bütün mənbə kodunun sızmasına səbəb olur!

### Gündəlik həyatdan bənzətmə (Analogy)

Git-i **səhifələri cırılmayan rəqəmsal bloknota** bənzədin: səhvən parol yazdığınız səhifənin üstündən xətt çəkib növbəti səhifəyə keçsəniz də (`git rm` + yeni commit), bloknotu vərəqləyən (`git log -p`) hər kəs əvvəlki səhifədəki parolu oxuya bilər!

### Git Commit Qrafı və Sirr Sızması Diaqramı

```text
Commit A (Initial) ---> Commit B (.env + API_KEY əlavə edildi) ---> Commit C (.env silindi)
                                 ^
                                 | (git log -p / git show B) -> SİRR HƏLƏ DƏ TARİXDƏDİR!
```

<!-- section:subtopic-commit -->
## 1. `commit` (Anlıq Vəziyyət Qeydi)

`git add <fayl>` dəyişikliyi staging sahəsinə, `git commit -m "mesaj"` isə SHA hash ilə daimi tarixə yazır.

<!-- section:subtopic-branch -->
## 2. `branch` (Paralel Şaxə)

Yeni funksiya və ya düzəlişlər `main` budağına toxunmadan ayrı şaxədə (`git switch -c fix/auth`) hazırlanır.

<!-- section:subtopic-merge -->
## 3. `merge` və Konflikt Həlli

İki şaxə eyni sətri fərqli dəyişdikdə `<<<<<<< HEAD ... ======= ... >>>>>>>` konflikt işarələri çıxır; əl ilə düzəldilib `git add` + `git commit` edilir.

<!-- section:subtopic-history -->
## 4. Tarix Analizi (`git log -p`, `git show`)

```bash
git -C /lab/fixtures/leaked_repo log -p -n 3
```
- `-C <yol>`: Cari qovluğu dəyişmədən göstərilən repo üzərində işləyir.
- `-p` (`--patch`): Hər commit-də əlavə edilmiş (`+`) və silinmiş (`-`) sətirləri (diff) göstərir.

<!-- section:subtopic-gitignore -->
## 5. `.gitignore`

`.env`, `*.pem`, `*.key`, `secrets.json` kimi faylların təsadüfən `git add .` ilə daxil olmasını önləyir. **Qeyd:** Artıq commit olunmuş faylı `.gitignore`-a yazmaq onu tarixdən silmir!

<!-- section:subtopic-secret-leak -->
## 6. Sirr Sızması (Secret Leakage)

Sızmış sirr tarixdən `git filter-repo` ilə təmizlənsə belə, **sızmış açar dərhal ləğv edilməli (rotate/revoke)** — çünki klonlanmış ola bilər! Pre-commit hook (`gitleaks`) istifadəsi tövsiyə olunur.

<!-- section:subtopic-signed-commit -->
## 7. İmzalı Commit (`git commit -S`)

**GPG** və ya **SSH açarı** ilə imzalanmış commit-lər (`git log --show-signature`) kodun həqiqətən səlahiyyətli müəllifdən gəldiyini təsdiqləyir (Author email saxtalaşdırıla bilər, lakin imza saxtalaşdırıla bilməz!).

<!-- section:troubleshooting -->
## Tipik Səhvlər və Nasazlıq Axtarışı (Troubleshooting)

1. **`git rm .env` etdim, amma hələ də `git log -p`-də görünür:** Tarixi yenidən yazmaq (`git filter-repo`) və açarı dərhal dəyişdirmək (rotate) lazımdır.
2. **İstehsal serverində `.git/` qovluğu HTTP-də açıqdır (`https://site/.git/HEAD`):** Bütün mənbə kodu endirilə bilər — Nginx-də `location ~ /\.git { deny all; }` qoyun.

<!-- section:security -->
## Hücum Baxışı, Aşkarlama və Müdafiə

- **Hücum baxışı (Red Team):** Açıq `.git/` qovluğundan repozitoriyanı bərpa etmək, `git log -p` / `git stash list` / `git reflog` içindən AWS/DB/API açarlarını çıxarmaq.
- **Aşkarlama (Blue Team):** CI/CD-də `gitleaks` / `trufflehog` skanları, veb serverdə `.git` sorğularına görə 403/404 monitorinqi.
- **Müdafiə (Hardening):** `.gitignore`, pre-commit secret scanning, `commit.gpgsign = true`, açar sızdıqda dərhal rotate, veb root-dan `.git`-i çıxarmaq və ya Nginx-də bloklamaq.

<!-- section:lab -->
## Praktiki Lab və CTF Tapşırığı

- **Lab:** `/workspace/conflict_repo` repozitoriyasında iki branch arasındakı merge konfliktini həll edib təmiz commit yaradın.
- **CTF:** `/lab/fixtures/leaked_repo` Git repozitoriyasında sonradan silinmiş commit tarixini (`git log -p` / `git show`) analiz edib sızdırılmış sirri tapın və `/workspace/git_report.json` faylına yazın.

<!-- section:summary -->
## Xülasə və Rəsmi Mənbələr

- Silinmiş sirlər `git log -p` tarixində qalır; həmişə rotate edin və `gitleaks` + `.gitignore` + imzalı commit (`-S`) istifadə edin.
- **Rəsmi mənbələr:** Pro Git Book (`git-scm.com/book`), GitHub Secret Scanning & Signed Commits Docs.
- **Yoxlanma tarixi:** `2026-12-24`
