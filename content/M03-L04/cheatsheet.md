# M03-L04 Cheat Sheet — PowerShell

| Əmr / Anlayış | İzah |
|---|---|
| `Get-Process \| Where-Object CPU -gt 10` | Obyekt əsaslı pipeline |
| `Get-Service \| Select-Object Name, Status` | Xassələrin seçilməsi |
| `Get-WinEvent -FilterHashtable @{Id=4104}` | ScriptBlock Logging yoxlaması |
| `powershell -Enc <UTF16LE_B64>` | UTF-16LE Base64 kodlu əmr |
| `5985 / 5986` | WinRM HTTP / HTTPS portları |
| **Constrained Language Mode** | Təhlükəli .NET/API çağırışlarının məhdudlaşdırılması |
