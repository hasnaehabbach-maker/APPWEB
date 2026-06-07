<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>WorkSync</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body>

<div class="sidebar">
    <h2>WorkSync</h2>
    <ul>
        <li>
            <a href="/">Dashboard</a>
        </li>

        <li>
            <a href="/employees">Employees</a>
        </li>

        <li>
            <a href="/pointage">Pointage</a>
        </li>

        <li>
            <a href="/rapport-paie">Rapport & Paie</a>
        </li>
    </ul>
</div>

<div class="main">
    @yield('content')
</div>

<script src="{{ asset('js/app.js') }}"></script>

</body>
</html>