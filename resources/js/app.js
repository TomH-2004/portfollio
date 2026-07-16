// ─── Project accordion ───
document.querySelectorAll('.project-header').forEach(header => {
    header.addEventListener('click', () => {
        header.closest('.terminal-card').classList.toggle('is-open');
    });
});

// ─── Chat widget ───
const chatToggle  = document.getElementById('chat-toggle');
const chatPanel   = document.getElementById('chat-panel');
const chatClose   = document.getElementById('chat-close');
const chatCallout = document.getElementById('chat-callout');
const iconChat    = document.getElementById('icon-chat');
const iconClose   = document.getElementById('icon-close');

function openChat() {
    chatPanel.classList.add('is-open');
    chatPanel.setAttribute('aria-hidden', 'false');
    iconChat.classList.add('hidden');
    iconClose.classList.remove('hidden');
    chatCallout.style.opacity = '0';
    chatCallout.style.pointerEvents = 'none';
}

function closeChat() {
    chatPanel.classList.remove('is-open');
    chatPanel.setAttribute('aria-hidden', 'true');
    iconChat.classList.remove('hidden');
    iconClose.classList.add('hidden');
}

if (chatToggle) {
    chatToggle.addEventListener('click', () => {
        chatPanel.classList.contains('is-open') ? closeChat() : openChat();
    });
    chatClose.addEventListener('click', closeChat);
    setTimeout(() => {
        chatCallout.style.transition = 'opacity 0.6s ease';
        chatCallout.style.opacity = '0';
        chatCallout.style.pointerEvents = 'none';
    }, 7000);

    // ── Cara streaming chat ──────────────────────────────────────────
    const messagesEl  = document.getElementById('chat-messages');
    const inputEl     = document.getElementById('chat-input-field');
    const sendBtn     = document.getElementById('chat-send-btn');
    const CARA_URL    = 'http://127.0.0.1:8002/chat';
    const history     = [];

    function scrollBottom() {
        messagesEl.scrollTop = messagesEl.scrollHeight;
    }

    function renderMarkdown(text) {
        return text
            .replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;')
            .replace(/\*\*(.+?)\*\*/g, '<strong>$1</strong>')
            .replace(/^[\*\-] (.+)/gm, '&bull; $1')
            .replace(/\n/g, '<br>');
    }

    function appendMsg(text, cls) {
        const el = document.createElement('div');
        el.className = `chat-msg ${cls}`;
        el.innerHTML = renderMarkdown(text);
        messagesEl.appendChild(el);
        scrollBottom();
        return el;
    }

    function appendSources(sources) {
        if (!sources.length) return;
        const el = document.createElement('div');
        el.className = 'chat-sources';
        el.textContent = '// ' + sources.join(', ');
        messagesEl.appendChild(el);
        scrollBottom();
    }

    function setDisabled(val) {
        inputEl.disabled = val;
        sendBtn.disabled = val;
    }

    async function sendMessage() {
        const query = inputEl.value.trim();
        if (!query) return;

        inputEl.value = '';
        appendMsg(query, 'chat-msg-user');
        history.push({ role: 'user', content: query });

        const typingEl = document.createElement('div');
        typingEl.className = 'chat-typing';
        typingEl.textContent = '...';
        messagesEl.appendChild(typingEl);
        scrollBottom();
        setDisabled(true);

        const assistantEl = document.createElement('div');
        assistantEl.className = 'chat-msg chat-msg-assistant';
        let responseText = '';

        try {
            const res = await fetch(CARA_URL, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ query, history: history.slice(0, -1) }),
            });

            if (!res.ok) throw new Error(`HTTP ${res.status}`);

            typingEl.remove();
            messagesEl.appendChild(assistantEl);

            const reader = res.body.getReader();
            const decoder = new TextDecoder();
            let buf = '';

            while (true) {
                const { done, value } = await reader.read();
                if (done) break;
                buf += decoder.decode(value, { stream: true });
                const lines = buf.split('\n');
                buf = lines.pop();
                for (const line of lines) {
                    if (!line.startsWith('data: ')) continue;
                    const data = JSON.parse(line.slice(6));
                    if (data.token) {
                        responseText += data.token;
                        assistantEl.innerHTML = renderMarkdown(responseText);
                        scrollBottom();
                    }
                    if (data.done) {
                        appendSources(data.sources || []);
                        history.push({ role: 'assistant', content: responseText });
                    }
                }
            }
        } catch (err) {
            typingEl.remove();
            appendMsg('⚠ Could not reach Cara API. Make sure the server is running.', 'chat-msg-assistant');
        }

        setDisabled(false);
        inputEl.focus();
    }

    sendBtn.addEventListener('click', sendMessage);
    inputEl.addEventListener('keydown', e => { if (e.key === 'Enter') sendMessage(); });
}

// ─── Cellular automaton (Conway's Game of Life) ───
(function () {
    const canvas = document.getElementById('ca-canvas');
    if (!canvas) return;
    const ctx = canvas.getContext('2d');

    const CELL     = 12;      // px per cell - slightly larger so patterns read clearly
    const INTERVAL = 150;     // ms between steps - slower, more contemplative
    const DENSITY  = 0.08;    // sparse initial seeding

    let cols, rows;
    let grid, next;
    let vignette;             // cached radial gradient, rebuilt on resize
    let lastStep = 0;
    let rafId;

    // ── Initialise / resize ──────────────────────────────────────────
    function resize() {
        canvas.width  = window.innerWidth;
        canvas.height = window.innerHeight;
        cols = Math.ceil(canvas.width  / CELL);
        rows = Math.ceil(canvas.height / CELL);
        grid = new Uint8Array(cols * rows);
        next = new Uint8Array(cols * rows);
        for (let i = 0; i < grid.length; i++) {
            grid[i] = Math.random() < DENSITY ? 1 : 0;
        }

        // Vignette: background colour fades from centre outward so the CA
        // lives at the edges and doesn't overwhelm the content area.
        const cx = canvas.width  / 2;
        const cy = canvas.height / 2;
        const inner = Math.min(canvas.width, canvas.height) * 0.15;
        const outer = Math.max(canvas.width, canvas.height) * 0.72;
        vignette = ctx.createRadialGradient(cx, cy, inner, cx, cy, outer);
        vignette.addColorStop(0,    'rgba(8, 11, 18, 0.92)');
        vignette.addColorStop(0.45, 'rgba(8, 11, 18, 0.60)');
        vignette.addColorStop(1,    'rgba(8, 11, 18, 0)');
    }

    // ── Count live neighbours (toroidal wrap) ────────────────────────
    function neighbours(r, c) {
        const r0 = (r - 1 + rows) % rows, r1 = (r + 1) % rows;
        const c0 = (c - 1 + cols) % cols, c1 = (c + 1) % cols;
        return (
            (grid[r0 * cols + c0] > 0) + (grid[r0 * cols + c ] > 0) + (grid[r0 * cols + c1] > 0) +
            (grid[r  * cols + c0] > 0) +                               (grid[r  * cols + c1] > 0) +
            (grid[r1 * cols + c0] > 0) + (grid[r1 * cols + c ] > 0) + (grid[r1 * cols + c1] > 0)
        );
    }

    // ── One simulation step ──────────────────────────────────────────
    function step() {
        for (let r = 0; r < rows; r++) {
            for (let c = 0; c < cols; c++) {
                const n   = neighbours(r, c);
                const cur = grid[r * cols + c];
                if (cur > 0) {
                    // Survival: 2 or 3 neighbours → age increments, capped at 200
                    next[r * cols + c] = (n === 2 || n === 3) ? Math.min(cur + 1, 200) : 0;
                } else {
                    // Birth: exactly 3 neighbours
                    next[r * cols + c] = n === 3 ? 1 : 0;
                }
            }
        }
        // Swap buffers
        const tmp = grid; grid = next; next = tmp;
    }

    // ── Render ───────────────────────────────────────────────────────
    function render() {
        ctx.fillStyle = '#080b12';
        ctx.fillRect(0, 0, canvas.width, canvas.height);

        for (let r = 0; r < rows; r++) {
            for (let c = 0; c < cols; c++) {
                const age = grid[r * cols + c];
                if (!age) continue;

                let rgb, alpha;
                if (age === 1) {
                    rgb = '168, 85, 247'; alpha = 0.40;   // birth flash
                } else if (age < 5) {
                    rgb = '124, 58, 237'; alpha = 0.13;   // settling
                } else if (age < 20) {
                    rgb = '109, 40, 217'; alpha = 0.07;   // established
                } else {
                    rgb = '76,  29, 149'; alpha = 0.04;   // ancient
                }

                ctx.fillStyle = `rgba(${rgb}, ${alpha})`;
                ctx.fillRect(c * CELL, r * CELL, CELL - 1, CELL - 1);
            }
        }

        // Vignette - suppresses the CA in the centre, lets it breathe at the edges
        ctx.fillStyle = vignette;
        ctx.fillRect(0, 0, canvas.width, canvas.height);
    }

    // ── Animation loop ───────────────────────────────────────────────
    function animate(ts) {
        if (ts - lastStep >= INTERVAL) {
            step();
            lastStep = ts;
        }
        render();
        rafId = requestAnimationFrame(animate);
    }

    // ── Resize (debounced) ───────────────────────────────────────────
    let resizeTimer;
    window.addEventListener('resize', () => {
        clearTimeout(resizeTimer);
        resizeTimer = setTimeout(() => {
            cancelAnimationFrame(rafId);
            resize();
            lastStep = 0;
            rafId = requestAnimationFrame(animate);
        }, 200);
    });

    // ── Reduced-motion: single static frame, no animation ────────────
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        resize();
        render();
        return;
    }

    resize();
    requestAnimationFrame(animate);
})();
