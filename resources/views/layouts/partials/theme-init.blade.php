<style>
    html.dark {
        --page-dark-background: #0b1220;
        background-color: var(--page-dark-background);
        color-scheme: dark;
    }
</style>
<script>
    (() => {
        const savedTheme = localStorage.getItem('phamagest-theme');
        const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
        document.documentElement.classList.toggle('dark', savedTheme ? savedTheme === 'dark' : prefersDark);
    })();
</script>
