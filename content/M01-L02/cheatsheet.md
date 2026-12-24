# M01-L02 Cheat Sheet — Mətn emalı

| Əmr | Parametrlər | Məqsəd |
|---|---|---|
| `cat -n fayl` | `-n` sətir nömrəsi | Fayl məzmunu |
| `grep -E -i -n 'pat' fayl` | `-E` regex, `-i` case-insensitive, `-n` sətir | Axtarış |
| `grep -Eo 'regex' fayl` | `-o` yalnız uyğun hissə | Token/IP çıxarma |
| `sed -E 's/a/b/g' fayl` | `s` əvəzlə, `g` bütün sətir | Mətn dəyişimi |
| `awk -F: '$3>=1000{print $1}'` | `-F` ayırıcı, `$N` sütun | Sütun analizi |
| `cut -d: -f1,7` | `-d` ayırıcı, `-f` sahələr | Sütun kəsmə |
| `sort \| uniq -c \| sort -nr` | `-n` ədədi, `-r` tərs, `-c` say | Top statistikası |
