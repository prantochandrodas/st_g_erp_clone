<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'ST G-ERP')</title>
    <link rel="icon" type="image/png" href="/assets/images/brand/favicon.png">
    @yield('head')
</head>
<body>
<script>try { if (localStorage.getItem('sbHidden') === '1') document.body.classList.add('sb-hidden'); } catch (e) {}</script>
<div class="shell">
    @include('partials.sidebar')
    @yield('content')
<form id="logoutForm" method="post" action="{{ route('logout') }}" hidden>@csrf</form>
<script>
(function () {
    var box = document.querySelector('.st-user');
    if (box) {
        box.querySelector('i').textContent = {!! json_encode(mb_strtoupper(mb_substr(auth()->user()->name, 0, 2)), JSON_HEX_TAG) !!};
        box.querySelector('b').textContent = @json(auth()->user()->name);
        box.querySelector('small').textContent = @json(auth()->user()->role->name);
    }
    document.addEventListener('click', function (e) {
        if (e.target.closest('a[href="/Authentication/login"]')) {
            e.preventDefault();
            document.getElementById('logoutForm').submit();
        }
    }, true);
    window.api = async function (method, url, body) {
        var res = await fetch(url, {
            method: method,
            headers: {'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content},
            body: body ? JSON.stringify(body) : undefined
        });
        var data = await res.json().catch(function () { return {}; });
        if (!res.ok) throw new Error(data.message || 'Request failed (' + res.status + ')');
        return data;
    };
})();
</script>
</body>
</html>
