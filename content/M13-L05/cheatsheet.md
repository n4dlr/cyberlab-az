    # M13-L05: Threat hunting — Cheat Sheet

    | Əmr / Konsept | Təyinat |
    |---|---|
    | `ls -la /lab/fixtures` | Laboratoriya süni dataset fayllarını göstər |
    | `jq -r '.[] | select(.interval_std_sec < 2.0) | .host' /lab/fixtures/beacon_stats.json` | Əsas analiz əmri |
    | `cat /lab/workspace/answer.txt` | Yazılmış cavabı yoxla |

    ## Əsas Terminlər
    - **hipotez**
- **baseline**
- **stacking**
- **beaconing**
- **nəticənin qaydaya çevrilməsi**
