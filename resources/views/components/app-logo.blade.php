<a href="{{ route('home') }}" class="block px-1 py-1 group" title="Back to homepage" aria-label="Kevin Decena site logo">
    {{-- Same artwork as public/images/logo.svg, themed with Tailwind classes. --}}
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="32 0 136 140" class="w-auto h-14 transition duration-200 dark:drop-shadow-[0_0_4px_var(--color-neon-cyan)] group-hover:scale-105" aria-hidden="true">
        <g fill="none" stroke-linejoin="round">
            {{-- Circuit traces with hexagon terminals --}}
            <g class="stroke-cyan-700 fill-cyan-700 dark:stroke-neon-cyan dark:fill-neon-cyan">
                <polyline points="136.4,49 148.4,49 158.4,49" fill="none" stroke-width="1.5" />
                <polygon points="158.4,44.5 162.3,46.8 162.3,51.3 158.4,53.5 154.5,51.3 154.5,46.8" />
            </g>
            <g class="stroke-fuchsia-600 fill-fuchsia-600 dark:stroke-neon-magenta dark:fill-neon-magenta">
                <polyline points="63.6,91 51.6,91 41.6,91" fill="none" stroke-width="1.5" />
                <polygon points="41.6,86.5 45.5,88.8 45.5,93.3 41.6,95.5 37.7,93.3 37.7,88.8" />
            </g>
            <g class="stroke-purple-700 fill-purple-700 dark:stroke-neon-purple dark:fill-neon-purple">
                <polyline points="100,28 100,16 86,8" fill="none" stroke-width="1.5" />
                <polygon points="86,3.5 89.9,5.8 89.9,10.3 86,12.5 82.1,10.3 82.1,5.8" />
                <polyline points="100,112 100,124 114,132" fill="none" stroke-width="1.5" />
                <polygon points="114,127.5 117.9,129.8 117.9,134.3 114,136.5 110.1,134.3 110.1,129.8" />
            </g>

            {{-- Hexagon borders: dim outline, a running neon trace over it, and a pulsing inner hexagon --}}
            <polygon points="100,28 136.4,49 136.4,91 100,112 63.6,91 63.6,49" class="stroke-cyan-700/40 dark:stroke-neon-cyan/40" stroke-width="2.5" />
            <polygon points="100,28 136.4,49 136.4,91 100,112 63.6,91 63.6,49" pathLength="100" class="stroke-cyan-700 dark:stroke-neon-cyan logo-hex-trace" stroke-width="3" stroke-linecap="round" />
            <polygon points="100,35 130.3,52.5 130.3,87.5 100,105 69.7,87.5 69.7,52.5" class="stroke-purple-700/30 dark:stroke-neon-purple/50 logo-hex-inner" />

            {{-- KD letters (Audiowide-style paths) --}}
            <g class="stroke-fuchsia-600 dark:stroke-neon-magenta" stroke-width="5">
                <path d="M76.5 60.5V79.5M78.5 70L95.5 58.5" stroke-linecap="square" />
                <path d="M84.5 65.9L95.5 81.5" />
                <path d="M104.5 60.5H115.5Q124.5 60.5 124.5 69.5V70.5Q124.5 79.5 115.5 79.5H104.5Z" />
            </g>
        </g>
    </svg>
</a>
