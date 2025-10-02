<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Site de Veículos | @yield('title')</title>
</head>
<body>
    <nav>
    <a href="{{ route('home') }}">Início</a>
    <a href="{{ route('veiculos') }}">Veiculos</a>
    <a href="{{ route('sobre') }}">Sobre</a>
    <a href="{{ route('contato') }}">Contato</a>
    </nav>

    @yield('content')

</body>
</html>
