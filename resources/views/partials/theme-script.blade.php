{{--
    Keeps the theme in localStorage ("theme"). Runs in <head> before the page is drawn, so there is no flash.
    Logged in: the saved account setting wins and is copied to localStorage.
    Guests: use the last choice made on this device (each domain has its own localStorage).
--}}
<script>
    (function () {
        var root = document.documentElement;

        try {
            @auth
                localStorage.setItem('theme', root.dataset.theme);
            @else
                var saved = localStorage.getItem('theme');

                if (saved === 'light' || saved === 'dark') {
                    root.dataset.theme = saved;
                }
            @endauth
        } catch (e) {
            // localStorage can be unavailable (private mode, blocked storage); the server value stays.
        }
    })();
</script>
