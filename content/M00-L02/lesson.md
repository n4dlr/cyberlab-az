---
code: M00-L02
slug: m00-l02-say-sistemleri-ve-kodlasdirma
title: "Say sistemləri və kodlaşdırma"
track_slug: core-foundations
track_title: "Baza Təlim Yolu (Core Foundations)"
track_position: 1
module_code: M00
module_slug: computer-and-virtualization
module_title: "Kompüter və virtualizasiya"
module_position: 1
phase: 1
difficulty: 1
est_minutes: 45
version: 1
status: published
prerequisites:
  - M00-L01
---

<!-- section:intro -->
## Bu nədir və niyə lazımdır?

Kompüterlər yalnız 0 və 1-lərdən (elektrik gərginliyinin aşağı/yüksək səviyyəsi) ibarət ikilik dildə danışır, lakin insanlar üçün uzun 0-1 ardıcıllığını oxumaq çətindir. Ona görə **ikilik (Binary)**, **onaltılıq (Hexadecimal)**, **səkkizlik (Octal)** say sistemlərindən və mətnləri təsvir edən **ASCII**, **UTF-8**, **Base64** kodlaşdırmalarından istifadə olunur. Kibertəhlükəsizlikdə şəbəkə paketlərini, yaddaş ünvanlarını, fayl icazələrini (`chmod 755`), şifrəsiz payload-ları və CTF tapşırıqlarını oxumaq üçün bunları sürətlə çevirməyi bacarmalısınız.

### Gündəlik həyatdan bənzətmə (Analogy)

Say sistemlərini **valyuta mübadiləsinə** bənzədin: cibinizdəki 100 manatın dəyəri dəyişmir, sadəcə onu manat, qəpik və ya dollarla ifadə edirsiniz. Eynilə `65` ədədi onluqda `65`, ikilikdə `01000001`, onaltılıqda `0x41`, ASCII cədvəlində isə `'A'` hərfidir — dəyər eynidir, yalnız yazılış forması dəyişir.

### Çevirmə Axını Diaqramı

```text
  Mətn ('AZ') --[UTF-8 / ASCII]--> Baytlar (0x41, 0x5A) --[Base64]--> 'QVo='
                                          |
                                          v
                           [Endianness: 0x1234]
                        Little Endian: 34 12 (x86_64)
                        Big Endian:    12 34 (Şəbəkə)
```

<!-- section:subtopic-binary -->
## 1. İkilik Say Sistemi (Binary — Əsas 2)

**Binary** yalnız iki rəqəmdən (`0` və `1`) ibarətdir. Hər mövqe 2-nin qüvvətidir ($2^0, 2^1, 2^2, \dots, 2^7$). Məsələn `0b00101010` = $32 + 8 + 2 = 42$.

### Əmr nümunəsi və parametrlərin izahı

```bash
python3 -c "n = 42; print(format(n, '08b'))"
```
- `-c`: Python ifadəsini birbaşa icra edir.
- `format(n, '08b')`: `n` ədədini minimum `8` simvol uzunluğunda, əvvəli sıfırlarla doldurulmuş ikilik (`b`) sətirə çevirir.

**Nümunə çıxış:**
```text
00101010
```

**Praktik yoxlama:** `python3 -c "print(int('11111111', 2))"` icra edib nəticənin `255` olduğunu yoxlayın.

<!-- section:subtopic-hex -->
## 2. Onaltılıq Say Sistemi (Hexadecimal — Əsas 16)

**Hex** `0–9` və `A–F` (`10–15`) simvollarından istifadə edir. Bir hex rəqəmi **4 bitə (nibble)**, iki hex rəqəmi isə **1 bayta (8 bit)** bərabərdir. Buna görə yaddaş ünvanları (`0x7fff...`) və bayt dump-ları həmişə hex ilə göstərilir.

### Əmr nümunəsi və parametrlərin izahı

```bash
printf 'Cyber' | xxd -p -c 16
```
- `printf 'Cyber'`: Yeni sətir əlavə etmədən `Cyber` mətnini çıxışa verir.
- `xxd`: Faylı və ya axını hex formatında göstərən alət.
- `-p` (`-ps`): Yalnız xalis hex simvollarını (`plain`) çap edir.
- `-c 16`: Hər sətirdə maksimum 16 bayt göstərir.

**Nümunə çıxış:**
```text
4379626572
```

**Praktik yoxlama:** `echo -n '4379626572' | xxd -r -p` yazaraq hex-dən mətnə qayıdışı yoxlayın.

<!-- section:subtopic-octal -->
## 3. Səkkizlik Say Sistemi (Octal — Əsas 8)

**Octal** `0–7` rəqəmlərindən ibarətdir; hər rəqəm **3 biti** təmsil edir. Linux-da fayl icazələri (`rwx` = 3 bit) məhz oktal ilə yazılır: `r=4`, `w=2`, `x=1`, məsələn `chmod 750` = `rwxr-x---`.

### Əmr nümunəsi və parametrlərin izahı

```bash
stat -c '%a %A %n' /etc/passwd
```
- `stat`: Faylın metadatasını göstərir.
- `-c '%a %A %n'`: Xüsusi format — `%a` oktal icazə (`644`), `%A` simvolik icazə (`-rw-r--r--`), `%n` fayl adı.

**Nümunə çıxış:**
```text
644 -rw-r--r-- /etc/passwd
```

**Praktik yoxlama:** `python3 -c "print(oct(0b111101000))"` ilə `rwxr-x---` dəyərinin `0o750` olduğunu yoxlayın.

<!-- section:subtopic-ascii -->
## 4. ASCII (American Standard Code for Information Interchange)

**ASCII** `0–127` aralığında (7 bit) ingilis hərflərini, rəqəmləri və idarə simvollarını (`\n` = `0x0a`, `A` = `0x41`, `a` = `0x61`) kodlaşdırır.

### Əmr nümunəsi və parametrlərin izahı

```bash
python3 -c "print(ord('A'), chr(97))"
```
- `ord('A')`: Simvolun Unicode/ASCII rəqəm kodunu qaytarır (`65`).
- `chr(97)`: Rəqəm kodunu simvola çevirir (`'a'`).

**Nümunə çıxış:**
```text
65 a
```

**Praktik yoxlama:** `man ascii` və ya Python ilə `0x41` ilə `0x61` arasındakı fərqin (`32`) böyük-kiçik hərf biti olduğunu görün.

<!-- section:subtopic-utf8 -->
## 5. UTF-8 (Dəyişən Uzunluqlu Unicode Kodlaşdırması)

**UTF-8** dünya əlifbalarını (o cümlədən Azərbaycan `ə, ö, ü, ğ, ş, ç, ı` hərflərini) 1-dən 4 bayta qədər kodlaşdırır. ASCII simvolları UTF-8-də yenə 1 bayt tutur (geriyə uyğunluq), lakin `'ə'` simvolu 2 bayt (`0xc9 0x99`) tutur.

### Əmr nümunəsi və parametrlərin izahı

```bash
python3 -c "s = 'ə'; b = s.encode('utf-8'); print(len(b), b.hex(' '))"
```
- `.encode('utf-8')`: Mətni UTF-8 bayt ardıcıllığına çevirir.
- `.hex(' ')`: Hər baytı boşluqla ayrılmış hex kimi çap edir.

**Nümunə çıxış:**
```text
2 c9 99
```

**Praktik yoxlama:** `len('Təhlükə')` ilə `len('Təhlükə'.encode('utf-8'))` fərqini yoxlayın.

<!-- section:subtopic-base64 -->
## 6. Base64 Kodlaşdırması

**Base64** 3 baytı (24 biti) 4 ədəd 6-bitlik çap oluna bilən simvola (`A-Z, a-z, 0-9, +, /`) bölür. Sonluqda bayt sayı 3-ə bölünmədikdə `=` (padding) əlavə olunur. **Diqqət:** Base64 şifrələmə (encryption) DEYİL — açarsız hər kəs tərəfindən geri çevrilir!

### Əmr nümunəsi və parametrlərin izahı

```bash
printf 'CyberLab' | base64 -w 0
```
- `base64`: Standart girişi Base64 ilə kodlayır (`-d` parametrini versəniz deşifrə/decode edər).
- `-w 0`: Çıxışı 76 simvoldan bir sətrə bölməməyi (`wrap=0`) əmr edir.

**Nümunə çıxış:**
```text
Q3liZXJMYWI=
```

**Praktik yoxlama:** `echo 'Q3liZXJMYWI=' | base64 -d` ilə orijinal mətni bərpa edin.

<!-- section:subtopic-endianness -->
## 7. Bayt Sıralaması (Endianness)

Çoxbaytlı ədədin (məs. 32-bit `0x12345678`) yaddaşda yerləşdirilməsinin iki yolu var:
- **Little Endian (x86/x86_64):** Ən kiçik bayt əvvəl yazılır (`78 56 34 12`).
- **Big Endian (Şəbəkə / Network Byte Order):** Ən böyük bayt əvvəl yazılır (`12 34 56 78`).

### Əmr nümunəsi və parametrlərin izahı

```bash
python3 -c "import struct; print(struct.pack('<I', 0x12345678).hex(' '), struct.pack('>I', 0x12345678).hex(' '))"
```
- `struct.pack('<I', ...)`: `<` Little Endian, `I` işarəsiz 32-bit tam ədəd (`unsigned int`).
- `struct.pack('>I', ...)`: `>` Big Endian formatı.

**Nümunə çıxış:**
```text
78 56 34 12 12 34 56 78
```

**Praktik yoxlama:** `lscpu | grep -i byte` əmri ilə prosessorun bayt sıralamasını yoxlayın.

<!-- section:troubleshooting -->
## Tipik Səhvlər və Nasazlıq Axtarışı (Troubleshooting)

1. **`base64: invalid input` xətası:** Sətrin sonunda boşluq/yeni sətir və ya URL-safe Base64 (`-` və `_`) işlənmiş ola bilər; `-d` əvvəl `tr '_-' '/+'` tətbiq edin və ya Python `base64.urlsafe_b64decode` istifadə edin.
2. **Mojibake (qəribə simvollar):** UTF-8 baytlarının ISO-8859-1/Latin-1 kimi oxunması nəticəsində yaranır.
3. **Buffer overflow payload-da ünvan tərsinə çevrilməyib:** x86_64 Little Endian olduğu üçün `0xdeadbeef` yaddaşda `\xef\xbe\xad\xde` kimi yazılmalıdır.

<!-- section:security -->
## Hücum Baxışı, Aşkarlama və Müdafiə

- **Hücum baxışı (Red Team):** Hücumçular WAF/IDS imzalarından yayınmaq üçün əmrləri Base64 (`powershell -enc ...`), Hex və ya URL kodlaşdırması ilə gizlədir (obfuscation); həmçinin Unicode homoglyph və UTF-8 overlong/normalization fərqlərindən filtrasiya yayınmasında istifadə edirlər.
- **Aşkarlama (Blue Team):** Loglarda `-enc`, `base64 -d`, `xxd -r` və yüksək entropiyalı Base64 sətirlərini aşkarlayıb avtomatik dekod etmək (de-obfuscation).
- **Müdafiə (Hardening):** Təhlükəsizlik yoxlamalarını dekodlaşdırmadan sonra (canonicalized input üzərində) aparmaq; heç vaxt Base64-ü gizlilik və ya parol qoruması kimi istifadə etməmək.

<!-- section:lab -->
## Praktiki Lab və CTF Tapşırığı

- **Lab:** `/workspace/conversions.json` faylına aşağıdakı çevirmələri yazın:
  - `dec_213_bin`: 213 ədədinin 8-bit ikilik forması (`"11010101"`)
  - `hex_cafe_int`: `"0xCAFE"` onaltılıq ədədinin onluq tam ədəd dəyəri
  - `little_endian_hex`: `0x11223344` ədədinin 32-bit Little Endian hex forması (`"44332211"`)
- **CTF:** `/workspace/encoded_msg.txt` faylında yerləşən çoxqat kodlanmış mesajı (Base64 -> Hex -> ASCII) açıb nəticəni `/workspace/decoded.txt` faylına yazın.

<!-- section:summary -->
## Xülasə və Rəsmi Mənbələr

- Binary (2), Octal (8), Hex (16) eyni ədədin fərqli yazılışlarıdır.
- Base64 kodlaşdırmadır, şifrələmə deyil.
- x86_64 Little Endian, şəbəkə protokolları isə Big Endian istifadə edir.
- **Rəsmi mənbələr:** RFC 4648 (Base16, Base32, Base64), RFC 3629 (UTF-8), Python `struct` & `base64` sənədləri.
- **Yoxlanma tarixi:** `2026-12-24`
