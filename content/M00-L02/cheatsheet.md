# M00-L02 Cheat Sheet — Say sistemləri və kodlaşdırma

| Əməliyyat | Komanda / Python | Nəticə |
|---|---|---|
| Onluq -> Binary (8-bit) | `python3 -c "print(format(42, '08b'))"` | `00101010` |
| Mətn -> Hex | `printf 'AZ' \| xxd -p` | `415a` |
| Hex -> Mətn | `printf '415a' \| xxd -r -p` | `AZ` |
| Mətn -> Base64 | `printf 'AZ' \| base64 -w 0` | `QVo=` |
| Base64 -> Mətn | `printf 'QVo=' \| base64 -d` | `AZ` |
| Little Endian 32-bit | `struct.pack('<I', 0x12345678)` | `b'\x78\x56\x34\x12'` |
| Big Endian 32-bit | `struct.pack('>I', 0x12345678)` | `b'\x12\x34\x56\x78'` |
