<svg
    class="sk-panel"
    viewBox="0 0 504 672"
    preserveAspectRatio="xMidYMid slice"
    fill="none"
    stroke="var(--ink)"
    stroke-width="2.5"
    stroke-linecap="round"
    stroke-linejoin="round"
>
    <defs>
        <pattern id="cb-grid" width="28" height="28" patternUnits="userSpaceOnUse">
            <path d="M27.500 0V27.500H0" stroke="var(--squares)" stroke-width="1" stroke-linecap="butt" />
        </pattern>
        <pattern id="cb-hatch" width="9" height="9" patternUnits="userSpaceOnUse" patternTransform="rotate(45)">
            <path d="M0 0V9" stroke="var(--ink)" stroke-width="2" opacity=".55" />
        </pattern>
    </defs>
    <path d="M0 0H504V672H0Z" fill="var(--sk-surface)" stroke="none" />
    <path d="M0 0H504V672H0Z" fill="url(#cb-grid)" stroke="none" />
    <g transform="translate(-.5 -.5)">
        @if ($code)
            <path d="M56 420H448" stroke="var(--sk-highlight)" stroke-width="42" stroke-linecap="butt" />
            <g stroke-width="1.5" opacity=".6">
                <path d="M28 252H476M28 420H476" stroke-dasharray="7 7" />
                <circle cx="252" cy="336" r="140" stroke-dasharray="2 8" />
                <path d="M252 168V504M244 336h16" />
            </g>
            <text
                x="250"
                y="420"
                text-anchor="middle"
                font-size="238"
                font-weight="600"
                letter-spacing="-4"
                stroke-width="7"
            >
                {{ $code }}
            </text>
            <text
                x="250"
                y="420"
                text-anchor="middle"
                font-size="238"
                font-weight="600"
                letter-spacing="-4"
                fill="var(--sk-surface)"
                stroke="none"
            >
                {{ $code }}
            </text>
            <text
                x="250"
                y="420"
                text-anchor="middle"
                font-size="238"
                font-weight="600"
                letter-spacing="-4"
                fill="url(#cb-hatch)"
                stroke="none"
            >
                {{ $code }}
            </text>
            <g fill="var(--sk-surface)">
                <circle cx="252" cy="196" r="6" />
                <circle cx="252" cy="476" r="6" />
                <circle cx="112" cy="336" r="6" />
                <circle cx="392" cy="336" r="6" />
            </g>
        @else
            <path
                d="M56 560V476L140 392 224 420 308 252 392 140V560Z"
                fill="url(#cb-hatch)"
                stroke="none"
                opacity=".75"
            />
            <path d="M56 84V560H448M49 96l7-12 7 12M436 553l12 7-12 7" />
            <path d="M56 504 420 140" stroke-width="2" stroke-dasharray="9 9" opacity=".7" />
            <path d="M308 252V560M56 252H308" stroke-width="1.5" stroke-dasharray="3 7" opacity=".7" />
            <circle cx="308" cy="252" r="56" stroke-width="1.5" stroke-dasharray="2 8" />
            <path d="M56 476 140 392 224 420 308 252 392 140" stroke-width="3.5" />
            <g fill="var(--sk-surface)">
                <circle cx="140" cy="392" r="6" />
                <circle cx="224" cy="420" r="6" />
                <circle cx="392" cy="140" r="6" />
            </g>
            <circle cx="308" cy="252" r="11" fill="var(--sk-highlight)" />
            <path
                d="M140 553v14M224 553v14M308 553v14M392 553v14M49 476h14M49 392h14M49 308h14M49 224h14M49 140h14"
                stroke-width="2"
            />
        @endif
    </g>
</svg>
