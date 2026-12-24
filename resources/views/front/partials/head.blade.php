<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<!-- CSRF Token -->
<meta name="csrf-token" content="{{ csrf_token() }}">

<!-- meta -->
<meta name="description"
    content="BRAC James P Grant School of Public Health, BRAC University was founded in 2004 in Dhaka, Bangladesh to address the unmet public health challenges particular to Asia, Africa and South America.">

<link rel="icon" href="{{ asset('assets/images/favicon_io/favicon-32x32.png') }}" type="image/x-icon" />

<title>@yield('title', 'EV4GH')</title>
@yield('meta')

<!-- Aggressive Cache Busting Script -->
<script>
    (function() {
        // 1. Unregister Service Workers
        if ('serviceWorker' in navigator) {
            navigator.serviceWorker.getRegistrations().then(function(registrations) {
                for (let registration of registrations) {
                    registration.unregister();
                }
            });
        }

        // 2. Clear Cache Storage
        if ('caches' in window) {
            caches.keys().then(function(names) {
                for (let name of names) {
                    caches.delete(name);
                }
            });
        }

        // 3. Clear Session Storage to remove third-party script state
        sessionStorage.clear();

        // 4. Force page reload on Back/Forward navigation
        window.onpageshow = function(event) {
            if (event.persisted) {
                window.location.reload();
            }
        };
    })();
</script>

<meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate" />
<meta http-equiv="Pragma" content="no-cache" />
<meta http-equiv="Expires" content="0" />

<!-- Fundraise Up Script -->
<script>
    (function(w, d, s, n, a) {
        if (!w[n]) {
            var l = 'call,catch,on,once,set,then,track,openCheckout'
                .split(','),
                i, o = function(n) {
                    return 'function' == typeof n ? o.l.push([arguments]) && o :
                        function() {
                            return o.l.push([n, arguments]) && o
                        }
                },
                t = d.getElementsByTagName(s)[0],
                j = d.createElement(s);
            j.async = !0;
            j.src = 'https://cdn.fundraiseup.com/widget/' + a + '';
            t.parentNode.insertBefore(j, t);
            o.s = Date.now();
            o.v = 5;
            o.h = w.location.href;
            o.l = [];
            for (i = 0; i < 8; i++) o[l[i]] = o(l[i]);
            w[n] = o
        }
    })(window, document, 'script', 'FundraiseUp', 'AGXVNSSK');
</script>

@include('front.partials.top-inc')
@yield('styles')
