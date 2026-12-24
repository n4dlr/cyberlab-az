---
code: M04-L07
slug: m04-l07-assembly-esaslari
title: "Assembly əsasları"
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
  - M04-L06
---

<!-- section:intro -->
## Bu nədir və niyə lazımdır?

Mənbə kodu olmayan bir proqramı (məsələn, malware və ya crackme binarı) analiz edəndə kompüterin icra etdiyi maşın kodunu insan oxuya bilən təlimatlara çeviririk — bu dil **Assembly** adlanır. **x86_64 registrləri**, `mov`, `cmp`, `jmp` təlimatları, **Calling Convention** və **ELF** binar strukturunu bilmək reverse engineering və binar istismarın təməlidir.

### Gündəlik həyatdan bənzətmə (Analogy)

Assembly-ni **CPU-nun əl hərəkətləri təlimatına** bənzədin: "SOL əlinlə (RDI) giriş ədədini götür, 42 ilə müqayisə et (`cmp`), bərabərdirsə (`je`) Yaşıl otağa tullan (`jmp`), deyilsə Qırmızı otağa get, nəticəni SAĞ əlinə (`RAX`) qoy və qayıt (`ret`)."

### x86_64 System V Calling Convention & ELF Diaqramı

```text
Funksiya çağırışı: check(arg1, arg2, arg3, arg4, arg5, arg6)
  Arqumentlər: RDI, RSI, RDX, RCX, R8, R9  |  Qayıdış dəyəri: RAX
  Təlimat göstəricisi: RIP   |   Stack göstəricisi: RSP
```

<!-- section:subtopic-registers -->
## 1. Registrlər (`x86_64`)

- **Ümumi registrlər (64-bit):** `RAX` (qayıdış dəyəri / akkumulyator), `RBX`, `RCX`, `RDX`, `RSI`, `RDI`, `RBP` (frame base), `RSP` (stack top), `R8–R15`. (32-bit alt hissələri: `EAX`, `EDI` və s.)
- **`RIP`:** Növbəti icra olunacaq təlimatın ünvanı (Instruction Pointer).

<!-- section:subtopic-mov -->
## 2. `mov` (Məlumat Köçürmə)

**Intel sintaksisi:** `mov dst, src` (sağdan sola köçürür — `mov eax, 0x2a`). **AT&T sintaksisi (`objdump` default):** `mov $0x2a, %eax` (soldan sağa). `objdump -M intel` həmişə oxumağı asanlaşdırır!

<!-- section:subtopic-cmp -->
## 3. `cmp` və Bayraqlar (`RFLAGS`)

`cmp a, b` əslində `a - b` çıxma əməliyyatı aparır, nəticəni atmır, yalnız **`RFLAGS`** registrində `ZF` (Zero Flag = bərabərsə `1`) və `SF/CF` bayraqlarını yeniləyir.

<!-- section:subtopic-jmp -->
## 4. `jmp` və Şərtli Keçidlər (`je`, `jne`, `jg`, `jl`)

- `jmp addr`: Şərtsiz keçid.
- `je` / `jz`: Bərabərdirsə (`ZF == 1`) keç.
- `jne` / `jnz`: Bərabər deyilsə (`ZF == 0`) keç.

<!-- section:subtopic-calling-convention -->
## 5. Calling Convention (System V AMD64 ABI — Linux)

Linux-da 64-bit funksiyaya ilk 6 tam ədəd arqumenti sıra ilə **`RDI`, `RSI`, `RDX`, `RCX`, `R8`, `R9`** registrlərində ötürülür; funksiyanın qaytardığı nəticə **`RAX`**-da olur.

<!-- section:subtopic-elf -->
## 6. ELF (Executable and Linkable Format)

Linux-da icra olunan binarlar və `.so` kitabxanalar **ELF** formatındadır (`7f 45 4c 46` = `\x7fELF`). Bölmələri: `.text` (kod), `.rodata` (sabit sətirlər), `.data` (dəyişənlər), `.plt`/`.got` (dinamik funksiyalar).

```bash
objdump -d -M intel /lab/fixtures/asm_gate | grep -A 25 "<check_pin>:"
```
- `-d`: İcra olunan bölmələri (`.text`) disassemble edir.
- `-M intel`: Oxunaqlı Intel sintaksisini (`dst, src`) seçir.

**Praktik yoxlama:** `readelf -h /bin/ls` ilə ELF başlığının `Entry point address` və `Machine` sahələrini görün.

<!-- section:troubleshooting -->
## Tipik Səhvlər və Nasazlıq Axtarışı (Troubleshooting)

1. **`mov` operand sırası qarışıq görünür:** `objdump` default olaraq AT&T (`%eax`, `$0x10`) göstərir; `-M intel` istifadə edin.
2. **Funksiya `cmp` edir, amma `objdump`-da rəqəm hex-dədir (`0x539`):** Python-da `int('0x539', 16)` ilə onluğa çevirin (`1337`).

<!-- section:security -->
## Hücum Baxışı, Aşkarlama və Müdafiə

- **Hücum baxışı (Red Team):** Reverse engineering ilə lisenziya/PIN yoxlamasını tapmaq və ya `jne` -> `je` patching, `RIP` idarəetməsi ilə ROP/ret2libc.
- **Aşkarlama (Blue Team):** `readelf -s` / `strings` / `objdump` ilə şübhəli binarlarda hardcoded C2 və syscall (`syscall` / `int 0x80`) təlimatlarını axtarmaq.
- **Müdafiə (Hardening):** Binarlarda gizli açar və ya parol saxlamamaq (doğrulama server tərəfdə olmalıdır!), `strip` yalnız obfuscation-dur — təhlükəsizlik tədbiri deyil; ASLR/PIE/CFI aktiv saxlamaq.

<!-- section:lab -->
## Praktiki Lab və CTF Tapşırığı

- **Lab:** `/lab/fixtures/asm_gate` ELF binarını `objdump -d -M intel` və `readelf -h` ilə analiz edin.
- **CTF:** `check_pin` funksiyasının disassemble çıxışında müqayisə olunan (`cmp`) gizli PIN ədədini tapıb binarı işə salın və çıxan flagı `/workspace/asm_report.json` faylına yazın.

<!-- section:summary -->
## Xülasə və Rəsmi Mənbələr

- `RAX` qayıdış, `RDI/RSI/RDX/RCX/R8/R9` arqumentlər, `RIP` icra göstəricisidir.
- `cmp` + `je/jne` şərtli axını idarə edir; Linux binarları `ELF` formatındadır.
- **Rəsmi mənbələr:** System V AMD64 ABI Specification, GNU Binutils (`objdump(1)`, `readelf(1)`), ELF-64 Object File Format.
- **Yoxlanma tarixi:** `2026-12-24`
