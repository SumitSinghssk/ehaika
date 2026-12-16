{{--
    Sets the colour theme before anything is drawn, so a dark page never flashes white.
    The visitor's own choice wins; otherwise the default from Settings → Branding.
--}}
<script>
    (() => {
        const root = document.documentElement;
        const system = matchMedia('(prefers-color-scheme: dark)');
        const fallback = @js(rescue(fn () => \App\Helpers\Settings::websiteTheme(), 'light', report: false));
        const saved = () => {
            try {
                return localStorage.getItem('site-theme');
            } catch {
                return null;
            }
        };
        const apply = (theme = saved()) => {
            const dark = ['light', 'dark'].includes(theme) ? theme === 'dark' : fallback === 'dark' || (fallback === 'system' && system.matches);
            root.classList.toggle('theme-dark', dark);
            document.querySelector('meta[name="theme-color"]')?.setAttribute('content', dark ? '#080f1e' : '#f6f6fa');
            return dark;
        };
        apply();
        system.addEventListener('change', () => apply());
        addEventListener('storage', (event) => event.key === 'site-theme' && apply());
        window.siteTheme = { apply };
    })();
</script>
