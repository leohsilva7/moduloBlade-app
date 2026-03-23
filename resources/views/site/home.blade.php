<!doctype html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Home do Site</title>
</head>
<body>
    @include('site.header')
    @includeFirst(['site.custom.menu', 'site.menu'], ['options' => 'default'])
    <main>
        @include('site.content')
        <h1>Users</h1>
        @each('site.card', $users, 'item', 'site.card-empty')
        <h2>Imóveis</h2>
        @each('site.card', $realties, 'item', 'site.card-empty')
        @includeWhen($isAdmin, 'site.admin')

    </main>
    @include('site.footer')
</body>
</html>
