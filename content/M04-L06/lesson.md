---
code: M04-L06
slug: m04-l06-c-ve-yaddas
title: "C və yaddaş"
track_slug: core-foundations
track_title: "Baza Təlim Yolu (Core Foundations)"
track_position: 1
module_code: M04
module_slug: programming-and-web
module_title: "Proqramlaşdırma və veb"
module_position: 5
phase: 2
difficulty: 2
est_minutes: 60
version: 1
status: published
prerequisites:
  - M04-L05
---

<!-- section:intro -->
## Bu nədir və niyə lazımdır?

**C** əməliyyat sistemlərinin (Linux kernel, `sshd`, `nginx`, `openssl`) yazıldığı aşağı səviyyəli dildir. Python-dan fərqli olaraq C-də yaddaş idarəsi əl ilə aparılır; **Pointer**, **Stack**, **Heap** və **Buffer** anlayışlarını bilmədən nə Buffer Overflow/Use-After-Free zəifliklərini, nə də `gdb` ilə binar debug etməyi öyrənmək mümkündür.

### Gündəlik həyatdan bənzətmə (Analogy)

- **Pointer (`int *p`):** Evin özü deyil, evin kağıza yazılmış **ünvanıdır** (`&x` ünvanı alır, `*p` o ünvandakı dəyərə gedir).
- **Stack:** Üst-üstə yığılmış boşqab dəsti (LIFO) — funksiya çağırılanda lokal dəyişənlər və qayıdış ünvanı (`RET`) buraya qoyulur, aşağıya doğru böyüyür.
- **Heap:** İri anbardır (`malloc` ilə yer alırsınız, `free` ilə qaytarırsınız); unudulsa Memory Leak, vaxtından əvvəl qaytarılıb yenə işlənilsə Use-After-Free yaranır.

### Proses Yaddaş Xəritəsi Diaqramı

```text
Yüksək Ünvan (0x7fff...)
  [ Stack ]  (Lokal dəyişənlər, Saved RBP, Return Address — aşağı böyüyür)
      |
      v
      ^
      |
  [ Heap ]   (malloc / free — yuxarı böyüyür)
  [ BSS / Data ] (Qlobal dəyişənlər)
  [ Text ]       (İcra olunan maşın kodu — Read-Only/Exec)
Aşağı Ünvan
```

<!-- section:subtopic-pointer -->
## 1. Pointer (`&` və `*`)

`int x = 42; int *p = &x;` — `&x` dəyişənin yaddaş ünvanını alır, `*p` (dereference) həmin ünvandakı `42` dəyərini oxuyur.

<!-- section:subtopic-stack -->
## 2. Stack (Yığın)

Hər funksiya çağırışında **Stack Frame** yaradılır: lokal buferlər (`char buf[32]`) və funksiyanın bitdikdə qayıdacağı **Return Address (RIP)** yan-yana saxlanır.

<!-- section:subtopic-heap -->
## 3. Heap (`malloc`, `calloc`, `free`)

Dinamik ölçülü yaddaş sahəsidir. `free(ptr)` sonrası `ptr = NULL` edilməzsə **Dangling Pointer** və **Use-After-Free (UAF)** zəifliyi yaranır.

<!-- section:subtopic-buffer -->
## 4. Buffer və Sərhəd Daşması (Buffer Overflow)

`strcpy(buf, input)` və `gets()` ölçünü yoxlamır! 32-baytlıq `buf`-a 64 bayt yazılsa, qonşu dəyişənlər və `Return Address` əzilir. Təhlükəsiz alternativ: **`snprintf`**, **`strncpy` + null terminator**, **`fgets`**.

<!-- section:subtopic-compile -->
## 5. Kompilyasiya (`gcc`)

```bash
gcc -g -O0 -Wall -Wextra /lab/fixtures/vuln_check.c -o /workspace/vuln_check
```
- `-g`: `gdb`-də dəyişən adlarını və C sətirlərini görmək üçün debug simvolları (DWARF) əlavə edir.
- `-O0`: Kompilyator optimallaşdırmasını söndürür (debug üçün dəyişənlərin registrdə itməməsi üçün).
- `-Wall -Wextra`: Təhlükəsizlik/tip xəbərdarlıqlarını göstərir.

<!-- section:subtopic-gdb -->
## 6. `gdb` (GNU Debugger)

`gdb` proqramı addım-addım izləmək, registrləri (`info registers`) və yaddaşı (`x/s`, `x/16gx`) oxumaq üçün istifadə olunur.

```bash
gdb -batch -ex "file /workspace/vuln_check" -ex "break main" -ex "run" -ex "print secret_code" -ex "continue"
```
- `-batch`: İnteraktiv shell açmadan komandaları icra edib çıxır.
- `-ex`: `gdb` daxili əmrini ardıcıl icra edir (`break`, `run`, `print`, `x/s`).

<!-- section:troubleshooting -->
## Tipik Səhvlər və Nasazlıq Axtarışı (Troubleshooting)

1. **`Segmentation fault (SIGSEGV)`:** `NULL` və ya azad edilmiş pointer-ə müraciət, yaxud stack/heap sərhədinin aşılması.
2. **`gdb` `No symbol table is loaded` deyir:** Binar `-g` olmadan kompilyasiya edilib (və ya `strip` olunub).

<!-- section:security -->
## Hücum Baxışı, Aşkarlama və Müdafiə

- **Hücum baxışı (Red Team):** `strcpy`/`sprintf`/`gets` üzərindən Stack Buffer Overflow, `free()` sonrası **Use-After-Free**, tam ədəd daşması (**Integer Overflow** `malloc(size * count)`).
- **Aşkarlama (Blue Team):** Kompilyasiya zamanı **AddressSanitizer (`-fsanitize=address`)**, **UndefinedBehaviorSanitizer**, fuzzing (`AFL++` / `libFuzzer`), `checksec` ilə qoruma bayraqlarının yoxlanması.
- **Müdafiə (Hardening):** `snprintf`/`fgets` kimi sərhəd-yoxlayan funksiyalar, kompilyator qorumaları: **Stack Canary (`-fstack-protector-strong`)**, **NX (`-z noexecstack`)**, **PIE (`-fPIE -pie`)**, **ASLR**, **RELRO (`-Wl,-z,relro,-z,now`)**.

<!-- section:lab -->
## Praktiki Lab və CTF Tapşırığı

- **Lab:** `/lab/fixtures/debug_target.c` proqramını `gcc -g` ilə `/workspace/debug_target` olaraq kompilyasiya edib `gdb` ilə izləyin.
- **CTF:** Proqram ekrana yalnız şifrəli/gizli olmayan mesajı yazır, lakin `check_vault()` funksiyasında lokal dəyişənə yazılan `secret_token` dəyərini `gdb` breakpoint qoyaraq oxuyun və `/workspace/c_mem_report.json` faylına yazın.

<!-- section:summary -->
## Xülasə və Rəsmi Mənbələr

- Pointer ünvan saxlayır, Stack lokal/RET, Heap `malloc/free` üçündür.
- Təhlükəsiz C üçün `snprintf`/`fgets` və **ASLR + NX + Canary + PIE + RELRO** məcburidir.
- **Rəsmi mənbələr:** GNU C Compiler (`gcc`), GNU Debugger (`gdb`), CERT C Coding Standard.
- **Yoxlanma tarixi:** `2026-12-24`
