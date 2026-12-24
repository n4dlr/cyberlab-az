#!/bin/bash
set -eu
mkdir -p /lab/fixtures
cat <<'C' > /lab/fixtures/debug_target.c
#include <stdio.h>
#include <string.h>

void check_vault(void) {
    volatile unsigned int secret_num = 0x1337CAFE;
    char vault_flag[48];
    snprintf(vault_flag, sizeof(vault_flag), "%s", "CYBERLAB-C-GDB-MEM-2026");
    (void)secret_num;
    puts("Vault checked.");
}

int main(void) {
    check_vault();
    return 0;
}
C
