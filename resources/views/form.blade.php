<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Document</title>
</head>
<body>
    <form action="{{ route('test.required') }}" method="post">
        @csrf
        <div>
            <input type="checkbox" name="terms[]" id="" @checked($terms ? 'checked' : '')> Aceitar os Termos de uso
        </div>
        <div>
            <input type="checkbox" name="terms[]" id="" @checked($terms) > Aceitar os Termos de uso
        </div>
        <div>
            <label for="name">Nome do Usuário: </label>
            <input type="text" name="name" id="name" @disabled(! $isAdmin)>
        </div>
        <div>
            <label for="email">Email do Usuário: </label>
            <input type="text" name="email" id="email" @readonly(! $isAdmin)>
        </div>
        <div>
            <label for="versions">Versão do php</label>
            <select name="version" id="versions">
                @foreach($versions as $version)
                    <option value="{{ $loop->index }}" @selected( $version === $appVersion )>{{ $version }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label for="password">Senha do Usuário: </label>
            <input type="text" name="password" id="password" @required(! $isAdmin)>
        </div>
        <button type="submit">Enviar</button>
    </form>
</body>
</html>
