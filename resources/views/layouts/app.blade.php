<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') - Login Aman</title>
    <style>
        :root { --navy:#14213d; --teal:#1f7a8c; --amber:#e8a23a; --cream:#f7f4ec; }
        * { box-sizing: border-box; }
        body { margin:0; min-height:100vh; display:flex; align-items:center; justify-content:center;
               background:var(--navy); font-family:"Segoe UI",system-ui,sans-serif; color:var(--navy); padding:16px; }
        .card { width:100%; max-width:380px; background:var(--cream); border-radius:12px; padding:32px 28px;
                border-top:6px solid var(--amber); box-shadow:0 10px 30px rgba(0,0,0,.35); }
        h1 { margin:0 0 4px; font-size:1.6rem; }
        .sub { margin:0 0 20px; color:#55607a; font-size:.92rem; }
        label { display:block; margin:14px 0 6px; font-weight:600; font-size:.9rem; }
        input { width:100%; padding:10px 12px; border:1px solid #cfc9b8; border-radius:8px; font-size:1rem; background:#fff; }
        input:focus { outline:2px solid var(--teal); border-color:var(--teal); }
        button { width:100%; margin-top:22px; padding:11px; border:0; border-radius:8px; background:var(--teal);
                 color:#fff; font-size:1rem; font-weight:600; cursor:pointer; }
        button:hover { background:#17606e; }
        .alert { padding:10px 12px; border-radius:8px; margin-bottom:14px; font-size:.92rem; }
        .alert.error { background:#f6dcd6; color:#8a2f1b; }
        .alert.ok { background:#d9eee3; color:#1d5b3a; }
        .alert ul { margin:0; padding-left:18px; }
        .foot { text-align:center; margin:18px 0 0; font-size:.9rem; }
        a { color:var(--teal); font-weight:600; }
    </style>
</head>
<body>
    <main class="card">
        @yield('content')
    </main>
</body>
</html>
