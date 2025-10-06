<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title','CRUD App')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script> {{-- untuk bonus --}}
</head>
<body class="p-4">
    <div class="container">
        <nav class="mb-3">
            <a href="{{ route('dosen.index') }}" class="btn btn-outline-primary btn-sm">Dosen</a>
            <a href="{{ route('mata_kuliah.index') }}" class="btn btn-outline-success btn-sm">Mata Kuliah</a>
            <a href="{{ route('dashboard') }}" class="btn btn-outline-dark btn-sm">Dashboard</a>
        </nav>
        @yield('content')
    </div>
</body>
</html>
