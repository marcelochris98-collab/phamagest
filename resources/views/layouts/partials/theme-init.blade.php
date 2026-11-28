<script>
    (() => {
    const savedTheme = localStorage.getItem('phamagest-theme');
    const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
    document.documentElement.classList.toggle('dark', savedTheme ? savedTheme === 'dark' : prefersDark);
    })();
</script>
