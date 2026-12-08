<div class="relative" data-theme-switcher>
    <button
        type="button"
        data-theme-toggle
        class="flex h-9 w-9 items-center justify-center rounded-full border border-line bg-panel/50 text-ink transition hover:border-ink/30 hover:bg-sand/60"
        aria-label="Tema tampilan: Sistem"
        aria-haspopup="menu"
        aria-expanded="false"
        aria-controls="theme-menu"
    >
        <svg data-theme-icon="system" viewBox="0 0 20 20" class="h-[18px] w-[18px]" fill="none" aria-hidden="true">
            <rect x="2.75" y="3.25" width="14.5" height="10" rx="1.75" stroke="currentColor" stroke-width="1.5"/>
            <path d="M7 16.75h6M10 13.25v3.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
        </svg>
        <svg data-theme-icon="light" viewBox="0 0 20 20" class="hidden h-[18px] w-[18px]" fill="none" aria-hidden="true">
            <circle cx="10" cy="10" r="3.25" stroke="currentColor" stroke-width="1.5"/>
            <path d="M10 2.25v1.5M10 16.25v1.5M17.75 10h-1.5M3.75 10h-1.5M15.48 4.52l-1.06 1.06M5.58 14.42l-1.06 1.06M15.48 15.48l-1.06-1.06M5.58 5.58 4.52 4.52" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
        </svg>
        <svg data-theme-icon="dark" viewBox="0 0 20 20" class="hidden h-[18px] w-[18px]" fill="none" aria-hidden="true">
            <path d="M17 11.6A7.1 7.1 0 0 1 8.4 3a7.25 7.25 0 1 0 8.6 8.6Z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/>
        </svg>
    </button>

    <div
        id="theme-menu"
        data-theme-menu
        role="menu"
        aria-label="Pilih tema tampilan"
        hidden
        class="absolute right-0 top-full z-50 mt-2 w-44 rounded-xl border border-line bg-panel p-1.5 shadow-[0_18px_40px_-24px_rgba(25,27,31,.55)]"
    >
        <button type="button" role="menuitemradio" aria-checked="false" data-theme-option="system" class="flex w-full items-center gap-2.5 rounded-lg px-3 py-2 text-left text-sm text-ink transition hover:bg-sand/70 focus-visible:outline-2 focus-visible:outline-offset-[-2px] focus-visible:outline-cobalt">
            <svg viewBox="0 0 20 20" class="h-4 w-4 shrink-0 text-muted" fill="none" aria-hidden="true">
                <rect x="2.75" y="3.25" width="14.5" height="10" rx="1.75" stroke="currentColor" stroke-width="1.5"/>
                <path d="M7 16.75h6M10 13.25v3.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
            </svg>
            <span class="flex-1">Sistem</span>
            <svg data-theme-check viewBox="0 0 16 16" class="invisible h-4 w-4 shrink-0 text-cobalt" fill="none" aria-hidden="true">
                <path d="m3 8.5 3 3 7-7" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </button>

        <button type="button" role="menuitemradio" aria-checked="false" data-theme-option="light" class="flex w-full items-center gap-2.5 rounded-lg px-3 py-2 text-left text-sm text-ink transition hover:bg-sand/70 focus-visible:outline-2 focus-visible:outline-offset-[-2px] focus-visible:outline-cobalt">
            <svg viewBox="0 0 20 20" class="h-4 w-4 shrink-0 text-muted" fill="none" aria-hidden="true">
                <circle cx="10" cy="10" r="3.25" stroke="currentColor" stroke-width="1.5"/>
                <path d="M10 2.25v1.5M10 16.25v1.5M17.75 10h-1.5M3.75 10h-1.5M15.48 4.52l-1.06 1.06M5.58 14.42l-1.06 1.06M15.48 15.48l-1.06-1.06M5.58 5.58 4.52 4.52" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
            </svg>
            <span class="flex-1">Terang</span>
            <svg data-theme-check viewBox="0 0 16 16" class="invisible h-4 w-4 shrink-0 text-cobalt" fill="none" aria-hidden="true">
                <path d="m3 8.5 3 3 7-7" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </button>

        <button type="button" role="menuitemradio" aria-checked="false" data-theme-option="dark" class="flex w-full items-center gap-2.5 rounded-lg px-3 py-2 text-left text-sm text-ink transition hover:bg-sand/70 focus-visible:outline-2 focus-visible:outline-offset-[-2px] focus-visible:outline-cobalt">
            <svg viewBox="0 0 20 20" class="h-4 w-4 shrink-0 text-muted" fill="none" aria-hidden="true">
                <path d="M17 11.6A7.1 7.1 0 0 1 8.4 3a7.25 7.25 0 1 0 8.6 8.6Z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/>
            </svg>
            <span class="flex-1">Gelap</span>
            <svg data-theme-check viewBox="0 0 16 16" class="invisible h-4 w-4 shrink-0 text-cobalt" fill="none" aria-hidden="true">
                <path d="m3 8.5 3 3 7-7" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </button>
    </div>
</div>
