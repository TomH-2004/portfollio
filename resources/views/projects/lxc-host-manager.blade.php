<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>LXC Host Manager — Tom Heddle</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        /* ─── Demo terminal ─── */
        .demo-terminal {
            background: var(--color-bg-terminal);
            border: 1px solid #3b0764;
            box-shadow: 0 0 60px rgba(124,58,237,.18);
            overflow: hidden;
        }
        .demo-statusbar {
            display: flex;
            align-items: center;
            gap: 1.5rem;
            padding: .45rem 1rem;
            background: #060910;
            border-bottom: 1px solid var(--color-border);
            font-family: var(--font-mono);
            font-size: .65rem;
            color: #4b5563;
        }
        .demo-output {
            height: 380px;
            overflow-y: auto;
            padding: 1.25rem 1.5rem;
            font-family: var(--font-mono);
            font-size: .8rem;
            line-height: 1.9;
        }
        .demo-output::-webkit-scrollbar { width: 4px; }
        .demo-output::-webkit-scrollbar-track { background: transparent; }
        .demo-output::-webkit-scrollbar-thumb { background: #3b0764; border-radius: 2px; }
        .demo-input-row {
            display: flex;
            align-items: center;
            gap: .5rem;
            padding: .7rem 1.5rem;
            border-top: 1px solid var(--color-border);
            background: #060910;
        }
        .demo-prompt-label {
            font-family: var(--font-mono);
            font-size: .8rem;
            color: #a855f7;
            white-space: nowrap;
            flex-shrink: 0;
        }
        .demo-input {
            flex: 1;
            background: transparent;
            border: none;
            outline: none;
            font-family: var(--font-mono);
            font-size: .8rem;
            color: #f0f0f0;
            caret-color: #22d3a0;
            min-width: 0;
        }
        .demo-run-btn {
            font-family: var(--font-mono);
            font-size: .7rem;
            padding: .28rem .7rem;
            background: rgba(124,58,237,.2);
            color: #a855f7;
            border: 1px solid #3b0764;
            cursor: pointer;
            transition: background .2s;
            flex-shrink: 0;
        }
        .demo-run-btn:hover { background: rgba(124,58,237,.4); }
        .demo-suggestions {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: .45rem;
            padding: .65rem 1.5rem;
            border-top: 1px solid var(--color-border);
            background: #060910;
        }
        .demo-suggestion {
            font-family: var(--font-mono);
            font-size: .64rem;
            padding: .22rem .55rem;
            background: rgba(124,58,237,.08);
            color: #6d28d9;
            border: 1px solid rgba(59,7,100,.6);
            cursor: pointer;
            transition: all .15s;
            white-space: nowrap;
        }
        .demo-suggestion:hover {
            background: rgba(124,58,237,.2);
            color: #a855f7;
            border-color: #6d28d9;
        }
        /* ─── Output colours ─── */
        .lxc-routing { color: #a855f7; }
        .lxc-step    { color: #22d3a0; }
        .lxc-ok      { color: #22d3a0; font-weight: 600; }
        .lxc-warn    { color: #fbbf24; }
        .lxc-err     { color: #f87171; }
        .lxc-val     { color: #c084fc; }
        .lxc-indent  { padding-left: 2.4rem; display: block; color: #6b7280; font-size: .75rem; }

        /* ─── Mobile ─── */
        @media (max-width: 640px) {
            .demo-statusbar {
                flex-wrap: wrap;
                gap: .3rem 1rem;
                font-size: .6rem;
            }
            .demo-output {
                height: 320px;
                padding: 1rem;
                font-size: .72rem;
                /* long command output / the `list` grid can be wider than the
                   screen — let the terminal scroll sideways rather than clip */
                overflow-x: auto;
            }
            .demo-input-row { padding: .6rem 1rem; gap: .4rem; }
            .demo-prompt-label,
            .demo-input { font-size: .72rem; }
            .demo-run-btn { font-size: .62rem; padding: .28rem .5rem; }
            .demo-suggestions { padding: .55rem 1rem; }
            .demo-suggestion { font-size: .6rem; }
        }
    </style>
</head>
<body>

<canvas id="ca-canvas"></canvas>
<div class="grid-bg"></div>

{{-- ─── Navigation ─── --}}
<nav class="fixed top-0 left-0 right-0 z-50 bg-[#080b12]/80 backdrop-blur-xl border-b border-[#1f2937]">
    <div class="max-w-[1200px] mx-auto px-16 py-5 flex justify-between items-center">
        <a href="/" class="font-mono text-[#a855f7] font-bold tracking-tight text-[1.05rem] no-underline">
            tom<span class="text-[#22d3a0]">@heddle</span><span class="text-[#4b5563]">:~$</span>
        </a>
        <a href="/#projects" class="font-mono text-xs text-[#9ca3af] hover:text-[#c084fc] transition-colors no-underline flex items-center gap-1.5">
            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <polyline points="15 18 9 12 15 6"/>
            </svg>
            back to projects
        </a>
    </div>
</nav>

{{-- ─── Hero ─── --}}
<section class="relative flex items-center px-16 pt-36 pb-16 max-w-[1200px] mx-auto z-[1]">

    <div class="glow-orb w-[420px] h-[420px] top-[8%] right-[-60px]"
         style="background: radial-gradient(circle, rgba(124,58,237,.16), transparent 70%)"></div>

    <div>
        <p class="section-label">00 / project detail</p>
        <h1 class="text-[clamp(2.2rem,5vw,4rem)] font-bold tracking-[-0.02em] leading-[1.1] mb-4">
            LXC <span class="gradient-text">Host Manager</span>
        </h1>
        <p class="text-[1rem] leading-[1.75] text-[#9ca3af] max-w-[600px] mb-6">
            Infrastructure automation system that consumes messages from a RabbitMQ queue and executes
            provisioning scripts on a Linux server — creating containers, configuring networking,
            installing software, and managing SSL certificates entirely through message-driven commands.
        </p>
        <div class="flex gap-2 flex-wrap">
            <span class="tag">Go</span>
            <span class="tag">RabbitMQ</span>
            <span class="tag">LXC</span>
            <span class="tag">Linux</span>
            <span class="tag">iptables</span>
            <span class="tag">certbot</span>
            <span class="tag">Apache2</span>
            <span class="tag">MySQL</span>
        </div>
    </div>
</section>

<div class="purple-divider mx-16"></div>

{{-- ─── Problem ─── --}}
<section class="relative z-[1] px-16 py-20 max-w-[1200px] mx-auto">
    <div class="mb-12">
        <p class="section-label">01 / the problem</p>
        <h2 class="text-[clamp(1.6rem,3vw,2.2rem)] font-bold tracking-[-0.02em]">
            Containerised hosting is <span class="gradient-text">tedious by hand</span>
        </h2>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-start">

        {{-- Prose --}}
        <div class="flex flex-col gap-5 text-[#9ca3af] text-[.95rem] leading-[1.8]">
            <p>
                Running a multi-tenant web hosting platform on Linux containers means repeating
                the same sequence of manual steps every time a new client arrives: clone a
                template container, configure its network interface, update the proxy routing
                table, generate an SSL certificate through Let's Encrypt, and then install
                whatever application stack they need. Do this a dozen times and you've
                introduced a dozen opportunities for inconsistency.
            </p>
            <p>
                Each container also lives in isolation from the others, which is exactly what
                you want for a hosting environment — one tenant can't affect another's file
                system or processes. But isolation doesn't mean homogeneity is free. Without
                automation, containers drift: slightly different permissions here, a missing
                package there, a cert renewed on one host but not another.
            </p>
            <p>
                The answer is to reduce every provisioning action to a single, atomic operation
                — one that runs identically every time, whether triggered by a control panel,
                an API, or a developer's terminal.
            </p>
        </div>

        {{-- Pain-points grid --}}
        <div class="grid grid-cols-1 gap-3">

            <div class="skill-group flex gap-4 items-start">
                <span class="text-[#7c3aed] text-lg leading-none mt-[2px] flex-shrink-0">▸</span>
                <div>
                    <p class="text-[#f0f0f0] font-semibold text-sm mb-1">Provisioning from scratch takes 20+ minutes</p>
                    <p class="text-[#9ca3af] text-xs leading-[1.7]">
                        Cloning a template, writing netplan YAML, pushing it to the container,
                        restarting networking, and verifying connectivity — manually, every time.
                    </p>
                </div>
            </div>

            <div class="skill-group flex gap-4 items-start">
                <span class="text-[#7c3aed] text-lg leading-none mt-[2px] flex-shrink-0">▸</span>
                <div>
                    <p class="text-[#f0f0f0] font-semibold text-sm mb-1">SSL setup is fiddly and frequently wrong</p>
                    <p class="text-[#9ca3af] text-xs leading-[1.7]">
                        Certbot's HTTP-01 challenge requires a correctly configured document root
                        and a reachable <span class="font-mono text-[.72rem]">.well-known/</span> path
                        before it'll issue a cert. One misconfiguration and the whole thing silently fails.
                    </p>
                </div>
            </div>

            <div class="skill-group flex gap-4 items-start">
                <span class="text-[#7c3aed] text-lg leading-none mt-[2px] flex-shrink-0">▸</span>
                <div>
                    <p class="text-[#f0f0f0] font-semibold text-sm mb-1">SFTP access requires coordinating two servers</p>
                    <p class="text-[#9ca3af] text-xs leading-[1.7]">
                        Granting a client SFTP access means creating a user inside the container,
                        opening an SSH port via the LXC proxy, then SSHing into a separate proxy
                        server to write iptables rules and persist them. Four separate systems touched.
                    </p>
                </div>
            </div>

            <div class="skill-group flex gap-4 items-start">
                <span class="text-[#7c3aed] text-lg leading-none mt-[2px] flex-shrink-0">▸</span>
                <div>
                    <p class="text-[#f0f0f0] font-semibold text-sm mb-1">App installs are repetitive and version-sensitive</p>
                    <p class="text-[#9ca3af] text-xs leading-[1.7]">
                        Installing Laravel isn't one command — it's Composer, symlinking, SQLite,
                        migrations, permissions, and restarting PHP-FPM. Every framework has its own
                        multi-step ritual.
                    </p>
                </div>
            </div>

        </div>
    </div>
</section>

<div class="purple-divider mx-16"></div>

{{-- ─── Architecture ─── --}}
<section class="relative z-[1] px-16 py-20 max-w-[1200px] mx-auto">
    <div class="mb-12">
        <p class="section-label">02 / architecture</p>
        <h2 class="text-[clamp(1.6rem,3vw,2.2rem)] font-bold tracking-[-0.02em]">
            How it <span class="gradient-text">works</span>
        </h2>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 items-start">

        <div class="flex flex-col gap-4 text-[#9ca3af] text-[.95rem] leading-[1.8]">
            <p>
                A central <span class="text-[#c084fc] font-mono text-[.85rem]">consumer.go</span> process
                connects to RabbitMQ and listens on the
                <span class="text-[#22d3a0] font-mono text-[.85rem]">lxc_commands</span> queue.
                Incoming messages are space-separated command strings, for example:
            </p>
            <div class="terminal-card">
                <div class="terminal-body" style="min-height:0; padding: .75rem 1.25rem;">
                    <span class="text-[#9ca3af] text-[.75rem]">create name=mysite-co-uk ipv4=10.1.0.24 gateway=10.1.0.1</span>
                </div>
            </div>
            <p>
                The consumer parses the verb and routes to the matching compiled Go binary.
                Each script handles a single concern — from cloning an LXC container template
                to configuring iptables port-forward rules on a proxy server over SSH.
            </p>
            <p>
                Domain names are derived algorithmically from container names
                (<span class="text-[#c084fc] font-mono text-[.82rem]">mysite-co-uk → mysite.co.uk</span>),
                so no manual DNS config is needed during provisioning.
            </p>
        </div>

        {{-- Architecture diagram --}}
        <div class="terminal-card">
            <div class="terminal-titlebar">
                <span class="t-dot t-dot-red"></span>
                <span class="t-dot t-dot-yellow"></span>
                <span class="t-dot t-dot-green"></span>
                <span class="t-filename">architecture / consumer.go</span>
            </div>
            <div class="terminal-body" style="min-height:0; font-size:.72rem; line-height:1.85;">
                <span class="t-comment">// message flow</span>
                <div class="mt-2">
                    <span class="t-hl">RabbitMQ</span><span class="text-[#4b5563]"> (amqp://host:5672)</span>
                </div>
                <div class="pl-4 text-[#374151]">↓  queue: lxc_commands</div>
                <div class="pl-4"><span class="t-success">consumer.go</span><span class="text-[#4b5563]"> — message router</span></div>
                <div class="mt-2 pl-8 text-[#4b5563]">├─ <span class="t-hl">lxcmanagement/</span></div>
                <div class="pl-12 text-[#3b0764] text-[.67rem]">createlxc  deletelxc  lxcaction</div>
                <div class="pl-12 text-[#3b0764] text-[.67rem]">sslgen  sftp</div>
                <div class="pl-8 text-[#4b5563]">├─ <span class="t-hl">lxcinstalls/</span></div>
                <div class="pl-12 text-[#3b0764] text-[.67rem]">laravel  wordpress  codeigniter  bootstrap</div>
                <div class="pl-8 text-[#4b5563]">└─ <span class="t-hl">mysql/</span></div>
                <div class="pl-12 text-[#3b0764] text-[.67rem]">create  delete</div>
                <div class="mt-3">
                    <span class="t-comment">// each script → compiled go binary</span>
                </div>
            </div>
        </div>

    </div>
</section>

<div class="purple-divider mx-16"></div>

{{-- ─── Interactive terminal ─── --}}
<section class="relative z-[1] px-16 py-20 max-w-[1200px] mx-auto">
    <div class="mb-10">
        <p class="section-label">03 / live demo</p>
        <h2 class="text-[clamp(1.6rem,3vw,2.2rem)] font-bold tracking-[-0.02em] mb-2">
            Interactive <span class="gradient-text">terminal</span>
        </h2>
        <p class="text-[#9ca3af] text-sm">
            Simulated consumer — try the suggested commands or type your own.
            Use ↑↓ for history.
        </p>
    </div>

    <div class="demo-terminal">

        {{-- Titlebar --}}
        <div class="terminal-titlebar">
            <span class="t-dot t-dot-red"></span>
            <span class="t-dot t-dot-yellow"></span>
            <span class="t-dot t-dot-green"></span>
            <span class="t-filename">lxc-host-manager / consumer.go</span>
        </div>

        {{-- Status bar --}}
        <div class="demo-statusbar">
            <span class="flex items-center gap-1.5">
                <span style="width:6px;height:6px;border-radius:50%;background:#22d3a0;display:inline-block;box-shadow:0 0 6px #22d3a0;flex-shrink:0"></span>
                consumer: connected
            </span>
            <span>queue: lxc_commands</span>
            <span id="lxc-count">containers: 0</span>
            <span id="lxc-context" style="color:#22d3a0">host</span>
        </div>

        {{-- Output --}}
        <div id="lxc-output" class="demo-output"></div>

        {{-- Input row --}}
        <div class="demo-input-row">
            <span id="lxc-prompt" class="demo-prompt-label">lxc@host:~$</span>
            <input id="lxc-input" type="text" class="demo-input"
                   placeholder="type a command…" autocomplete="off" spellcheck="false" />
            <button id="lxc-run" class="demo-run-btn">run ↵</button>
        </div>

        {{-- Suggestions (rebuilt by JS on host/container switch) --}}
        <div id="lxc-suggestions" class="demo-suggestions">
            <span class="font-mono text-[.62rem] text-[#374151] mr-1 flex-shrink-0">try:</span>
            <button class="demo-suggestion" data-cmd="create name=client-co-uk ipv4=10.1.0.24 gateway=10.1.0.1">create</button>
            <button class="demo-suggestion" data-cmd="enter name=client-co-uk">enter</button>
            <button class="demo-suggestion" data-cmd="laravel name=client-co-uk">laravel</button>
            <button class="demo-suggestion" data-cmd="mysql create name=client-co-uk">mysql create</button>
            <button class="demo-suggestion" data-cmd="sftp enable name=client-co-uk">sftp enable</button>
            <button class="demo-suggestion" data-cmd="sslgen name=client-co-uk">sslgen</button>
            <button class="demo-suggestion" data-cmd="wordpress name=client-co-uk">wordpress</button>
            <button class="demo-suggestion" data-cmd="restart name=client-co-uk">restart</button>
            <button class="demo-suggestion" data-cmd="delete name=client-co-uk">delete</button>
            <button class="demo-suggestion" data-cmd="list">list</button>
            <button class="demo-suggestion" data-cmd="help">help</button>
        </div>

    </div>
</section>

<div class="purple-divider mx-16"></div>

{{-- ─── Tech stack ─── --}}
<section class="relative z-[1] px-16 py-20 max-w-[1200px] mx-auto">
    <div class="mb-12">
        <p class="section-label">04 / tech stack</p>
        <h2 class="text-[clamp(1.6rem,3vw,2.2rem)] font-bold tracking-[-0.02em]">
            Built with <span class="gradient-text">these tools</span>
        </h2>
    </div>

    <div class="grid grid-cols-2 md:grid-cols-3 gap-4">

        <div class="skill-group">
            <p class="font-mono text-[.7rem] text-[#a855f7] tracking-widest uppercase mb-3">Language</p>
            <p class="text-[#f0f0f0] font-semibold mb-1">Go</p>
            <p class="text-[#9ca3af] text-xs leading-[1.6]">Consumer and all provisioning scripts compiled to standalone binaries — no runtime deps on the host.</p>
        </div>

        <div class="skill-group">
            <p class="font-mono text-[.7rem] text-[#a855f7] tracking-widest uppercase mb-3">Message Queue</p>
            <p class="text-[#f0f0f0] font-semibold mb-1">RabbitMQ</p>
            <p class="text-[#9ca3af] text-xs leading-[1.6]">AMQP queue decouples command dispatch from execution, allowing fire-and-forget provisioning requests.</p>
        </div>

        <div class="skill-group">
            <p class="font-mono text-[.7rem] text-[#a855f7] tracking-widest uppercase mb-3">Containers</p>
            <p class="text-[#f0f0f0] font-semibold mb-1">LXC</p>
            <p class="text-[#9ca3af] text-xs leading-[1.6]">Linux containers provisioned from a base template with custom netplan networking per container.</p>
        </div>

        <div class="skill-group">
            <p class="font-mono text-[.7rem] text-[#a855f7] tracking-widest uppercase mb-3">SSL / TLS</p>
            <p class="text-[#f0f0f0] font-semibold mb-1">certbot</p>
            <p class="text-[#9ca3af] text-xs leading-[1.6]">HTTP-01 webroot challenge. Domain auto-derived from container name (e.g. site-co-uk → site.co.uk).</p>
        </div>

        <div class="skill-group">
            <p class="font-mono text-[.7rem] text-[#a855f7] tracking-widest uppercase mb-3">Networking</p>
            <p class="text-[#f0f0f0] font-semibold mb-1">iptables</p>
            <p class="text-[#9ca3af] text-xs leading-[1.6]">PREROUTING / FORWARD rules pushed to a proxy server over SSH for per-container SFTP port-forwards.</p>
        </div>

        <div class="skill-group">
            <p class="font-mono text-[.7rem] text-[#a855f7] tracking-widest uppercase mb-3">Web stack</p>
            <p class="text-[#f0f0f0] font-semibold mb-1">Apache2 + PHP-FPM</p>
            <p class="text-[#9ca3af] text-xs leading-[1.6]">Installed on containers on demand — Laravel, WordPress, or CodeIgniter with a single queue message.</p>
        </div>

    </div>
</section>

<div class="purple-divider mx-16"></div>

{{-- ─── Footer ─── --}}
<footer class="relative z-[1] text-center py-8 px-16 border-t border-[#1f2937]
               font-mono text-[.7rem] text-[#4b5563]">
    <span class="text-[#a855f7]">tom_heddle</span> ·
    built with <span class="text-[#a855f7]">Laravel 12</span> &amp; Tailwind CSS ·
    <span class="text-[#22d3a0]">{{ now()->year }}</span>
</footer>

{{-- ─── Chat Widget ─── --}}
<div id="chat-root">
    <div id="chat-callout" class="chat-callout">
        <p class="font-mono text-xs text-[#22d3a0] whitespace-nowrap">hey, I built this AI too!</p>
        <svg width="28" height="14" viewBox="0 0 28 14" fill="none" aria-hidden="true">
            <path d="M2 7 Q 13 1 26 7" stroke="#a855f7" stroke-width="1.5" stroke-linecap="round"/>
            <path d="M21 3.5 L26 7 L21 10.5" stroke="#a855f7" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" fill="none"/>
        </svg>
    </div>
    <div id="chat-panel" class="chat-panel" aria-hidden="true">
        <div class="chat-header">
            <span class="t-dot t-dot-red"></span>
            <span class="t-dot t-dot-yellow"></span>
            <span class="t-dot t-dot-green"></span>
            <span class="font-mono text-xs text-[#4b5563] ml-2 flex-1">cara --model llama3.2</span>
            <button id="chat-close" class="font-mono text-[#4b5563] hover:text-[#9ca3af] text-sm leading-none transition-colors" aria-label="Close chat">✕</button>
        </div>
        <div id="chat-messages" class="chat-body">
            <div class="chat-msg chat-msg-assistant">
                Hey! I'm Cara, Tom's AI assistant. Ask me about his projects, skills, or how I was built.
            </div>
        </div>
        <div class="chat-footer">
            <input type="text" id="chat-input-field" placeholder="Ask me anything..." class="chat-input-field" autocomplete="off" />
            <button id="chat-send-btn" class="chat-send-btn" aria-label="Send">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/>
                </svg>
            </button>
        </div>
    </div>
    <button id="chat-toggle" class="chat-toggle-btn" aria-label="Open AI chat">
        <svg id="icon-chat" width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
        </svg>
        <svg id="icon-close" width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" class="hidden">
            <line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>
        </svg>
    </button>
</div>

{{-- ─── Interactive terminal script ─── --}}
<script>
(function () {
    'use strict';

    // ─── State ────────────────────────────────────────────────────────
    // containers: Map<name, { ipv4, gateway, status, installed:Set, mysql:bool, sftp:bool, sftpPort:number|null }>
    const containers = new Map();
    let currentContainer = null;   // null = on host, string = inside a container
    let busy = false;
    const history = [];
    let historyIdx = -1;
    let sftpPortCounter = 2220;

    // ─── DOM ──────────────────────────────────────────────────────────
    const outputEl  = document.getElementById('lxc-output');
    const inputEl   = document.getElementById('lxc-input');
    const runBtn    = document.getElementById('lxc-run');
    const promptEl  = document.getElementById('lxc-prompt');
    const countEl   = document.getElementById('lxc-count');
    const contextEl = document.getElementById('lxc-context');
    const suggestEl = document.getElementById('lxc-suggestions');

    // ─── Helpers ──────────────────────────────────────────────────────
    const sleep = ms => new Promise(r => setTimeout(r, ms));

    function esc(str) {
        return String(str ?? '').replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;');
    }

    function line(html) {
        const d = document.createElement('div');
        d.innerHTML = html;
        outputEl.appendChild(d);
        outputEl.scrollTop = outputEl.scrollHeight;
    }

    async function lines(pairs) {
        for (const [ms, html] of pairs) {
            if (ms > 0) await sleep(ms);
            line(html);
        }
    }

    function parseArgs(str) {
        const res = { _: [] };
        (str || '').trim().split(/\s+/).filter(Boolean).forEach(tok => {
            const eq = tok.indexOf('=');
            if (eq > 0) res[tok.slice(0, eq)] = tok.slice(eq + 1);
            else        res._.push(tok);
        });
        return res;
    }

    function toDomain(name) { return (name || '').replace(/-/g, '.'); }
    function rtt(base, spread) { return (base + Math.random() * spread).toFixed(1); }

    // ─── UI state ─────────────────────────────────────────────────────
    function updateUI() {
        if (currentContainer) {
            promptEl.textContent  = `root@${currentContainer}:/#`;
            promptEl.style.color  = '#22d3a0';
            contextEl.textContent = `inside: ${currentContainer}`;
            contextEl.style.color = '#22d3a0';
            const c  = containers.get(currentContainer);
            const gw = c ? c.gateway : '10.1.0.1';
            suggestEl.innerHTML = `
                <span style="font-family:var(--font-mono);font-size:.62rem;color:#374151;margin-right:.25rem;flex-shrink:0">inside&nbsp;${esc(currentContainer)}:</span>
                <button class="demo-suggestion" data-cmd="ping 8.8.8.8">ping 8.8.8.8</button>
                <button class="demo-suggestion" data-cmd="ping ${esc(gw)}">ping gateway</button>
                <button class="demo-suggestion" data-cmd="ip addr">ip addr</button>
                <button class="demo-suggestion" data-cmd="hostname">hostname</button>
                <button class="demo-suggestion" data-cmd="uname -a">uname -a</button>
                <button class="demo-suggestion" data-cmd="ls /home/www">ls /home/www</button>
                <button class="demo-suggestion" data-cmd="exit">exit</button>`;
        } else {
            promptEl.textContent  = 'lxc@host:~$';
            promptEl.style.color  = '#a855f7';
            contextEl.textContent = 'host';
            contextEl.style.color = '#22d3a0';
            suggestEl.innerHTML = `
                <span style="font-family:var(--font-mono);font-size:.62rem;color:#374151;margin-right:.25rem;flex-shrink:0">try:</span>
                <button class="demo-suggestion" data-cmd="create name=client-co-uk ipv4=10.1.0.24 gateway=10.1.0.1">create</button>
                <button class="demo-suggestion" data-cmd="enter name=client-co-uk">enter</button>
                <button class="demo-suggestion" data-cmd="laravel name=client-co-uk">laravel</button>
                <button class="demo-suggestion" data-cmd="mysql create name=client-co-uk">mysql create</button>
                <button class="demo-suggestion" data-cmd="sftp enable name=client-co-uk">sftp enable</button>
                <button class="demo-suggestion" data-cmd="sslgen name=client-co-uk">sslgen</button>
                <button class="demo-suggestion" data-cmd="wordpress name=client-co-uk">wordpress</button>
                <button class="demo-suggestion" data-cmd="restart name=client-co-uk">restart</button>
                <button class="demo-suggestion" data-cmd="delete name=client-co-uk">delete</button>
                <button class="demo-suggestion" data-cmd="list">list</button>
                <button class="demo-suggestion" data-cmd="help">help</button>`;
        }
        suggestEl.querySelectorAll('.demo-suggestion').forEach(btn => {
            btn.addEventListener('click', () => { inputEl.value = btn.dataset.cmd; inputEl.focus(); });
        });
        countEl.textContent = `containers: ${containers.size}`;
    }

    // ─── Validation ───────────────────────────────────────────────────
    function requireName(name, usage) {
        if (!name) { line(`<span class="t-err">error: missing name= argument${usage ? ' — ' + usage : ''}</span>`); return false; }
        return true;
    }
    function requireExists(name) {
        if (!requireName(name)) return false;
        if (!containers.has(name)) { line(`<span class="t-err">error: container '<span class="lxc-val">${esc(name)}</span>' does not exist</span>`); return false; }
        return true;
    }
    function requireRunning(name) {
        if (!requireExists(name)) return false;
        if (containers.get(name).status !== 'running') {
            line(`<span class="t-err">error: '<span class="lxc-val">${esc(name)}</span>' is stopped — try: start name=${esc(name)}</span>`);
            return false;
        }
        return true;
    }

    // ─── Runner ───────────────────────────────────────────────────────
    async function run(cmd) {
        cmd = (cmd || '').trim();
        if (!cmd || busy) return;
        history.unshift(cmd); historyIdx = -1;
        busy = true; inputEl.value = '';

        const pColor = currentContainer ? '#22d3a0' : '#a855f7';
        const pText  = currentContainer ? `root@${currentContainer}:/#` : 'lxc@host:~$';
        line(`<div class="mt-1"><span style="color:${pColor};font-family:var(--font-mono)">${pText}</span> <span class="t-cmd">${esc(cmd)}</span></div>`);

        const parts = cmd.trim().split(/\s+/);
        const verb  = parts[0].toLowerCase();
        const args  = parseArgs(parts.slice(1).join(' '));

        if (currentContainer) await containerDispatch(verb, args, parts);
        else                  await hostDispatch(verb, args);

        busy = false;
    }

    // ─── Host commands ────────────────────────────────────────────────
    async function hostDispatch(verb, args) {
        switch (verb) {
            case 'help':          await cmdHelp();                    break;
            case 'ping':          await cmdPing();                    break;
            case 'list': case 'ps': await cmdList();                 break;
            case 'create':        await cmdCreate(args);              break;
            case 'delete':        await cmdDelete(args);              break;
            case 'start':         await cmdAction('start',   args);   break;
            case 'stop':          await cmdAction('stop',    args);   break;
            case 'restart':       await cmdAction('restart', args);   break;
            case 'enter':         await cmdEnter(args);               break;
            case 'laravel':       await cmdInstall('laravel',      args); break;
            case 'wordpress':     await cmdInstall('wordpress',    args); break;
            case 'codeigniter':   await cmdInstall('codeigniter',  args); break;
            case 'bootstrap':     await cmdInstall('bootstrap',    args); break;
            case 'mysql':         await cmdMysql(args);               break;
            case 'sftp':          await cmdSftp(args);                break;
            case 'sslgen':        await cmdSslgen(args);              break;
            case 'pubswap':       await cmdPubswap(args);             break;
            case 'clear':         outputEl.innerHTML = '';            break;
            default: line(`<span class="t-err">unknown command: ${esc(verb)} — try 'help'</span>`);
        }
    }

    async function cmdHelp() {
        await lines([
            [0,  `<span class="t-hl">LXC Host Manager — available commands</span>`],
            [50, `<span class="t-comment">──────────────────────────────────────────────────────────</span>`],
            [40, `<span style="color:#4b5563">  ping                             test consumer connectivity</span>`],
            [40, `<span style="color:#4b5563">  list | ps                        show all containers &amp; state</span>`],
            [40, `<span style="color:#4b5563">  create  name= ipv4= gateway=    provision new lxc container</span>`],
            [40, `<span style="color:#4b5563">  enter   name=                   attach to container shell</span>`],
            [40, `<span style="color:#4b5563">  delete  name=                   stop and delete container</span>`],
            [40, `<span style="color:#4b5563">  start | stop | restart  name=   container lifecycle</span>`],
            [40, `<span style="color:#4b5563">  laravel | wordpress | codeigniter | bootstrap  name=</span>`],
            [40, `<span style="color:#4b5563">  mysql  create|delete  name=     manage mysql database</span>`],
            [40, `<span style="color:#4b5563">  sftp   enable|disable  name=    manage sftp access</span>`],
            [40, `<span style="color:#4b5563">  sslgen  name=                   (re)generate ssl certificate</span>`],
            [40, `<span style="color:#4b5563">  pubswap name=                   swap public_html directory</span>`],
            [40, `<span style="color:#4b5563">  clear                           clear terminal</span>`],
        ]);
    }

    async function cmdPing() {
        await lines([
            [0,   `<span class="lxc-routing">[*] routing → ping handler</span>`],
            [280, `<span class="lxc-ok">✓ pong — consumer alive  [0ms]</span>`],
        ]);
    }

    async function cmdList() {
        if (containers.size === 0) {
            line(`<span class="t-comment"># no containers — try: create name=mysite-co-uk ipv4=10.1.0.24 gateway=10.1.0.1</span>`);
            return;
        }
        const cols = 'display:grid;grid-template-columns:175px 90px 130px 1fr;font-size:.77rem';
        line(`<div style="${cols};color:#4b5563"><span>NAME</span><span>STATUS</span><span>IP</span><span>INSTALLED</span></div>`);
        line(`<span class="t-comment">────────────────────────────────────────────────────────</span>`);
        for (const [name, c] of containers) {
            const sc = c.status === 'running' ? '#22d3a0' : '#f87171';
            const installed = [...c.installed];
            if (c.mysql) installed.push('mysql');
            if (c.sftp)  installed.push(`sftp:${c.sftpPort}`);
            line(`<div style="${cols}"><span class="lxc-val">${esc(name)}</span><span style="color:${sc}">${esc(c.status)}</span><span style="color:#9ca3af">${esc(c.ipv4)}</span><span style="color:#6b7280">${esc(installed.join(', ') || '—')}</span></div>`);
        }
    }

    async function cmdCreate(args) {
        const name    = args.name;
        const ipv4    = args.ipv4    || '10.1.0.1';
        const gateway = args.gateway || '10.1.0.1';
        if (!requireName(name, 'usage: create name= ipv4= gateway=')) return;
        if (containers.has(name)) {
            line(`<span class="t-err">error: container '<span class="lxc-val">${esc(name)}</span>' already exists</span>`);
            return;
        }
        const domain = toDomain(name);
        await lines([
            [0,   `<span class="lxc-routing">[*] routing → scripts/lxcmanagement/createlxc</span>`],
            [200, `<span class="lxc-step">[+] copying template: dltemplate2026 → <span class="lxc-val">${esc(name)}</span></span>`],
            [950, `<span class="lxc-step">[+] starting container ${esc(name)}</span>`],
            [700, `<span class="lxc-step">[+] generating netplan config</span>`],
            [280, `<span class="lxc-indent">address: ${esc(ipv4)}/24</span>`],
            [180, `<span class="lxc-indent">gateway: ${esc(gateway)}</span>`],
            [480, `<span class="lxc-step">[+] applying network config</span>`],
            [650, `<span class="lxc-step">[+] gateway reachable ✓</span>`],
            [400, `<span class="lxc-step">[+] calling sslgen: <span class="lxc-val">${esc(domain)}</span></span>`],
            [450, `<span class="lxc-indent">detecting apache virtualhost</span>`],
            [380, `<span class="lxc-indent">configuring .well-known/acme-challenge</span>`],
            [550, `<span class="lxc-indent">certbot HTTP-01 challenge … <span class="lxc-step">valid ✓</span></span>`],
            [750, `<span class="lxc-indent">cert issued — valid 90 days</span>`],
            [480, `<span class="lxc-indent">certs transferred to proxy server ✓</span>`],
            [380, `<span class="lxc-ok">✓ container <span class="lxc-val">${esc(name)}</span> ready  [12.4s]</span>`],
        ]);
        containers.set(name, { ipv4, gateway, status: 'running', installed: new Set(), mysql: false, sftp: false, sftpPort: null });
        updateUI();
    }

    async function cmdDelete(args) {
        const name = args.name;
        if (!requireExists(name)) return;
        const c = containers.get(name);
        await lines([
            [0, `<span class="lxc-routing">[*] routing → scripts/lxcmanagement/deletelxc</span>`],
            ...(c.status === 'running' ? [[500, `<span class="lxc-step">[+] stopping container ${esc(name)}</span>`]] : []),
            [700, `<span class="lxc-step">[+] deleting container ${esc(name)}</span>`],
            [580, `<span class="lxc-ok">✓ container ${esc(name)} deleted</span>`],
        ]);
        containers.delete(name);
        updateUI();
    }

    async function cmdAction(action, args) {
        const name = args.name;
        if (!requireExists(name)) return;
        const c = containers.get(name);
        if (action === 'start'   && c.status === 'running') { line(`<span class="t-err">error: '<span class="lxc-val">${esc(name)}</span>' is already running</span>`); return; }
        if (action === 'stop'    && c.status === 'stopped') { line(`<span class="t-err">error: '<span class="lxc-val">${esc(name)}</span>' is already stopped</span>`); return; }
        if (action === 'restart' && c.status === 'stopped') { line(`<span class="t-err">error: '<span class="lxc-val">${esc(name)}</span>' is stopped — start it first</span>`); return; }
        const past = { start: 'started', stop: 'stopped', restart: 'restarted' }[action];
        await lines([
            [0,   `<span class="lxc-routing">[*] routing → scripts/lxcmanagement/lxcaction</span>`],
            [280, `<span class="lxc-step">[+] lxc ${esc(action)} ${esc(name)}</span>`],
            [650, `<span class="lxc-ok">✓ container ${esc(name)} ${past}</span>`],
        ]);
        c.status = action === 'stop' ? 'stopped' : 'running';
        updateUI();
    }

    async function cmdEnter(args) {
        const name = args.name || args._[0] || '';
        if (!requireRunning(name)) return;
        await lines([
            [0,   `<span class="lxc-routing">[*] lxc exec ${esc(name)} bash</span>`],
            [300, `<span class="lxc-step">[+] attaching to container shell</span>`],
            [500, `<span class="lxc-ok">✓ connected  —  type 'exit' to return to host</span>`],
        ]);
        currentContainer = name;
        updateUI();
    }

    async function cmdInstall(app, args) {
        const name = args.name;
        if (!requireRunning(name)) return;
        const c = containers.get(name);
        if (c.installed.has(app)) { line(`<span class="t-err">error: ${esc(app)} is already installed on '<span class="lxc-val">${esc(name)}</span>'</span>`); return; }

        const cfgs = {
            laravel: {
                path: 'scripts/lxcinstalls/laravel',
                steps: [[280,'[+] exec: pubhtmldupe'],[650,'[+] downloading composer'],[1100,'[+] composer create-project laravel/laravel'],[1800,'[+] symlink: laravel_project → /home/www/public_html'],[380,'[+] setting file permissions'],[380,'[+] installing php-sqlite3'],[550,'[+] creating sqlite database'],[380,'[+] php artisan migrate'],[580,'[+] restarting apache2 &amp; php-fpm']],
                time: '18.2s',
            },
            wordpress: {
                path: 'scripts/lxcinstalls/wordpress',
                steps: [[280,'[+] exec: pubhtmldupe'],[650,'[+] downloading wordpress 6.x'],[950,'[+] extracting to /home/www/public_html'],[450,'[+] setting file permissions'],[480,'[+] restarting apache2']],
                time: '8.1s',
            },
            codeigniter: {
                path: 'scripts/lxcinstalls/codeigniter',
                steps: [[280,'[+] exec: pubhtmldupe'],[650,'[+] composer require codeigniter4/framework'],[1150,'[+] configuring base_url'],[380,'[+] setting file permissions'],[480,'[+] restarting apache2 &amp; php-fpm']],
                time: '6.3s',
            },
            bootstrap: {
                path: 'scripts/lxcinstalls/bootstrap',
                steps: [[280,'[+] exec: pubhtmldupe'],[580,'[+] scaffolding html template with bootstrap 5.x'],[450,'[+] setting file permissions']],
                time: '2.1s',
            },
        };
        const cfg = cfgs[app];
        line(`<span class="lxc-routing">[*] routing → ${cfg.path}</span>`);
        for (const [ms, txt] of cfg.steps) { await sleep(ms); line(`<span class="lxc-step">${txt}</span>`); }
        await sleep(380);
        line(`<span class="lxc-ok">✓ ${esc(app)} installed on <span class="lxc-val">${esc(name)}</span>  [${cfg.time}]</span>`);
        c.installed.add(app);
        updateUI();
    }

    async function cmdMysql(args) {
        const sub  = args._[0] || '';
        const name = args.name;
        if (!requireRunning(name)) return;
        const c = containers.get(name);
        const db = name.replace(/-/g, '_');
        line(`<span class="lxc-routing">[*] routing → scripts/mysql/mysql</span>`);
        if (sub === 'create') {
            if (c.mysql) { line(`<span class="t-err">error: mysql database already exists for '<span class="lxc-val">${esc(name)}</span>'</span>`); return; }
            await lines([
                [300,`<span class="lxc-step">[+] connecting to mysql server</span>`],
                [580,`<span class="lxc-step">[+] CREATE DATABASE <span class="lxc-val">${esc(db)}</span></span>`],
                [380,`<span class="lxc-step">[+] CREATE USER <span class="lxc-val">${esc(db)}_user</span></span>`],
                [280,`<span class="lxc-step">[+] GRANT ALL PRIVILEGES ON ${esc(db)}.*</span>`],
                [250,`<span class="lxc-step">[+] FLUSH PRIVILEGES</span>`],
                [200,`<span class="lxc-ok">✓ mysql database ready: <span class="lxc-val">${esc(db)}</span></span>`],
            ]);
            c.mysql = true;
        } else if (sub === 'delete') {
            if (!c.mysql) { line(`<span class="t-err">error: no mysql database found for '<span class="lxc-val">${esc(name)}</span>'</span>`); return; }
            await lines([
                [300,`<span class="lxc-step">[+] connecting to mysql server</span>`],
                [480,`<span class="lxc-warn">[!] dropping database: ${esc(db)}</span>`],
                [580,`<span class="lxc-ok">✓ database dropped</span>`],
            ]);
            c.mysql = false;
        } else { line(`<span class="t-err">usage: mysql create|delete name=&lt;container&gt;</span>`); }
        updateUI();
    }

    async function cmdSftp(args) {
        const sub  = args._[0] || '';
        const name = args.name;
        if (!requireRunning(name)) return;
        const c = containers.get(name);
        line(`<span class="lxc-routing">[*] routing → scripts/lxcmanagement/sftp</span>`);
        if (sub === 'enable') {
            if (c.sftp) { line(`<span class="t-err">error: sftp already enabled on '<span class="lxc-val">${esc(name)}</span>' (port: ${c.sftpPort})</span>`); return; }
            const port = sftpPortCounter++;
            await lines([
                [300,`<span class="lxc-step">[+] creating sftp user in container</span>`],
                [480,`<span class="lxc-step">[+] installing openssh-server</span>`],
                [680,`<span class="lxc-step">[+] enabling ssh service</span>`],
                [380,`<span class="lxc-step">[+] adding lxc proxy device  port: ${port}</span>`],
                [380,`<span class="lxc-step">[+] ssh → proxy server</span>`],
                [380,`<span class="lxc-step">[+] iptables PREROUTING   0.0.0.0:${port} → ${esc(c.ipv4)}:22</span>`],
                [180,`<span class="lxc-step">[+] iptables FORWARD      allow established</span>`],
                [180,`<span class="lxc-step">[+] iptables POSTROUTING  masquerade</span>`],
                [380,`<span class="lxc-step">[+] netfilter-persistent save</span>`],
                [350,`<span class="lxc-ok">✓ sftp enabled — connect on port <span class="lxc-val">${port}</span></span>`],
            ]);
            c.sftp = true; c.sftpPort = port;
        } else if (sub === 'disable') {
            if (!c.sftp) { line(`<span class="t-err">error: sftp is not enabled on '<span class="lxc-val">${esc(name)}</span>'</span>`); return; }
            await lines([
                [300,`<span class="lxc-step">[+] removing lxc proxy device</span>`],
                [380,`<span class="lxc-step">[+] flushing iptables rules for port ${c.sftpPort}</span>`],
                [380,`<span class="lxc-step">[+] netfilter-persistent save</span>`],
                [280,`<span class="lxc-ok">✓ sftp disabled</span>`],
            ]);
            c.sftp = false; c.sftpPort = null;
        } else { line(`<span class="t-err">usage: sftp enable|disable name=&lt;container&gt;</span>`); }
        updateUI();
    }

    async function cmdSslgen(args) {
        const name = args.name;
        if (!requireRunning(name)) return;
        const domain = toDomain(name);
        await lines([
            [0,  `<span class="lxc-routing">[*] routing → scripts/lxcmanagement/sslgen</span>`],
            [200,`<span class="lxc-step">[+] deriving domain: <span class="lxc-val">${esc(name)}</span> → <span class="lxc-val">${esc(domain)}</span></span>`],
            [380,`<span class="lxc-step">[+] detecting apache documentroot</span>`],
            [380,`<span class="lxc-step">[+] configuring .well-known/acme-challenge</span>`],
            [480,`<span class="lxc-step">[+] certbot certonly --webroot -d ${esc(domain)}</span>`],
            [850,`<span class="lxc-indent">HTTP-01 challenge … <span class="lxc-step">valid ✓</span></span>`],
            [580,`<span class="lxc-indent">cert issued — valid 90 days</span>`],
            [480,`<span class="lxc-step">[+] scp certs to proxy server</span>`],
            [450,`<span class="lxc-ok">✓ ssl active: <span class="lxc-val">${esc(domain)}</span></span>`],
        ]);
    }

    async function cmdPubswap(args) {
        const name = args.name;
        if (!requireRunning(name)) return;
        await lines([
            [0,  `<span class="lxc-routing">[*] routing → pubswap</span>`],
            [380,`<span class="lxc-step">[+] swapping public_html on ${esc(name)}</span>`],
            [480,`<span class="lxc-ok">✓ done</span>`],
        ]);
    }

    // ─── Container shell commands ─────────────────────────────────────
    const HOST_CMDS = new Set(['create','delete','start','stop','restart','laravel','wordpress',
                               'codeigniter','bootstrap','mysql','sftp','sslgen','pubswap','enter','list','ps']);

    async function containerDispatch(verb, args, parts) {
        switch (verb) {
            case 'exit':     await cmdContainerExit();          break;
            case 'ping':     await cmdContainerPing(parts);     break;
            case 'hostname': await cmdContainerHostname();      break;
            case 'uname':    await cmdContainerUname();         break;
            case 'ip':       await cmdContainerIp();            break;
            case 'ls':       await cmdContainerLs(parts);       break;
            case 'clear':    outputEl.innerHTML = '';           break;
            case 'help':     await cmdContainerHelp();          break;
            default:
                if (HOST_CMDS.has(verb))
                    line(`<span class="t-err">bash: ${esc(verb)}: consumer commands are not available inside a container</span>`);
                else
                    line(`<span class="t-err">bash: ${esc(verb)}: command not found</span>`);
        }
    }

    async function cmdContainerExit() {
        const name = currentContainer;
        line(`<span style="color:#4b5563">logout</span>`);
        await sleep(200);
        line(`<span class="lxc-step">[*] detached from ${esc(name)}</span>`);
        currentContainer = null;
        updateUI();
    }

    async function cmdContainerPing(parts) {
        const target  = parts.slice(1).find(p => !p.startsWith('-')) || '8.8.8.8';
        const c       = containers.get(currentContainer);
        const isLocal = c && (target === c.gateway || target === c.ipv4 || target === '127.0.0.1');
        const base = isLocal ? 0.3 : 11, spread = isLocal ? 0.2 : 5;
        const t = [rtt(base,spread), rtt(base,spread), rtt(base,spread)];
        const nums = t.map(Number);
        const avg = (nums.reduce((a,b) => a+b, 0) / 3).toFixed(1);
        const ttl = isLocal ? 64 : 118;
        await lines([
            [0,  `<span style="color:#9ca3af">PING ${esc(target)} (${esc(target)}): 56 data bytes</span>`],
            [380,`<span class="lxc-step">64 bytes from ${esc(target)}: icmp_seq=0 ttl=${ttl} time=${t[0]} ms</span>`],
            [330,`<span class="lxc-step">64 bytes from ${esc(target)}: icmp_seq=1 ttl=${ttl} time=${t[1]} ms</span>`],
            [310,`<span class="lxc-step">64 bytes from ${esc(target)}: icmp_seq=2 ttl=${ttl} time=${t[2]} ms</span>`],
            [180,`<span style="color:#9ca3af">--- ${esc(target)} ping statistics ---</span>`],
            [50, `<span style="color:#9ca3af">3 packets transmitted, 3 received, <span class="lxc-ok">0% packet loss</span></span>`],
            [50, `<span style="color:#9ca3af">rtt min/avg/max = ${Math.min(...nums).toFixed(1)}/${avg}/${Math.max(...nums).toFixed(1)} ms</span>`],
        ]);
    }

    async function cmdContainerHostname() {
        line(`<span style="color:#f0f0f0">${esc(currentContainer)}</span>`);
    }

    async function cmdContainerUname() {
        line(`<span style="color:#9ca3af">Linux ${esc(currentContainer)} 6.8.0-60-generic #63-Ubuntu SMP PREEMPT_DYNAMIC x86_64 GNU/Linux</span>`);
    }

    async function cmdContainerIp() {
        const c   = containers.get(currentContainer);
        const ip  = c ? c.ipv4 : '10.0.0.1';
        const brd = ip.replace(/\.\d+$/, '.255');
        const mac = '00:16:3e:a2:4f:' + String(Math.floor(Math.random() * 99)).padStart(2, '0');
        await lines([
            [0, `<span style="color:#9ca3af">1: lo: &lt;LOOPBACK,UP,LOWER_UP&gt; mtu 65536 state UNKNOWN</span>`],
            [30,`<span class="lxc-indent">inet 127.0.0.1/8 scope host lo</span>`],
            [30,`<span style="color:#9ca3af">2: eth0: &lt;BROADCAST,MULTICAST,UP,LOWER_UP&gt; mtu 1500 state UP</span>`],
            [30,`<span class="lxc-indent">link/ether ${mac} brd ff:ff:ff:ff:ff:ff</span>`],
            [30,`<span class="lxc-indent">inet <span class="lxc-val">${esc(ip)}/24</span> brd ${esc(brd)} scope global eth0</span>`],
        ]);
    }

    async function cmdContainerLs(parts) {
        const path = parts.slice(1).find(p => !p.startsWith('-')) || '/home/www';
        const c    = containers.get(currentContainer);
        if (path === '/home/www' || path === '/home/www/') {
            line(`<span style="color:#a855f7">public_html/</span>`);
        } else if (path.startsWith('/home/www/public_html')) {
            if (c && c.installed.has('laravel')) {
                line(`<span style="color:#a855f7">app/  bootstrap/  config/  database/  public/  routes/  storage/  vendor/</span>`);
                line(`<span style="color:#9ca3af">.env  artisan  composer.json  package.json</span>`);
            } else if (c && c.installed.has('wordpress')) {
                line(`<span style="color:#a855f7">wp-admin/  wp-content/  wp-includes/  wp-config.php  index.php</span>`);
            } else if (c && c.installed.has('codeigniter')) {
                line(`<span style="color:#a855f7">app/  public/  system/  writable/  .env  spark</span>`);
            } else {
                line(`<span style="color:#9ca3af">index.html</span>`);
            }
        } else if (path === '/') {
            line(`<span style="color:#9ca3af">bin  boot  dev  etc  home  lib  lib64  media  mnt  opt  proc  root  run  sbin  srv  sys  tmp  usr  var</span>`);
        } else {
            line(`<span style="color:#9ca3af">(empty)</span>`);
        }
    }

    async function cmdContainerHelp() {
        await lines([
            [0, `<span class="t-hl">container shell — available commands</span>`],
            [50,`<span class="t-comment">─────────────────────────────────────────────────────</span>`],
            [40,`<span style="color:#4b5563">  ping [host]       test network connectivity</span>`],
            [40,`<span style="color:#4b5563">  ip addr           show network interfaces</span>`],
            [40,`<span style="color:#4b5563">  hostname          show container hostname</span>`],
            [40,`<span style="color:#4b5563">  uname -a          show kernel info</span>`],
            [40,`<span style="color:#4b5563">  ls [path]         list directory</span>`],
            [40,`<span style="color:#4b5563">  exit              return to host</span>`],
            [40,`<span style="color:#4b5563">  clear             clear terminal</span>`],
        ]);
    }

    // ─── Input ────────────────────────────────────────────────────────
    runBtn.addEventListener('click', () => run(inputEl.value));
    inputEl.addEventListener('keydown', e => {
        if (e.key === 'Enter') { run(inputEl.value); }
        else if (e.key === 'ArrowUp')   { e.preventDefault(); if (historyIdx < history.length - 1) { historyIdx++; inputEl.value = history[historyIdx]; } }
        else if (e.key === 'ArrowDown') { e.preventDefault(); if (historyIdx > 0) { historyIdx--; inputEl.value = history[historyIdx]; } else { historyIdx = -1; inputEl.value = ''; } }
    });

    // ─── Boot ─────────────────────────────────────────────────────────
    async function boot() {
        busy = true;
        await lines([
            [0,  `<span class="t-comment"># LXC Host Manager — consumer.go</span>`],
            [300,`<span style="color:#4b5563">amqp  connecting to rabbitmq://10.0.0.1:5672</span>`],
            [700,`<span class="t-success">✓ connected — exchange: lxc_direct  queue: lxc_commands</span>`],
            [350,`<span class="t-success">✓ consumer ready — awaiting messages</span>`],
            [200,`<span class="t-comment"># type 'help' for commands — 'create' to provision a container</span>`],
        ]);
        busy = false;
    }

    updateUI();
    boot();
})();
</script>

</body>
</html>
