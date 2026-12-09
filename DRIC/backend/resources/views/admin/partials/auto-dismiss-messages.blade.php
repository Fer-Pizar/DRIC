<script>
    (() => {
        function scheduleMessageDismissal() {
            document.querySelectorAll(".alert, .error-list, [data-auto-dismiss]").forEach((message) => {
                window.setTimeout(() => message.remove(), 60000);
            });
        }

        if (document.readyState === "loading") {
            document.addEventListener("DOMContentLoaded", scheduleMessageDismissal, { once: true });
        } else {
            scheduleMessageDismissal();
        }
    })();
</script>
