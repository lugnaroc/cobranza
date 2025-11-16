<aside class="sidebar">
    <div class="sidebar-header">
        <img class="brand-logo" src="{{ asset('logo_color.png') }}" alt="Logo" />
        <div class="brand-text">
            <h1 class="brand-title">ModuloCobranza</h1>
            <span class="brand-sub">Panel</span>
        </div>
    </div>

    <nav class="menu">
        <ul>
            <li class="menu-item {{ Request::is('empresas*') ? 'active' : '' }}">
                <a href="{{ url('/empresas') }}" class="menu-link">
                    <span class="icon" aria-hidden="true">
                        <!-- Briefcase Icon -->
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="7" width="20" height="14" rx="2" ry="2"/><path d="M16 7V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v2"/><path d="M2 13h20"/></svg>
                    </span>
                    <span class="text">Empresas</span>
                </a>
            </li>
            <li class="menu-item {{ Request::is('cobranza*') ? 'active' : '' }}">
                <a href="{{ url('/cobranza') }}" class="menu-link">
                    <span class="icon" aria-hidden="true">
                        <!-- Bar Chart Icon -->
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="20" x2="12" y2="10"/><line x1="18" y1="20" x2="18" y2="4"/><line x1="6" y1="20" x2="6" y2="16"/></svg>
                    </span>
                    <span class="text">Cobranza</span>
                </a>
            </li>
        </ul>
    </nav>
    <div class="sidebar-footer">
        <button type="button" id="sidebarModeToggle" class="menu-link toggle-btn" aria-pressed="false">
            <span class="icon" aria-hidden="true">
                <!-- Moon/Sun icon using stroke swap via CSS -->
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="mode-icon"><path class="sun" d="M12 4v2m0 12v2m8-8h-2M6 12H4m12.364 5.636-1.414-1.414M7.05 7.05 5.636 5.636m12.728 0-1.414 1.414M7.05 16.95l-1.414 1.414"/><circle class="sun" cx="12" cy="12" r="4"/><path class="moon" d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>
            </span>
            <span class="text mode-text">Modo oscuro</span>
        </button>
    </div>
</aside>

@push('scripts')
<script>
    (function(){
        const btn = document.getElementById('sidebarModeToggle');
        if(!btn) return;
        const body = document.body;
        const textSpan = btn.querySelector('.mode-text');
        function applyState(){
            const dark = body.classList.contains('dark-mode');
            btn.setAttribute('aria-pressed', dark ? 'true':'false');
            textSpan.textContent = dark ? 'Modo claro' : 'Modo oscuro';
        }
        btn.addEventListener('click', () => {
            body.classList.toggle('dark-mode');
            applyState();
            // Opcional: persistencia local
            try { localStorage.setItem('mc-dark', body.classList.contains('dark-mode') ? '1':'0'); } catch(e) {}
        });
        // Estado inicial desde localStorage
        try { if(localStorage.getItem('mc-dark') === '1') body.classList.add('dark-mode'); } catch(e) {}
        applyState();
    })();
</script>
@endpush
