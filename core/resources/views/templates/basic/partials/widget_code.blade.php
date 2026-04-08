<script>
    window.addEventListener('load', function() {
        var s = document.createElement('script');
        s.src = "{{ route('home') }}/widget.js";
        s.async = true;
        s.charset = 'UTF-8';
        s.onload = function() {
            MyChatWidget.init({
                apiKey: '{{ $organization->api_key }}'
            });
        };
        document.head.appendChild(s);
    });
</script>
