import { Terminal } from '@xterm/xterm';
import { FitAddon } from '@xterm/addon-fit';
import '@xterm/xterm/css/xterm.css';

document.addEventListener('DOMContentLoaded', () => {
    const container = document.getElementById('xterm-container');
    if (!container) return;

    const ticketUrl = container.dataset.ticketUrl;
    const statusBadge = document.getElementById('terminal-status');
    const countdownEl = document.getElementById('lab-ttl-countdown');

    if (countdownEl && countdownEl.dataset.expiresAt) {
        const expiresAtMs = new Date(countdownEl.dataset.expiresAt).getTime();
        const updateTimer = () => {
            const diff = Math.max(0, Math.floor((expiresAtMs - Date.now()) / 1000));
            const mins = String(Math.floor(diff / 60)).padStart(2, '0');
            const secs = String(diff % 60).padStart(2, '0');
            countdownEl.textContent = `${mins}:${secs}`;
        };
        updateTimer();
        setInterval(updateTimer, 1000);
    }

    if (!ticketUrl) return;

    const term = new Terminal({
        cursorBlink: true,
        fontSize: 14,
        fontFamily: 'ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace',
        theme: {
            background: '#020617',
            foreground: '#e2e8f0',
            cursor: '#38bdf8',
        },
    });
    const fitAddon = new FitAddon();
    term.loadAddon(fitAddon);
    term.open(container);
    fitAddon.fit();

    let socket = null;

    const connectTerminal = async () => {
        if (statusBadge) statusBadge.textContent = 'Qoşulur...';
        try {
            const res = await fetch(ticketUrl, {
                headers: { Accept: 'application/json' },
                credentials: 'same-origin',
            });
            if (!res.ok) {
                throw new Error(`HTTP ${res.status}`);
            }
            const data = await res.json();
            const proto = window.location.protocol === 'https:' ? 'wss:' : 'ws:';
            const wsUrl = `${proto}//${window.location.host}${data.ws_path}`;

            socket = new WebSocket(wsUrl);
            socket.onopen = () => {
                if (statusBadge) statusBadge.textContent = 'Bağlıdır (Connected)';
                term.writeln('\x1b[36m[CyberLab AZ] İzolyasiyalı lab terminalına qoşuldunuz.\x1b[0m');
                socket.send(JSON.stringify({ type: 'resize', cols: term.cols, rows: term.rows }));
            };
            socket.onmessage = (event) => {
                term.write(event.data);
            };
            socket.onclose = () => {
                if (statusBadge) statusBadge.textContent = 'Bağlantı kəsildi';
                term.writeln('\r\n\x1b[33m[Terminal sessiyası bağlandı]\x1b[0m');
            };
            socket.onerror = () => {
                if (statusBadge) statusBadge.textContent = 'Bağlantı xətası';
            };
        } catch (err) {
            if (statusBadge) statusBadge.textContent = 'Xəta';
            term.writeln(`\r\nTerminal bileti alına bilmədi: ${err.message}`);
        }
    };

    term.onData((data) => {
        if (socket && socket.readyState === WebSocket.OPEN) {
            socket.send(data);
        }
    });

    window.addEventListener('resize', () => {
        fitAddon.fit();
        if (socket && socket.readyState === WebSocket.OPEN) {
            socket.send(JSON.stringify({ type: 'resize', cols: term.cols, rows: term.rows }));
        }
    });

    const reconnectBtn = document.getElementById('terminal-reconnect');
    if (reconnectBtn) {
        reconnectBtn.addEventListener('click', () => {
            if (socket) socket.close();
            connectTerminal();
        });
    }

    connectTerminal();
});
