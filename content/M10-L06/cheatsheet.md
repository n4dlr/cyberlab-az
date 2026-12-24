    # M10-L06: Sorğu dili və dashboard — Cheat Sheet

    | Əmr / Konsept | Təyinat |
    |---|---|
    | `ls -la /lab/fixtures` | Laboratoriya süni dataset fayllarını göstər |
    | `jq -r 'group_by(.host) | map({host:.[0].host, n:length}) | sort_by(.n) | last.host' /lab/fixtures/events.json` | Əsas analiz əmri |
    | `cat /lab/workspace/answer.txt` | Yazılmış cavabı yoxla |

    ## Əsas Terminlər
    - **filtr**
- **aqreqasiya**
- **vaxt pəncərəsi**
- **join məntiqi**
- **vizualizasiya**
- **hesabat**
