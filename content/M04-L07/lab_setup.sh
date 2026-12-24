#!/bin/bash
set -eu
mkdir -p /lab/fixtures
cat <<'C' > /tmp/asm_gate.c
#include <stdio.h>
#include <stdlib.h>

__attribute__((noinline))
int check_pin(int pin) {
    if (pin == 0x539) {
        return 1;
    }
    return 0;
}

int main(int argc, char **argv) {
    if (argc != 2) {
        puts("Istifade: asm_gate <PIN>");
        return 1;
    }
    int p = atoi(argv[1]);
    if (check_pin(p)) {
        puts("CYBERLAB-ASM-CMP-1337-2026");
        return 0;
    }
    puts("Yanlis PIN");
    return 1;
}
C
gcc -O0 /tmp/asm_gate.c -o /lab/fixtures/asm_gate
rm -f /tmp/asm_gate.c
