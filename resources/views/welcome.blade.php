<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Tom Heddle - Software Engineer</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>

<canvas id="ca-canvas"></canvas>
<div class="grid-bg"></div>

{{-- ─── Navigation ─── --}}
<nav class="fixed top-0 left-0 right-0 z-50 bg-[#080b12]/80 backdrop-blur-xl border-b border-[#1f2937]">
    <div class="max-w-[1200px] mx-auto px-16 py-5 flex justify-between items-center">
        <a href="#" class="font-mono text-[#a855f7] font-bold tracking-tight text-[1.05rem] no-underline">
            tom<span class="text-[#22d3a0]">@heddle</span><span class="text-[#4b5563]">:~$</span>
        </a>
        <ul class="mobile-hide flex gap-8 list-none">
            <li><a href="#about"    class="text-[#9ca3af] hover:text-[#c084fc] text-xs font-medium tracking-widest uppercase transition-colors no-underline">About</a></li>
            <li><a href="#projects" class="text-[#9ca3af] hover:text-[#c084fc] text-xs font-medium tracking-widest uppercase transition-colors no-underline">Projects</a></li>
            <li><a href="#skills"   class="text-[#9ca3af] hover:text-[#c084fc] text-xs font-medium tracking-widest uppercase transition-colors no-underline">Skills</a></li>
            <li><a href="#contact"  class="text-[#9ca3af] hover:text-[#c084fc] text-xs font-medium tracking-widest uppercase transition-colors no-underline">Contact</a></li>
        </ul>
    </div>
</nav>

{{-- ─── Hero ─── --}}
<section id="hero" class="relative min-h-screen flex items-center px-16 pt-24 pb-16 max-w-[1200px] mx-auto z-[1]">

    <div class="glow-orb w-[480px] h-[480px] top-[5%] right-[-80px]"
         style="background: radial-gradient(circle, rgba(124,58,237,.18), transparent 70%)"></div>
    <div class="glow-orb w-[300px] h-[300px] bottom-[15%] left-[-40px]"
         style="background: radial-gradient(circle, rgba(34,211,160,.08), transparent 70%)"></div>

    <div class="max-w-[700px]">
        <p class="font-mono text-[#22d3a0] text-xs tracking-[.15em] uppercase mb-5 flex items-center gap-2">
            <span class="text-[#a855f7]">></span> available for hire
        </p>

        <h1 class="text-[clamp(3rem,7vw,5.5rem)] font-bold leading-[1.0] tracking-[-0.03em] mb-6">
            <span class="block text-[#f0f0f0]">Tom</span>
            <span class="block text-[#f0f0f0]">Heddle</span>
            <span class="block gradient-text">Software Engineer</span>
        </h1>

        <p class="text-[1.05rem] leading-[1.75] text-[#9ca3af] mb-10 max-w-[520px]">
            Building robust systems and elegant APIs.
            Specialising in server-side architecture, databases, and developer tooling.
        </p>

        <div class="flex gap-4 flex-wrap">
            <a href="#projects" class="btn-primary">View Projects</a>
            <a href="#contact"  class="btn-outline">Get in Touch</a>
        </div>

        {{-- mini terminal teaser --}}
        <div class="mt-14 font-mono text-xs text-[#4b5563] flex flex-col gap-1 select-none">
            <span><span class="t-prompt">~$</span> <span class="text-[#9ca3af]">whoami</span></span>
            <span class="pl-4 text-[#22d3a0]">tom - software engineer</span>
            <span><span class="t-prompt">~$</span> <span class="text-[#9ca3af]">cat skills.json | jq '.languages[]'</span></span>
            <span class="pl-4 text-[#c084fc]">"PHP" "Go" "Python" "SQL" "Rust"</span>
            <span><span class="t-prompt">~$</span> <span class="t-cursor"></span></span>
        </div>
    </div>
</section>

<div class="purple-divider mx-16"></div>

{{-- ─── About ─── --}}
<section id="about" class="relative z-[1] px-16 py-24 max-w-[1200px] mx-auto">
    <div class="mb-14">
        <p class="section-label">01 / about</p>
        <h2 class="text-[clamp(2rem,4vw,2.8rem)] font-bold tracking-[-0.02em] leading-[1.1]">
            Who I <span class="gradient-text">am</span>
        </h2>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-start">
        <div class="flex flex-col gap-4 text-[#9ca3af] leading-[1.8] text-[.95rem]">
            <p>
                I'm a backend software engineer passionate about writing clean, performant server-side code.
                I care deeply about API design, data modelling, and systems that scale without drama.
            </p>
            <p>
                My background spans building REST and GraphQL APIs, designing relational schemas, and deploying
                containerised services. I like the work that happens below the surface - the logic that makes
                products reliable and fast.
            </p>
            <p>
                When I'm not shipping features I'm exploring distributed systems, tinkering with CLI tools,
                or contributing to open source.
            </p>
        </div>

        <div class="flex flex-col gap-6">
            <div class="flex items-baseline gap-4">
                <span class="text-[2.8rem] font-bold leading-none gradient-text">3+</span>
                <span class="text-[#9ca3af] text-sm">years building backend systems</span>
            </div>
            <div class="flex items-baseline gap-4">
                <span class="text-[2.8rem] font-bold leading-none gradient-text">12+</span>
                <span class="text-[#9ca3af] text-sm">projects shipped to production</span>
            </div>
            <div class="flex items-baseline gap-4">
                <span class="text-[2.8rem] font-bold leading-none gradient-text">∞</span>
                <span class="text-[#9ca3af] text-sm">cups of coffee consumed</span>
            </div>
        </div>
    </div>
</section>

<div class="purple-divider mx-16"></div>

{{-- ─── Projects ─── --}}
<section id="projects" class="relative z-[1] px-16 py-24 max-w-[1200px] mx-auto">
    <div class="mb-14">
        <p class="section-label">02 / projects</p>
        <h2 class="text-[clamp(2rem,4vw,2.8rem)] font-bold tracking-[-0.02em] leading-[1.1]">
            Things I've <span class="gradient-text">built</span>
        </h2>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 items-start">

        {{-- Project 1: LXC Host Manager --}}
        <div class="terminal-card">
            <div class="project-header">
                <div class="terminal-titlebar">
                    <span class="t-dot t-dot-red"></span>
                    <span class="t-dot t-dot-yellow"></span>
                    <span class="t-dot t-dot-green"></span>
                    <span class="t-filename">lxc-host-manager / consumer.go</span>
                </div>
                <div class="project-summary">
                    <div>
                        <p class="text-[.95rem] font-semibold text-[#f0f0f0]">LXC Host Manager</p>
                        <p class="text-[.78rem] text-[#9ca3af] mt-[2px]">RabbitMQ-driven container provisioning &amp; management</p>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="flex gap-1.5 flex-wrap justify-end">
                            <span class="tag">Go</span>
                            <span class="tag">RabbitMQ</span>
                            <span class="tag">LXC</span>
                        </div>
                        <span class="project-chevron">▶</span>
                    </div>
                </div>
            </div>
            <div class="project-body">
                <div class="terminal-body">
                    <div><span class="t-prompt">lxc@host:~$</span> <span class="t-cmd">create name=client-co-uk ipv4=10.1.0.24 gateway=10.1.0.1</span></div>
                    <span class="t-out" style="color:#a855f7">[*] routing → lxcmanagement/createlxc</span>
                    <span class="t-out"><span class="t-success">[+]</span> copying template dltemplate2026 → <span class="t-hl">client-co-uk</span></span>
                    <span class="t-out"><span class="t-success">[+]</span> network 10.1.0.24/24  gateway 10.1.0.1</span>
                    <span class="t-out"><span class="t-success">[+]</span> ssl cert: <span class="t-hl">client.co.uk</span> <span class="t-success">✓</span></span>
                    <div class="mt-1"><span class="t-success">✓ container ready  [12.4s]</span></div>
                    <div class="mt-2"><span class="t-prompt">lxc@host:~$</span> <span class="t-cmd">laravel name=client-co-uk</span></div>
                    <span class="t-out" style="color:#a855f7">[*] routing → lxcinstalls/laravel</span>
                    <span class="t-out"><span class="t-success">✓ laravel installed  [18.2s]</span></span>
                    <div class="mt-1"><span class="t-prompt">lxc@host:~$</span> <span class="t-cursor"></span></div>
                </div>
                <div class="terminal-footer">
                    <div class="flex gap-1.5 flex-wrap">
                        <span class="tag">iptables</span>
                        <span class="tag">certbot</span>
                        <span class="tag">Apache2</span>
                    </div>
                    <a href="/projects/lxc-host-manager"
                       class="font-mono text-xs text-[#a855f7] hover:text-[#c084fc] transition-colors no-underline flex items-center gap-1">
                        interactive demo →
                    </a>
                </div>
            </div>
        </div>

        {{-- Project 2: StockShark --}}
        <div class="terminal-card">
            <div class="project-header">
                <div class="terminal-titlebar">
                    <span class="t-dot t-dot-red"></span>
                    <span class="t-dot t-dot-yellow"></span>
                    <span class="t-dot t-dot-green"></span>
                    <span class="t-filename">stockshark / search.rs</span>
                </div>
                <div class="project-summary">
                    <div>
                        <p class="text-[.95rem] font-semibold text-[#f0f0f0]">StockShark</p>
                        <p class="text-[.78rem] text-[#9ca3af] mt-[2px]">A ~2460 Elo chess engine written in Rust, SPRT-tested against Stockfish</p>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="flex gap-1.5 flex-wrap justify-end">
                            <span class="tag">Rust</span>
                            <span class="tag">Bitboards</span>
                            <span class="tag">UCI</span>
                        </div>
                        <span class="project-chevron">▶</span>
                    </div>
                </div>
            </div>
            <div class="project-body">
                <div class="terminal-body">
                    <div><span class="t-prompt">~$</span> <span class="t-cmd">cargo run --release -- --uci</span></div>
                    <span class="t-out t-comment"># iterative deepening alpha-beta search</span>
                    <span class="t-out"><span class="t-hl">info</span> depth 8  score cp <span class="t-success">+34</span>  nodes <span class="t-success">1,284,301</span></span>
                    <span class="t-out"><span class="t-hl">info</span> depth 10 score cp <span class="t-success">+41</span>  nodes <span class="t-success">9,772,140</span></span>
                    <span class="t-out"><span class="t-hl">info</span> pv <span class="t-hl">e2e4 e7e5 g1f3 b8c6 f1b5</span></span>
                    <span class="t-out">bestmove <span class="t-success">e2e4</span>  <span class="t-warn">time 1.2s</span></span>
                    <div class="mt-1"><span class="t-prompt">~$</span> <span class="t-cursor"></span></div>
                </div>
                <div class="terminal-footer">
                    <div class="flex gap-1.5 flex-wrap">
                        <span class="tag">alpha-beta</span>
                        <span class="tag">Zobrist</span>
                        <span class="tag">egui</span>
                    </div>
                    <a href="/projects/stockshark"
                       class="font-mono text-xs text-[#a855f7] hover:text-[#c084fc] transition-colors no-underline flex items-center gap-1">
                        project details →
                    </a>
                </div>
            </div>
        </div>

        {{-- Project 3 --}}
        <div class="terminal-card">
            <div class="project-header">
                <div class="terminal-titlebar">
                    <span class="t-dot t-dot-red"></span>
                    <span class="t-dot t-dot-yellow"></span>
                    <span class="t-dot t-dot-green"></span>
                    <span class="t-filename">cms-api / artisan</span>
                </div>
                <div class="project-summary">
                    <div>
                        <p class="text-[.95rem] font-semibold text-[#f0f0f0]">Headless CMS API</p>
                        <p class="text-[.78rem] text-[#9ca3af] mt-[2px]">Laravel REST API with media handling &amp; RBAC</p>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="flex gap-1.5 flex-wrap justify-end">
                            <span class="tag">PHP</span>
                            <span class="tag">Laravel</span>
                            <span class="tag">MySQL</span>
                        </div>
                        <span class="project-chevron">▶</span>
                    </div>
                </div>
            </div>
            <div class="project-body">
                <div class="terminal-body">
                    <div><span class="t-prompt">~$</span> <span class="t-cmd">php artisan test --parallel</span></div>
                    <span class="t-out t-comment"># PHPUnit 11.x  ·  Laravel 12.x</span>
                    <span class="t-out"><span class="t-hl">PASS</span>  Tests\Unit\PostRepositoryTest</span>
                    <span class="t-out"><span class="t-hl">PASS</span>  Tests\Feature\AuthControllerTest</span>
                    <span class="t-out"><span class="t-hl">PASS</span>  Tests\Feature\MediaUploadTest</span>
                    <span class="t-out">Tests: <span class="t-success">142 passed</span>  Duration: <span class="t-warn">3.1s</span></span>
                    <div class="mt-1"><span class="t-prompt">~$</span> <span class="t-cursor"></span></div>
                </div>
            </div>
        </div>

        {{-- Project 4 --}}
        <div class="terminal-card">
            <div class="project-header">
                <div class="terminal-titlebar">
                    <span class="t-dot t-dot-red"></span>
                    <span class="t-dot t-dot-yellow"></span>
                    <span class="t-dot t-dot-green"></span>
                    <span class="t-filename">devtools / cli.go</span>
                </div>
                <div class="project-summary">
                    <div>
                        <p class="text-[.95rem] font-semibold text-[#f0f0f0]">devctl</p>
                        <p class="text-[.78rem] text-[#9ca3af] mt-[2px]">Developer CLI for local DB snapshots &amp; migrations</p>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="flex gap-1.5 flex-wrap justify-end">
                            <span class="tag">Go</span>
                            <span class="tag">CLI</span>
                            <span class="tag">PostgreSQL</span>
                        </div>
                        <span class="project-chevron">▶</span>
                    </div>
                </div>
            </div>
            <div class="project-body">
                <div class="terminal-body">
                    <div><span class="t-prompt">~$</span> <span class="t-cmd">devctl db snapshot --name pre-migration</span></div>
                    <span class="t-out t-comment"># connecting to postgres...</span>
                    <span class="t-out">snapshotting <span class="t-hl">myapp_dev</span> → <span class="t-hl">pre-migration</span></span>
                    <span class="t-out">size: <span class="t-success">248 MB</span>  tables: <span class="t-success">31</span>  rows: <span class="t-success">1.2M</span></span>
                    <span class="t-out t-success">snapshot saved in 1.8s</span>
                    <div><span class="t-prompt">~$</span> <span class="t-cmd">devctl db restore pre-migration</span></div>
                    <span class="t-out t-success">✓ restored in 2.1s</span>
                    <div class="mt-1"><span class="t-prompt">~$</span> <span class="t-cursor"></span></div>
                </div>
            </div>
        </div>

    </div>
</section>

<div class="purple-divider mx-16"></div>

{{-- ─── Skills ─── --}}
<section id="skills" class="relative z-[1] px-16 py-24 max-w-[1200px] mx-auto">
    <div class="mb-14">
        <p class="section-label">03 / skills</p>
        <h2 class="text-[clamp(2rem,4vw,2.8rem)] font-bold tracking-[-0.02em] leading-[1.1]">
            My <span class="gradient-text">toolbox</span>
        </h2>
    </div>

    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">

        <div class="skill-group">
            <p class="font-mono text-[.7rem] text-[#a855f7] tracking-widest uppercase mb-3">Languages</p>
            <ul class="flex flex-col gap-2 list-none text-[#9ca3af] text-sm">
                <li class="flex items-center gap-2"><span class="text-[#7c3aed] text-[.65rem]">▸</span> PHP</li>
                <li class="flex items-center gap-2"><span class="text-[#7c3aed] text-[.65rem]">▸</span> Go</li>
                <li class="flex items-center gap-2"><span class="text-[#7c3aed] text-[.65rem]">▸</span> Python</li>
                <li class="flex items-center gap-2"><span class="text-[#7c3aed] text-[.65rem]">▸</span> TypeScript</li>
                <li class="flex items-center gap-2"><span class="text-[#7c3aed] text-[.65rem]">▸</span> SQL</li>
            </ul>
        </div>

        <div class="skill-group">
            <p class="font-mono text-[.7rem] text-[#a855f7] tracking-widest uppercase mb-3">Frameworks</p>
            <ul class="flex flex-col gap-2 list-none text-[#9ca3af] text-sm">
                <li class="flex items-center gap-2"><span class="text-[#7c3aed] text-[.65rem]">▸</span> Laravel</li>
                <li class="flex items-center gap-2"><span class="text-[#7c3aed] text-[.65rem]">▸</span> FastAPI</li>
                <li class="flex items-center gap-2"><span class="text-[#7c3aed] text-[.65rem]">▸</span> Gin</li>
                <li class="flex items-center gap-2"><span class="text-[#7c3aed] text-[.65rem]">▸</span> Node.js</li>
            </ul>
        </div>

        <div class="skill-group">
            <p class="font-mono text-[.7rem] text-[#a855f7] tracking-widest uppercase mb-3">Databases</p>
            <ul class="flex flex-col gap-2 list-none text-[#9ca3af] text-sm">
                <li class="flex items-center gap-2"><span class="text-[#7c3aed] text-[.65rem]">▸</span> PostgreSQL</li>
                <li class="flex items-center gap-2"><span class="text-[#7c3aed] text-[.65rem]">▸</span> MySQL</li>
                <li class="flex items-center gap-2"><span class="text-[#7c3aed] text-[.65rem]">▸</span> Redis</li>
                <li class="flex items-center gap-2"><span class="text-[#7c3aed] text-[.65rem]">▸</span> MongoDB</li>
            </ul>
        </div>

        <div class="skill-group">
            <p class="font-mono text-[.7rem] text-[#a855f7] tracking-widest uppercase mb-3">DevOps</p>
            <ul class="flex flex-col gap-2 list-none text-[#9ca3af] text-sm">
                <li class="flex items-center gap-2"><span class="text-[#7c3aed] text-[.65rem]">▸</span> Docker</li>
                <li class="flex items-center gap-2"><span class="text-[#7c3aed] text-[.65rem]">▸</span> Kubernetes</li>
                <li class="flex items-center gap-2"><span class="text-[#7c3aed] text-[.65rem]">▸</span> GitHub Actions</li>
                <li class="flex items-center gap-2"><span class="text-[#7c3aed] text-[.65rem]">▸</span> AWS / GCP</li>
            </ul>
        </div>

    </div>
</section>

<div class="purple-divider mx-16"></div>

{{-- ─── Contact ─── --}}
<section id="contact" class="relative z-[1] px-16 py-24 max-w-[1200px] mx-auto">
    <div class="mb-14">
        <p class="section-label">04 / contact</p>
        <h2 class="text-[clamp(2rem,4vw,2.8rem)] font-bold tracking-[-0.02em] leading-[1.1]">
            Let's <span class="gradient-text">connect</span>
        </h2>
    </div>

    <div class="contact-card max-w-[560px]">
        <h3 class="text-xl font-bold text-[#f0f0f0] mb-2">Open to opportunities</h3>
        <p class="text-[#9ca3af] text-sm leading-[1.7] mb-6">
            I'm currently looking for backend engineering roles. If you have something interesting, I'd love to hear about it.
        </p>
        <div class="flex flex-col gap-2">
            <a href="mailto:tomheddle4@gmail.com" class="contact-link">
                <span class="text-[#a855f7]">✉</span>
                tomheddle4@gmail.com
            </a>
            <a href="https://github.com/TomH-2004" class="contact-link">
                <span class="text-[#a855f7]">⌥</span>
                github.com/TomH-2004
            </a>
            <a href="https://linkedin.com/in/tom-heddle-b51139288/" class="contact-link">
                <span class="text-[#a855f7]">in</span>
                linkedin.com/in/tom-heddle
            </a>
        </div>
    </div>
</section>

{{-- ─── Footer ─── --}}
<footer class="relative z-[1] text-center py-8 px-16 border-t border-[#1f2937]
               font-mono text-[.7rem] text-[#4b5563]">
    <span class="text-[#a855f7]">tom_heddle</span> ·
    built with <span class="text-[#a855f7]">Laravel 12</span> &amp; Tailwind CSS ·
    <span class="text-[#22d3a0]">{{ now()->year }}</span>
</footer>

{{-- ─── Chat Widget ─── --}}
<div id="chat-root">

    {{-- Callout label --}}
    <div id="chat-callout" class="chat-callout">
        <p class="font-mono text-xs text-[#22d3a0] whitespace-nowrap">hey, I built this AI too!</p>
        <svg width="28" height="14" viewBox="0 0 28 14" fill="none" aria-hidden="true">
            <path d="M2 7 Q 13 1 26 7" stroke="#a855f7" stroke-width="1.5" stroke-linecap="round"/>
            <path d="M21 3.5 L26 7 L21 10.5" stroke="#a855f7" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" fill="none"/>
        </svg>
    </div>

    {{-- Chat panel --}}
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

    {{-- Toggle button --}}
    <button id="chat-toggle" class="chat-toggle-btn" aria-label="Open AI chat">
        <svg id="icon-chat" width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
        </svg>
        <svg id="icon-close" width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" class="hidden">
            <line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>
        </svg>
    </button>
</div>

</body>
</html>
