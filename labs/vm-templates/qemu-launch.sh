#!/usr/bin/env bash
set -euo pipefail

# CyberLab AZ — İzolyasiyalı QEMU/KVM başlatma skripti
# Usage: ./labs/vm-templates/qemu-launch.sh <disk.qcow2> [ram_mb] [vcpus]
# Qeyd: snapshot=on (baza obraz dəyişmir) və restrict=on (internet/host əlçatmaz).

DISK_IMG="${1:-}"
RAM_MB="${2:-512}"
VCPUS="${3:-1}"

if [[ -z "${DISK_IMG}" || ! -f "${DISK_IMG}" ]]; then
  echo "Usage: $0 <disk.qcow2> [ram_mb] [vcpus]" >&2
  exit 1
fi

KVM_ARGS=()
if [[ -r /dev/kvm && -w /dev/kvm ]]; then
  KVM_ARGS=(-enable-kvm -cpu host)
fi

exec qemu-system-x86_64 \
  "${KVM_ARGS[@]}" \
  -m "${RAM_MB}" \
  -smp "${VCPUS}" \
  -drive "file=${DISK_IMG},format=qcow2,if=virtio,snapshot=on" \
  -netdev user,id=net0,restrict=on \
  -device virtio-net-pci,netdev=net0 \
  -display none \
  -serial mon:stdio
