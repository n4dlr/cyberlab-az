    # M10-L03: Windows telemetriyası — Cheat Sheet

    | Əmr / Konsept | Təyinat |
    |---|---|
    | `ls -la /lab/fixtures` | Laboratoriya süni dataset fayllarını göstər |
    | `jq -r '.[] | select(.event_id==1 and .child=="powershell.exe") | .parent' /lab/fixtures/sysmon.json` | Əsas analiz əmri |
    | `cat /lab/workspace/answer.txt` | Yazılmış cavabı yoxla |

    ## Əsas Terminlər
    - **Sysmon**
- **process tree**
- **parent-child**
- **network events**
- **4104**
- **LSASS monitorinqi**
