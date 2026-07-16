<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>StockShark - Tom Heddle</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        /* ─── Stat tiles ─── */
        .stat-tile {
            border: 1px solid var(--color-border);
            background: rgba(124,58,237,.04);
            padding: 1.1rem 1.25rem;
        }
        .stat-num {
            font-family: var(--font-mono);
            font-size: clamp(1.6rem, 3vw, 2.1rem);
            font-weight: 700;
            line-height: 1;
        }
        .stat-label {
            color: #9ca3af;
            font-size: .72rem;
            margin-top: .5rem;
            line-height: 1.5;
        }

        /* ─── Mini chessboard diagram ─── */
        .mini-board {
            display: grid;
            grid-template-columns: repeat(8, 1fr);
            width: 260px;
            max-width: 100%;
            aspect-ratio: 1;
            border: 1px solid #3b0764;
            box-shadow: 0 0 50px rgba(124,58,237,.16);
        }
        .mini-board .sq {
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.15rem;
            line-height: 1;
            user-select: none;
        }
        .mini-board .light { background: #2a2140; }
        .mini-board .dark  { background: #17111f; }
        .mini-board .mark  { box-shadow: inset 0 0 0 2px rgba(34,211,160,.55); }
        .mini-board .white-p { color: #f0f0f0; }
        .mini-board .black-p { color: #9b7bd4; }

        /* ─── Pipeline steps ─── */
        .pipe-step {
            display: flex;
            gap: 1rem;
            align-items: flex-start;
        }
        .pipe-idx {
            font-family: var(--font-mono);
            font-size: .7rem;
            color: #a855f7;
            border: 1px solid #3b0764;
            background: rgba(124,58,237,.08);
            width: 1.9rem;
            height: 1.9rem;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        @media (max-width: 640px) {
            .mini-board { width: 100%; max-width: 320px; }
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
            Stock<span class="gradient-text">Shark</span>
        </h1>
        <p class="text-[1rem] leading-[1.75] text-[#9ca3af] max-w-[640px] mb-6">
            A chess engine written from scratch in Rust, empirically measured at <strong class="text-[#f0f0f0]">~2460 Elo</strong>
            against Stockfish - a strength built up through ~+400 Elo of SPRT-validated improvements, where every
            change was kept or discarded on game results. Bitboard move generation, an iterative-deepening alpha-beta
            search with null-move pruning, PVS and late-move reductions, a tapered PeSTO evaluation, Polyglot opening
            books, a native GUI, and full UCI support for tournament play - all with zero runtime dependencies.
        </p>
        <div class="flex gap-2 flex-wrap mb-8">
            <span class="tag">Rust</span>
            <span class="tag">Bitboards</span>
            <span class="tag">Alpha-Beta</span>
            <span class="tag">Zobrist Hashing</span>
            <span class="tag">Quiescence</span>
            <span class="tag">Transposition Table</span>
            <span class="tag">PeSTO Eval</span>
            <span class="tag">SPRT Testing</span>
            <span class="tag">Polyglot Books</span>
            <span class="tag">egui</span>
            <span class="tag">UCI</span>
        </div>
        <div class="flex gap-4 flex-wrap">
            <a href="https://github.com/TomH-2004/StockShark" class="btn-primary">View on GitHub</a>
            <a href="#architecture" class="btn-outline">How it works</a>
            <a href="#testing" class="btn-outline">How it was tested</a>
        </div>
    </div>
</section>

{{-- ─── Stat band ─── --}}
<section class="relative z-[1] px-16 pb-4 max-w-[1200px] mx-auto">
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <div class="stat-tile">
            <p class="stat-num gradient-text">~2460</p>
            <p class="stat-label">measured Elo vs Stockfish (UCI_Elo scale)</p>
        </div>
        <div class="stat-tile">
            <p class="stat-num gradient-text">+400</p>
            <p class="stat-label">Elo gained through SPRT-validated changes</p>
        </div>
        <div class="stat-tile">
            <p class="stat-num gradient-text">12</p>
            <p class="stat-label">bitboards representing the whole board</p>
        </div>
        <div class="stat-tile">
            <p class="stat-num gradient-text">0</p>
            <p class="stat-label">runtime dependencies to distribute</p>
        </div>
    </div>
</section>

<div class="purple-divider mx-16"></div>

{{-- ─── Overview / the challenge ─── --}}
<section class="relative z-[1] px-16 py-20 max-w-[1200px] mx-auto">
    <div class="mb-12">
        <p class="section-label">01 / the challenge</p>
        <h2 class="text-[clamp(1.6rem,3vw,2.2rem)] font-bold tracking-[-0.02em]">
            Grandmaster strength from <span class="gradient-text">first principles</span>
        </h2>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-start">
        <div class="flex flex-col gap-5 text-[#9ca3af] text-[.95rem] leading-[1.8]">
            <p>
                Chess has roughly 10<sup>120</sup> possible games - more than there are atoms in the observable
                universe. A strong engine can't come close to enumerating that, so its strength comes entirely
                from <em>how cleverly it doesn't</em> look at moves: pruning branches that can't matter, ordering
                moves so the best ones are examined first, caching results so the same position is never searched
                twice, and evaluating quiet positions with enough nuance to tell a winning plan from a losing one.
            </p>
            <p>
                StockShark implements the full modern engine pipeline - bitboards, iterative-deepening alpha-beta
                with null-move pruning, principal variation search and late-move reductions, quiescence search,
                a transposition table, killer and history heuristics, and a tapered PeSTO evaluation. Every part
                was written from scratch in safe Rust, with no chess libraries.
            </p>
            <p>
                The result is empirically calibrated at <strong class="text-[#f0f0f0]">~2460 Elo</strong> against
                Stockfish - grandmaster strength - and every step of the ~+400 Elo climb from its baseline was
                proven with statistical game testing rather than intuition, while remaining a single self-contained
                binary you can hand to anyone with no installation required.
            </p>
        </div>

        {{-- Highlight grid --}}
        <div class="grid grid-cols-1 gap-3">
            <div class="skill-group flex gap-4 items-start">
                <span class="text-[#7c3aed] text-lg leading-none mt-[2px] flex-shrink-0">▸</span>
                <div>
                    <p class="text-[#f0f0f0] font-semibold text-sm mb-1">Speed is strength</p>
                    <p class="text-[#9ca3af] text-xs leading-[1.7]">
                        Every doubling of nodes searched per second is worth roughly another half-ply of depth.
                        Bitboards turn "which squares do the white pawns attack?" into two shifts and a mask
                        instead of a loop over 64 squares.
                    </p>
                </div>
            </div>
            <div class="skill-group flex gap-4 items-start">
                <span class="text-[#7c3aed] text-lg leading-none mt-[2px] flex-shrink-0">▸</span>
                <div>
                    <p class="text-[#f0f0f0] font-semibold text-sm mb-1">Search without pruning is hopeless</p>
                    <p class="text-[#9ca3af] text-xs leading-[1.7]">
                        The branching factor of chess is ~35. Alpha-beta with good move ordering cuts the effective
                        factor to near its square root, turning a depth that would take days into one that takes
                        a second.
                    </p>
                </div>
            </div>
            <div class="skill-group flex gap-4 items-start">
                <span class="text-[#7c3aed] text-lg leading-none mt-[2px] flex-shrink-0">▸</span>
                <div>
                    <p class="text-[#f0f0f0] font-semibold text-sm mb-1">Evaluation is the art</p>
                    <p class="text-[#9ca3af] text-xs leading-[1.7]">
                        Material alone plays like a beginner. Rewriting the evaluation to tapered PeSTO tables
                        measured +165 Elo on its own - worth as much as an entire batch of search heuristics.
                    </p>
                </div>
            </div>
            <div class="skill-group flex gap-4 items-start">
                <span class="text-[#7c3aed] text-lg leading-none mt-[2px] flex-shrink-0">▸</span>
                <div>
                    <p class="text-[#f0f0f0] font-semibold text-sm mb-1">Rust with zero unsafe chess libs</p>
                    <p class="text-[#9ca3af] text-xs leading-[1.7]">
                        Move generation, hashing, search, and evaluation are all hand-written. The only crates used
                        are for the GUI window - the engine core is pure, portable Rust.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<div class="purple-divider mx-16"></div>

{{-- ─── Architecture ─── --}}
<section id="architecture" class="relative z-[1] px-16 py-20 max-w-[1200px] mx-auto">
    <div class="mb-12">
        <p class="section-label">02 / architecture</p>
        <h2 class="text-[clamp(1.6rem,3vw,2.2rem)] font-bold tracking-[-0.02em]">
            The engine <span class="gradient-text">pipeline</span>
        </h2>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 items-start">
        <div class="flex flex-col gap-4 text-[#9ca3af] text-[.95rem] leading-[1.8]">
            <p>
                A single search request flows through five subsystems. The board layer answers "what is the position
                and what is its hash?"; the move layer generates and applies moves with full undo; the search layer
                explores the tree; the evaluation layer scores the leaves; and the book layer short-circuits the
                opening entirely with known theory.
            </p>
            <p>
                The codebase mirrors this exactly - each concern lives in its own module under
                <span class="text-[#c084fc] font-mono text-[.85rem]">src/</span>, so the search never touches the
                bit-twiddling and the evaluation never touches the GUI.
            </p>

            <div class="flex flex-col gap-4 mt-2">
                <div class="pipe-step">
                    <span class="pipe-idx">1</span>
                    <div>
                        <p class="text-[#f0f0f0] font-semibold text-sm">Board</p>
                        <p class="text-xs leading-[1.7]"><span class="font-mono text-[.75rem] text-[#c084fc]">board/</span> - bitboards, FEN, Zobrist hashing</p>
                    </div>
                </div>
                <div class="pipe-step">
                    <span class="pipe-idx">2</span>
                    <div>
                        <p class="text-[#f0f0f0] font-semibold text-sm">Moves</p>
                        <p class="text-xs leading-[1.7]"><span class="font-mono text-[.75rem] text-[#c084fc]">moves/</span> - generation + make / unmake with undo</p>
                    </div>
                </div>
                <div class="pipe-step">
                    <span class="pipe-idx">3</span>
                    <div>
                        <p class="text-[#f0f0f0] font-semibold text-sm">Search</p>
                        <p class="text-xs leading-[1.7]"><span class="font-mono text-[.75rem] text-[#c084fc]">engine/search.rs</span> - alpha-beta, quiescence, TT</p>
                    </div>
                </div>
                <div class="pipe-step">
                    <span class="pipe-idx">4</span>
                    <div>
                        <p class="text-[#f0f0f0] font-semibold text-sm">Evaluation</p>
                        <p class="text-xs leading-[1.7]"><span class="font-mono text-[.75rem] text-[#c084fc]">engine/eval.rs</span> - material, PSTs, structure, endgame</p>
                    </div>
                </div>
                <div class="pipe-step">
                    <span class="pipe-idx">5</span>
                    <div>
                        <p class="text-[#f0f0f0] font-semibold text-sm">Book</p>
                        <p class="text-xs leading-[1.7]"><span class="font-mono text-[.75rem] text-[#c084fc]">engine/book.rs · polyglot.rs</span> - opening theory</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Module tree --}}
        <div class="terminal-card">
            <div class="terminal-titlebar">
                <span class="t-dot t-dot-red"></span>
                <span class="t-dot t-dot-yellow"></span>
                <span class="t-dot t-dot-green"></span>
                <span class="t-filename">stockshark / src</span>
            </div>
            <div class="terminal-body" style="min-height:0; font-size:.72rem; line-height:1.85;">
                <span class="t-comment">// module layout</span>
                <div class="mt-2"><span class="t-hl">src/</span></div>
                <div class="pl-4"><span class="t-success">main.rs</span><span class="text-[#4b5563]"> - GUI vs UCI mode switch</span></div>
                <div class="pl-4 text-[#4b5563]">├─ <span class="t-hl">board/</span></div>
                <div class="pl-8 text-[#3b0764] text-[.67rem]">bitboard.rs  position.rs  zobrist.rs</div>
                <div class="pl-4 text-[#4b5563]">├─ <span class="t-hl">moves/</span></div>
                <div class="pl-8 text-[#3b0764] text-[.67rem]">generator.rs  make_move.rs</div>
                <div class="pl-4 text-[#4b5563]">├─ <span class="t-hl">engine/</span></div>
                <div class="pl-8 text-[#3b0764] text-[.67rem]">search.rs  eval.rs  tt.rs</div>
                <div class="pl-8 text-[#3b0764] text-[.67rem]">book.rs  polyglot.rs</div>
                <div class="pl-4 text-[#4b5563]">├─ <span class="t-hl">uci/</span></div>
                <div class="pl-8 text-[#3b0764] text-[.67rem]">mod.rs - UCI protocol loop</div>
                <div class="pl-4 text-[#4b5563]">└─ <span class="t-hl">gui/</span></div>
                <div class="pl-8 text-[#3b0764] text-[.67rem]">app.rs - board, eval bar, engine thread</div>
                <div class="mt-2"><span class="t-hl">testing/</span><span class="text-[#4b5563]"> - strength-testing harness</span></div>
                <div class="pl-4 text-[#3b0764] text-[.67rem]">sprt.sh  gauntlet.sh  config.sh  books/</div>
            </div>
        </div>
    </div>
</section>

<div class="purple-divider mx-16"></div>

{{-- ─── Board representation ─── --}}
<section class="relative z-[1] px-16 py-20 max-w-[1200px] mx-auto">
    <div class="mb-12">
        <p class="section-label">03 / board representation</p>
        <h2 class="text-[clamp(1.6rem,3vw,2.2rem)] font-bold tracking-[-0.02em]">
            The board is <span class="gradient-text">twelve 64-bit integers</span>
        </h2>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-start">
        <div class="flex flex-col gap-5 text-[#9ca3af] text-[.95rem] leading-[1.8]">
            <p>
                Rather than an array of squares, the position is stored as <strong class="text-[#f0f0f0]">bitboards</strong>
                - one 64-bit integer per piece type per colour, so 12 in total. Bit <em>N</em> being set means that
                piece occupies square <em>N</em>. Two extra occupancy boards track "all white pieces" and "all black
                pieces".
            </p>
            <p>
                This turns whole-board questions into single machine instructions. Pawn attacks, sliding-piece rays,
                and legal-square masks all become bitwise shifts, ANDs and ORs the CPU executes in one cycle - the
                foundation of the engine's search speed.
            </p>
            <p>
                Each <span class="font-mono text-[.85rem] text-[#c084fc]">Position</span> also carries side-to-move,
                castling rights, the en-passant square, the halfmove clock, a redundant
                <span class="font-mono text-[.82rem]">[Option&lt;Piece&gt;; 64]</span> array for O(1) lookup by
                square, and a <strong class="text-[#f0f0f0]">Zobrist hash</strong>.
            </p>
            <p>
                The Zobrist hash is a 64-bit fingerprint built by XOR-ing a random key for every piece/square
                combination. Because XOR is its own inverse, it's updated <em>incrementally</em> on each move - flip
                the key for the from-square and the to-square rather than rehashing the whole board. That single
                number is what makes the transposition table and repetition detection possible.
            </p>
        </div>

        {{-- Bitboard visual --}}
        <div class="flex flex-col items-center gap-4">
            <div class="mini-board" aria-hidden="true">
                @php
                    // white pawns on rank 2 → the "white pawns" bitboard, marked
                    $pawnRank = 6; // 0-indexed row from top (rank 2)
                @endphp
                @for ($row = 0; $row < 8; $row++)
                    @for ($col = 0; $col < 8; $col++)
                        @php $isLight = ($row + $col) % 2 === 0; @endphp
                        <div class="sq {{ $isLight ? 'light' : 'dark' }} {{ $row === $pawnRank ? 'mark white-p' : '' }}">
                            {{ $row === $pawnRank ? '♙' : '' }}
                        </div>
                    @endfor
                @endfor
            </div>
            <div class="terminal-card w-full">
                <div class="terminal-body" style="min-height:0; padding:.9rem 1.25rem; font-size:.72rem; line-height:1.8;">
                    <span class="t-comment">// white_pawns bitboard, starting position</span>
                    <div class="mt-1 text-[#9ca3af]">0b00000000</div>
                    <div class="text-[#9ca3af]">&nbsp;&nbsp;00000000</div>
                    <div class="text-[#9ca3af]">&nbsp;&nbsp;00000000</div>
                    <div class="text-[#9ca3af]">&nbsp;&nbsp;00000000</div>
                    <div class="text-[#9ca3af]">&nbsp;&nbsp;00000000</div>
                    <div class="text-[#9ca3af]">&nbsp;&nbsp;00000000</div>
                    <div class="text-[#22d3a0]">&nbsp;&nbsp;11111111 <span class="text-[#4b5563]">← rank 2</span></div>
                    <div class="text-[#9ca3af]">&nbsp;&nbsp;00000000</div>
                </div>
            </div>
        </div>
    </div>
</section>

<div class="purple-divider mx-16"></div>

{{-- ─── Move generation ─── --}}
<section class="relative z-[1] px-16 py-20 max-w-[1200px] mx-auto">
    <div class="mb-12">
        <p class="section-label">04 / move generation</p>
        <h2 class="text-[clamp(1.6rem,3vw,2.2rem)] font-bold tracking-[-0.02em]">
            Generate fast, <span class="gradient-text">undo faster</span>
        </h2>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 items-start">
        <div class="flex flex-col gap-5 text-[#9ca3af] text-[.95rem] leading-[1.8]">
            <p>
                <span class="font-mono text-[.85rem] text-[#c084fc]">generator.rs</span> produces all
                <em>pseudo-legal</em> moves; the search filters out any that leave the king in check. Splitting it
                this way is a deliberate speed trade - full legality checks are expensive, and most illegal moves are
                never reached once a branch is pruned.
            </p>
            <ul class="flex flex-col gap-2.5 list-none">
                <li class="flex gap-3"><span class="text-[#7c3aed] text-[.7rem] mt-[5px]">▸</span><span><strong class="text-[#f0f0f0]">Pawns</strong> - single/double pushes, all four promotions, diagonal captures, en passant.</span></li>
                <li class="flex gap-3"><span class="text-[#7c3aed] text-[.7rem] mt-[5px]">▸</span><span><strong class="text-[#f0f0f0]">Sliding pieces</strong> - ray-casting loops in each direction, stopping at the first blocker.</span></li>
                <li class="flex gap-3"><span class="text-[#7c3aed] text-[.7rem] mt-[5px]">▸</span><span><strong class="text-[#f0f0f0]">Castling</strong> - enforces all five FIDE rules: king &amp; rook unmoved, clear path, and the king never in, through, or into check.</span></li>
            </ul>
            <p>
                The real trick is the undo path. <span class="font-mono text-[.85rem] text-[#c084fc]">make_move</span>
                applies a move and returns an <span class="font-mono text-[.82rem]">Undo</span> struct capturing
                everything needed to reverse it - previous castling rights, en-passant square, halfmove clock, the
                captured piece, and the prior Zobrist hash.
            </p>
            <p>
                <span class="font-mono text-[.85rem] text-[#c084fc]">unmake_move</span> restores all of it with
                <strong class="text-[#f0f0f0]">no cloning of the position</strong>. Since the search visits millions
                of nodes, mutating one shared board and stepping back out is dramatically faster than copying the
                board at every node.
            </p>
        </div>

        {{-- Make/unmake terminal --}}
        <div class="terminal-card">
            <div class="terminal-titlebar">
                <span class="t-dot t-dot-red"></span>
                <span class="t-dot t-dot-yellow"></span>
                <span class="t-dot t-dot-green"></span>
                <span class="t-filename">moves / make_move.rs</span>
            </div>
            <div class="terminal-body" style="min-height:0; font-size:.72rem; line-height:1.9;">
                <span class="t-comment">// mutate in place, remember how to undo</span>
                <div class="mt-1"><span style="color:#c084fc">let</span> undo = pos.make_move(mv);</div>
                <div class="pl-4 text-[#4b5563]">↳ Undo {</div>
                <div class="pl-8 text-[#9ca3af]">castling, ep_square,</div>
                <div class="pl-8 text-[#9ca3af]">halfmove_clock,</div>
                <div class="pl-8 text-[#9ca3af]">captured: <span class="t-hl">Some(Pawn)</span>,</div>
                <div class="pl-8 text-[#9ca3af]">zobrist: <span class="t-hl">0x9f3a…</span>,</div>
                <div class="pl-4 text-[#4b5563]">}</div>
                <div class="mt-3"><span class="t-comment">// …search deeper, then step back</span></div>
                <div>pos.unmake_move(mv, undo);</div>
                <div class="pl-4 t-success">✓ position restored, no alloc</div>
            </div>
        </div>
    </div>
</section>

<div class="purple-divider mx-16"></div>

{{-- ─── Search ─── --}}
<section class="relative z-[1] px-16 py-20 max-w-[1200px] mx-auto">
    <div class="mb-12">
        <p class="section-label">05 / the search</p>
        <h2 class="text-[clamp(1.6rem,3vw,2.2rem)] font-bold tracking-[-0.02em]">
            Where the strength <span class="gradient-text">comes from</span>
        </h2>
    </div>

    <p class="text-[#9ca3af] text-[.95rem] leading-[1.8] max-w-[720px] mb-10">
        The heart of the engine is an <strong class="text-[#f0f0f0]">iterative-deepening alpha-beta search with
        quiescence</strong>. On its own, alpha-beta prunes; but its power depends almost entirely on searching the
        best moves first. StockShark layers move-ordering heuristics, a transposition table, and a battery of modern
        pruning and reduction techniques on top - each one kept only after game testing proved it made the engine
        stronger.
    </p>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

        <div class="skill-group">
            <p class="font-mono text-[.7rem] text-[#a855f7] tracking-widest uppercase mb-2">Alpha-beta pruning</p>
            <p class="text-[#9ca3af] text-xs leading-[1.7]">
                Minimax with cutoffs: once a move is proven good enough, any opponent reply that does worse for us is
                never explored. With perfect ordering this halves the effective branching factor at every ply.
            </p>
        </div>

        <div class="skill-group">
            <p class="font-mono text-[.7rem] text-[#a855f7] tracking-widest uppercase mb-2">Iterative deepening</p>
            <p class="text-[#9ca3af] text-xs leading-[1.7]">
                Search depth 1, then 2, then 3… until time runs out - each shallow pass supplies move ordering that
                generates cutoffs in the next. The engine allots ~1/25 of its clock per move and reserves a safety
                margin so it always answers before the deadline. Removing an old fixed depth-6 cap measured +125 Elo.
            </p>
        </div>

        <div class="skill-group">
            <p class="font-mono text-[.7rem] text-[#a855f7] tracking-widest uppercase mb-2">Aspiration windows</p>
            <p class="text-[#9ca3af] text-xs leading-[1.7]">
                From depth 5 the search opens a narrow window around the previous depth's score instead of (−∞, +∞).
                Most searches land inside it and finish faster; on a fail the window widens and the search retries.
            </p>
        </div>

        <div class="skill-group">
            <p class="font-mono text-[.7rem] text-[#a855f7] tracking-widest uppercase mb-2">Move ordering</p>
            <p class="text-[#9ca3af] text-xs leading-[1.7]">
                Tried in order: the TT's best move, then captures by MVV-LVA (most valuable victim / least valuable
                attacker), then killer moves, then the history heuristic. Good ordering is the whole game.
            </p>
        </div>

        <div class="skill-group">
            <p class="font-mono text-[.7rem] text-[#a855f7] tracking-widest uppercase mb-2">Principal variation search</p>
            <p class="text-[#9ca3af] text-xs leading-[1.7]">
                The first move gets a full window; every later move is probed with a zero-width window and only
                re-searched if it unexpectedly beats alpha. Good ordering makes the cheap probes succeed almost
                every time.
            </p>
        </div>

        <div class="skill-group">
            <p class="font-mono text-[.7rem] text-[#a855f7] tracking-widest uppercase mb-2">Null-move pruning</p>
            <p class="text-[#9ca3af] text-xs leading-[1.7]">
                If handing the opponent a free move still leaves the score above beta, the subtree is pruned.
                Disabled in check, near mate, and in pawn-only endings where the zugzwang assumption breaks.
            </p>
        </div>

        <div class="skill-group">
            <p class="font-mono text-[.7rem] text-[#a855f7] tracking-widest uppercase mb-2">Late move reductions</p>
            <p class="text-[#9ca3af] text-xs leading-[1.7]">
                Quiet moves ordered late are searched at reduced depth first, with a log-scaled reduction eased for
                PV nodes and killers. Anything that beats alpha gets re-searched at full depth.
            </p>
        </div>

        <div class="skill-group">
            <p class="font-mono text-[.7rem] text-[#a855f7] tracking-widest uppercase mb-2">Check extensions</p>
            <p class="text-[#9ca3af] text-xs leading-[1.7]">
                When the side to move is in check, the search goes one ply deeper instead of dropping into
                quiescence, so forcing sequences are fully resolved rather than cut off mid-attack.
            </p>
        </div>

        <div class="skill-group">
            <p class="font-mono text-[.7rem] text-[#a855f7] tracking-widest uppercase mb-2">Forward pruning</p>
            <p class="text-[#9ca3af] text-xs leading-[1.7]">
                Reverse futility cuts when the static eval already beats beta by a depth-scaled margin; futility and
                late-move pruning skip quiet moves near the leaves that provably can't reach alpha.
            </p>
        </div>

        <div class="skill-group">
            <p class="font-mono text-[.7rem] text-[#a855f7] tracking-widest uppercase mb-2">Quiescence search</p>
            <p class="text-[#9ca3af] text-xs leading-[1.7]">
                At leaf nodes the search keeps going on captures only until the position is "quiet", so it never
                evaluates a position halfway through a queen trade. Delta pruning skips captures that can't raise
                the score to alpha even in the best case.
            </p>
        </div>

        <div class="skill-group">
            <p class="font-mono text-[.7rem] text-[#a855f7] tracking-widest uppercase mb-2">Transposition table</p>
            <p class="text-[#9ca3af] text-xs leading-[1.7]">
                A 16 MB hash table keyed by Zobrist hash stores each position's searched depth, best move, and whether
                the score is exact or a bound. Positions reachable by different move orders are searched once, not
                thousands of times.
            </p>
        </div>

        <div class="skill-group">
            <p class="font-mono text-[.7rem] text-[#a855f7] tracking-widest uppercase mb-2">Repetition &amp; contempt</p>
            <p class="text-[#9ca3af] text-xs leading-[1.7]">
                Every hash on the path is tracked; a move into a twice-seen position scores as a draw. A −25 cp
                contempt factor nudges the engine to keep pressing for a win rather than repeat.
            </p>
        </div>
    </div>

    {{-- Search output terminal --}}
    <div class="terminal-card mt-8">
        <div class="terminal-titlebar">
            <span class="t-dot t-dot-red"></span>
            <span class="t-dot t-dot-yellow"></span>
            <span class="t-dot t-dot-green"></span>
            <span class="t-filename">engine / search.rs - iterative deepening</span>
        </div>
        <div class="terminal-body" style="min-height:0; font-size:.73rem; line-height:1.9;">
            <span class="t-comment"># depth grows until the time budget is spent</span>
            <div><span class="t-hl">info</span> depth 6&nbsp;&nbsp;score cp <span class="t-success">+28</span>&nbsp;&nbsp;nodes <span class="t-success">142,880</span>&nbsp;&nbsp;tt-hits <span class="t-warn">31%</span></div>
            <div><span class="t-hl">info</span> depth 8&nbsp;&nbsp;score cp <span class="t-success">+34</span>&nbsp;&nbsp;nodes <span class="t-success">1,284,301</span>&nbsp;&nbsp;tt-hits <span class="t-warn">44%</span></div>
            <div><span class="t-hl">info</span> depth 10 score cp <span class="t-success">+41</span>&nbsp;&nbsp;nodes <span class="t-success">9,772,140</span>&nbsp;&nbsp;tt-hits <span class="t-warn">58%</span></div>
            <div><span class="t-hl">info</span> pv <span class="t-hl">e2e4 e7e5 g1f3 b8c6 f1b5 a7a6 b5a4</span></div>
            <div class="mt-1">bestmove <span class="t-success">e2e4</span>&nbsp;&nbsp;<span class="t-warn">time 1.21s</span></div>
        </div>
    </div>
</section>

<div class="purple-divider mx-16"></div>

{{-- ─── Evaluation ─── --}}
<section class="relative z-[1] px-16 py-20 max-w-[1200px] mx-auto">
    <div class="mb-12">
        <p class="section-label">06 / evaluation</p>
        <h2 class="text-[clamp(1.6rem,3vw,2.2rem)] font-bold tracking-[-0.02em]">
            Turning a position into a <span class="gradient-text">number</span>
        </h2>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-start">
        <div class="flex flex-col gap-5 text-[#9ca3af] text-[.95rem] leading-[1.8]">
            <p>
                At every leaf the engine scores the position in <strong class="text-[#f0f0f0]">centipawns</strong>
                (hundredths of a pawn), always from the side-to-move's perspective. Material and placement are fused
                into <strong class="text-[#f0f0f0]">tapered PeSTO piece-square tables</strong> - the Texel-tuned
                values from the chess-programming literature.
            </p>
            <p>
                Every piece has <em>two</em> tables - a middlegame set and an endgame set - and the final score
                blends them, weighted by a game phase computed from the remaining material (minor piece = 1,
                rook = 2, queen = 4; full board = 24). Values shift smoothly as pieces come off - a knight on the
                rim, a centralised king, an advanced pawn are all worth different amounts in the opening than in the
                endgame - instead of flipping abruptly at a fixed material threshold, as earlier versions did.
                Switching to this scheme measured <strong class="text-[#f0f0f0]">+165 Elo</strong> on its own.
            </p>
            <p>
                Mobility, king safety, and structural terms add the positional judgement that separates a club
                player from a master - and dedicated endgame coordination bonuses let it actually finish won endings
                like K+R vs K instead of shuffling until the 50-move rule.
            </p>
        </div>

        <div class="grid grid-cols-1 gap-3">
            <div class="skill-group">
                <p class="font-mono text-[.7rem] text-[#a855f7] tracking-widest uppercase mb-2">Mobility</p>
                <p class="text-[#9ca3af] text-xs leading-[1.7]">
                    Knights, bishops, rooks and queens earn a per-square bonus for every square they can reach,
                    centred so a typically-placed piece scores near zero and weighted per piece type.
                </p>
            </div>
            <div class="skill-group">
                <p class="font-mono text-[.7rem] text-[#a855f7] tracking-widest uppercase mb-2">King safety</p>
                <p class="text-[#9ca3af] text-xs leading-[1.7]">
                    A pawn-shield term rewards pawns in front of the king and fades toward the endgame. Deliberately
                    cheap: a fuller version that also scanned enemy attacks around the king measured −16 Elo and was
                    cut, because it ran at every leaf of the search.
                </p>
            </div>
            <div class="skill-group">
                <p class="font-mono text-[.7rem] text-[#a855f7] tracking-widest uppercase mb-2">Pawn structure</p>
                <p class="text-[#9ca3af] text-xs leading-[1.7]">
                    Doubled pawns −15 cp, isolated pawns −20 cp, and a passed-pawn bonus that scales from +15 cp at
                    home up to +115 cp on the 7th rank.
                </p>
            </div>
            <div class="skill-group">
                <p class="font-mono text-[.7rem] text-[#a855f7] tracking-widest uppercase mb-2">Piece activity</p>
                <p class="text-[#9ca3af] text-xs leading-[1.7]">
                    Rook on an open file +20 cp, semi-open file +10 cp, and a +30 cp bishop-pair bonus for keeping
                    both bishops.
                </p>
            </div>
            <div class="skill-group">
                <p class="font-mono text-[.7rem] text-[#a855f7] tracking-widest uppercase mb-2">Endgame coordination</p>
                <p class="text-[#9ca3af] text-xs leading-[1.7]">
                    With a material edge, up to +60 cp for driving the enemy king to the edge and +60 cp for keeping
                    the kings close - the "box" technique for mating with K+Q or K+R.
                </p>
            </div>
            <div class="skill-group">
                <p class="font-mono text-[.7rem] text-[#a855f7] tracking-widest uppercase mb-2">Insufficient material</p>
                <p class="text-[#9ca3af] text-xs leading-[1.7]">
                    Instantly scored a draw for K vs K, K+N vs K, K+B vs K, and K+B vs K+B with both bishops on the
                    same colour.
                </p>
            </div>
        </div>
    </div>
</section>

<div class="purple-divider mx-16"></div>

{{-- ─── Strength & testing ─── --}}
<section id="testing" class="relative z-[1] px-16 py-20 max-w-[1200px] mx-auto">
    <div class="mb-12">
        <p class="section-label">07 / strength &amp; testing</p>
        <h2 class="text-[clamp(1.6rem,3vw,2.2rem)] font-bold tracking-[-0.02em]">
            Measured, <span class="gradient-text">not guessed</span>
        </h2>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 items-start">
        <div class="flex flex-col gap-5 text-[#9ca3af] text-[.95rem] leading-[1.8]">
            <p>
                Every change to the engine was <strong class="text-[#f0f0f0]">kept or discarded based on game
                results</strong>, never intuition. Matches run under
                <span class="text-[#c084fc] font-mono text-[.85rem]">fastchess</span> against
                <strong class="text-[#f0f0f0]">Stockfish 18</strong> throttled to fixed strengths via its
                <span class="font-mono text-[.82rem]">UCI_Elo</span> option - 8s + 0.08s per side, from a book of
                99 balanced openings, 8 games in parallel.
            </p>
            <p>
                Two scripts drive it. <span class="font-mono text-[.85rem] text-[#c084fc]">sprt.sh</span> is the
                <strong class="text-[#f0f0f0]">A/B gate</strong>: each candidate build plays the previous one
                head-to-head under a <strong class="text-[#f0f0f0]">sequential probability ratio test</strong>
                (SPRT) that stops as soon as the result is statistically decided. A change ships only when the data
                rejects "no improvement". <span class="font-mono text-[.85rem] text-[#c084fc]">gauntlet.sh</span>
                handles <strong class="text-[#f0f0f0]">absolute calibration</strong>: the engine plays Stockfish
                across a spread of Elo levels, and where it scores ~50%, its rating ≈ that level - the conversion
                is only trusted near 50%, where it's least sensitive to noise.
            </p>
            <p>
                The loop caught things no amount of code reading would. The very first match was a clean sweep of
                losses - not from bad moves, but from overrunning the clock by milliseconds, so a time-safety margin
                became the first fix. The engine was also self-throttling at a fixed depth 6 and leaving most of its
                clock unused; removing that cap was the single cheapest large gain. And a full king-safety term
                (pawn shield <em>plus</em> scanning enemy attacks around the king) measured
                <strong class="text-[#f0f0f0]">−16 Elo</strong> - the per-node cost outweighed the knowledge - while
                cutting it back to the cheap pawn-shield half turned the same batch into a
                <strong class="text-[#f0f0f0]">+32</strong> gain.
            </p>
            <p class="text-[.85rem] text-[#4b5563]">
                Ratings are on Stockfish's UCI_Elo scale at a fast time control, which reads higher than public
                lists like CCRL or FIDE - a consistent relative yardstick for progress, not a guaranteed
                list rating.
            </p>
        </div>

        {{-- SPRT progression terminal --}}
        <div class="terminal-card">
            <div class="terminal-titlebar">
                <span class="t-dot t-dot-red"></span>
                <span class="t-dot t-dot-yellow"></span>
                <span class="t-dot t-dot-green"></span>
                <span class="t-filename">testing / sprt.sh - validated builds</span>
            </div>
            <div class="terminal-body" style="min-height:0; font-size:.72rem; line-height:1.95;">
                <span class="t-comment"># every build A/B tested against the last</span>
                <div class="mt-1"><span class="t-hl">baseline</span>&nbsp;&nbsp;starting point<span class="text-[#4b5563]"> ─────────────── </span><span class="t-warn">~2060 Elo</span></div>
                <div><span class="t-hl">v2</span>&nbsp;&nbsp;search to the clock, not depth 6&nbsp;&nbsp;<span class="t-success">+125 ±35</span></div>
                <div><span class="t-hl">v3</span>&nbsp;&nbsp;null-move, PVS, LMR, check ext&nbsp;&nbsp;&nbsp;&nbsp;<span class="t-success">+165 ±40</span></div>
                <div><span class="t-hl">v4</span>&nbsp;&nbsp;aspiration windows + delta&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span class="t-success">+78 ±23</span></div>
                <div><span class="t-hl">v5</span>&nbsp;&nbsp;futility / LMP, log-based LMR&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span class="t-success">+15 ±10</span></div>
                <div><span class="t-hl">v6</span>&nbsp;&nbsp;tapered PeSTO evaluation&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span class="t-success">+165 ±36</span></div>
                <div><span class="t-hl">v8</span>&nbsp;&nbsp;mobility + pawn-shield safety&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span class="t-success">+32 ±15</span></div>
                <div class="mt-2"><span class="t-comment"># rejected: full king safety scan </span><span class="t-warn">−16 Elo ✗</span></div>
                <div class="mt-2"><span class="t-comment"># gauntlet calibration</span></div>
                <div><span class="t-hl">57.9%</span> vs SF 2400 · <span class="t-hl">44.6%</span> vs 2500 · <span class="t-hl">33.8%</span> vs 2600</div>
                <div class="mt-1">crossover&nbsp;&nbsp;<span class="t-success">≈ 2460 Elo</span>&nbsp;&nbsp;<span class="text-[#4b5563]">(+400 measured)</span></div>
            </div>
        </div>
    </div>
</section>

<div class="purple-divider mx-16"></div>

{{-- ─── Opening book ─── --}}
<section class="relative z-[1] px-16 py-20 max-w-[1200px] mx-auto">
    <div class="mb-12">
        <p class="section-label">08 / opening book</p>
        <h2 class="text-[clamp(1.6rem,3vw,2.2rem)] font-bold tracking-[-0.02em]">
            Standing on <span class="gradient-text">centuries of theory</span>
        </h2>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 items-start">
        <div class="flex flex-col gap-5 text-[#9ca3af] text-[.95rem] leading-[1.8]">
            <p>
                No search is needed for well-known openings - they've been analysed for hundreds of years. StockShark
                plays book moves instantly and only switches to its own search once the position leaves theory.
            </p>
            <p>
                It reads the standard <strong class="text-[#f0f0f0]">Polyglot</strong>
                <span class="font-mono text-[.82rem]">.bin</span> format used across the chess world. Drop a book
                like <span class="font-mono text-[.82rem] text-[#c084fc]">Titans.bin</span> beside the binary and the
                engine loads it automatically, computing the Polyglot-compatible Zobrist hash (a separate key table
                from its internal one, required for cross-compatibility) and binary-searching the sorted file. Moves
                are chosen weighted by their stored grandmaster frequency, so mainlines appear often and sidelines
                occasionally.
            </p>
            <p>
                With no book file present it falls back to <strong class="text-[#f0f0f0]">~35 hardcoded opening
                lines</strong> covering every main system - Ruy Lopez, Italian, Sicilian, French, Caro-Kann, Queen's
                Gambit, King's Indian, Nimzo-Indian and more. A per-game seed from the system clock picks among
                candidates, so no two games open the same way.
            </p>
        </div>

        <div class="terminal-card">
            <div class="terminal-titlebar">
                <span class="t-dot t-dot-red"></span>
                <span class="t-dot t-dot-yellow"></span>
                <span class="t-dot t-dot-green"></span>
                <span class="t-filename">engine / polyglot.rs</span>
            </div>
            <div class="terminal-body" style="min-height:0; font-size:.73rem; line-height:1.9;">
                <div class="t-success">📖 Loaded: Titans.bin <span class="text-[#4b5563]">(1.9 MB)</span></div>
                <div class="mt-2 t-comment"># position hashed → binary search</div>
                <div><span class="t-hl">book</span> hash <span class="text-[#9ca3af]">0x463b02…</span> → 4 candidates</div>
                <div class="pl-4"><span class="t-hl">e2e4</span> <span class="text-[#4b5563]">weight 8420</span></div>
                <div class="pl-4"><span class="t-hl">d2d4</span> <span class="text-[#4b5563]">weight 6110</span></div>
                <div class="pl-4"><span class="t-hl">g1f3</span> <span class="text-[#4b5563]">weight 2740</span></div>
                <div class="pl-4"><span class="t-hl">c2c4</span> <span class="text-[#4b5563]">weight 1980</span></div>
                <div class="mt-1">played <span class="t-success">e2e4</span> <span class="text-[#4b5563]">(Book…)</span></div>
            </div>
        </div>
    </div>
</section>

<div class="purple-divider mx-16"></div>

{{-- ─── Interfaces ─── --}}
<section class="relative z-[1] px-16 py-20 max-w-[1200px] mx-auto">
    <div class="mb-12">
        <p class="section-label">09 / interfaces</p>
        <h2 class="text-[clamp(1.6rem,3vw,2.2rem)] font-bold tracking-[-0.02em]">
            A GUI to play, <span class="gradient-text">UCI to compete</span>
        </h2>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 items-start">
        <div class="skill-group flex flex-col gap-3">
            <p class="text-[#f0f0f0] font-semibold">Native GUI · egui / eframe</p>
            <p class="text-[#9ca3af] text-[.9rem] leading-[1.8]">
                A self-contained desktop app - the board is drawn as 64 rectangles with Unicode piece glyphs, so
                there are no image assets to ship. It offers four game modes (Human/Engine in any combination), a
                live eval bar, an adjustable 1–12 ply depth slider, board flip, full move-by-move game review with
                the arrow keys, and draw detection.
            </p>
            <p class="text-[#9ca3af] text-[.9rem] leading-[1.8]">
                Search runs on a background thread and is delivered to the UI through an
                <span class="font-mono text-[.8rem]">Arc&lt;Mutex&lt;…&gt;&gt;</span> polled each frame, so the
                interface never freezes while the engine thinks.
            </p>
        </div>

        <div class="skill-group flex flex-col gap-3">
            <p class="text-[#f0f0f0] font-semibold">UCI protocol · tournament ready</p>
            <p class="text-[#9ca3af] text-[.9rem] leading-[1.8]">
                Launched with <span class="font-mono text-[.8rem] text-[#c084fc]">--uci</span>, StockShark speaks the
                Universal Chess Interface - the lingua franca of chess engines. That makes it a drop-in engine for
                Arena, Cutechess, and Lichess bots.
            </p>
            <p class="text-[#9ca3af] text-[.9rem] leading-[1.8]">
                It handles <span class="font-mono text-[.8rem]">uci</span>,
                <span class="font-mono text-[.8rem]">isready</span>,
                <span class="font-mono text-[.8rem]">ucinewgame</span>,
                <span class="font-mono text-[.8rem]">position</span>,
                <span class="font-mono text-[.8rem]">go</span> and
                <span class="font-mono text-[.8rem]">stop</span>, tracking position history across commands so
                repetition detection stays correct in match play.
            </p>
        </div>
    </div>
</section>

<div class="purple-divider mx-16"></div>

{{-- ─── Tech stack ─── --}}
<section class="relative z-[1] px-16 py-20 max-w-[1200px] mx-auto">
    <div class="mb-12">
        <p class="section-label">10 / tech stack</p>
        <h2 class="text-[clamp(1.6rem,3vw,2.2rem)] font-bold tracking-[-0.02em]">
            Built with <span class="gradient-text">these tools</span>
        </h2>
    </div>

    <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
        <div class="skill-group">
            <p class="font-mono text-[.7rem] text-[#a855f7] tracking-widest uppercase mb-3">Language</p>
            <p class="text-[#f0f0f0] font-semibold mb-1">Rust</p>
            <p class="text-[#9ca3af] text-xs leading-[1.6]">Safe, zero-cost abstractions with release builds at opt-level 3 and full LTO. The whole engine core is hand-written - no chess crates.</p>
        </div>
        <div class="skill-group">
            <p class="font-mono text-[.7rem] text-[#a855f7] tracking-widest uppercase mb-3">Board</p>
            <p class="text-[#f0f0f0] font-semibold mb-1">Bitboards + Zobrist</p>
            <p class="text-[#9ca3af] text-xs leading-[1.6]">12 piece bitboards and an incrementally-updated 64-bit hash powering the transposition table and repetition detection.</p>
        </div>
        <div class="skill-group">
            <p class="font-mono text-[.7rem] text-[#a855f7] tracking-widest uppercase mb-3">Search</p>
            <p class="text-[#f0f0f0] font-semibold mb-1">Alpha-Beta + TT</p>
            <p class="text-[#9ca3af] text-xs leading-[1.6]">Iterative deepening with quiescence, null-move pruning, PVS, late-move reductions, aspiration windows, and a 16 MB transposition table.</p>
        </div>
        <div class="skill-group">
            <p class="font-mono text-[.7rem] text-[#a855f7] tracking-widest uppercase mb-3">Evaluation</p>
            <p class="text-[#f0f0f0] font-semibold mb-1">Tapered PeSTO</p>
            <p class="text-[#9ca3af] text-xs leading-[1.6]">Phase-blended material and piece-square tables with mobility, pawn structure, king safety and endgame king coordination.</p>
        </div>
        <div class="skill-group">
            <p class="font-mono text-[.7rem] text-[#a855f7] tracking-widest uppercase mb-3">Opening book</p>
            <p class="text-[#f0f0f0] font-semibold mb-1">Polyglot</p>
            <p class="text-[#9ca3af] text-xs leading-[1.6]">Reads any standard <span class="font-mono text-[.72rem]">.bin</span> book with frequency-weighted move selection, plus ~35 built-in fallback lines.</p>
        </div>
        <div class="skill-group">
            <p class="font-mono text-[.7rem] text-[#a855f7] tracking-widest uppercase mb-3">GUI</p>
            <p class="text-[#f0f0f0] font-semibold mb-1">egui / eframe</p>
            <p class="text-[#9ca3af] text-xs leading-[1.6]">Immediate-mode desktop UI with a threaded engine, live eval bar, depth slider and full game review.</p>
        </div>
        <div class="skill-group">
            <p class="font-mono text-[.7rem] text-[#a855f7] tracking-widest uppercase mb-3">Protocol</p>
            <p class="text-[#f0f0f0] font-semibold mb-1">UCI</p>
            <p class="text-[#9ca3af] text-xs leading-[1.6]">Standard interface for Arena, Cutechess and Lichess bots - a single portable binary with zero runtime dependencies.</p>
        </div>
        <div class="skill-group">
            <p class="font-mono text-[.7rem] text-[#a855f7] tracking-widest uppercase mb-3">Testing</p>
            <p class="text-[#f0f0f0] font-semibold mb-1">fastchess + SPRT</p>
            <p class="text-[#9ca3af] text-xs leading-[1.6]">Every change A/B tested with a sequential probability ratio test and calibrated against Stockfish gauntlets at fixed Elo levels.</p>
        </div>
    </div>

    <div class="mt-10">
        <a href="https://github.com/TomH-2004/StockShark" class="btn-primary">View source on GitHub →</a>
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

</body>
</html>
