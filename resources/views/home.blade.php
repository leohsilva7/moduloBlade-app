<!doctype html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Document</title>
</head>
<body>
    <h1>Hello World!</h1>

    <style>
        .box-message{
            border-radius: 6px;
            padding: 10px;
            width: 100%;
            border: 1px solid;
            margin-bottom: 10px;
        }
        .error{
            border-color: #ef4444;
            color: #ef4444;
            background: palevioletred;
        }
        .info {
            border-color: darkblue;
            color: darkblue;
            background: lightskyblue;
        }
    </style>
    @php
        $error = false;
        $info = true;
    @endphp
    <div @style([
        'border-radius: 6px;',
        'padding: 10px;',
        'width: 100%;',
        'border: 1px solid;',
        'margin-bottom: 10px;',
        'border-color: #ef4444;' => $error,
        'color: #ef4444;' => $error,
        'background: palevioletred;' => $error,
        'border-color: darkblue;' => $info,
        'color: darkblue;' => $info,
        'background: lightskyblue;' => $info,
    ])>
            <p>Conteúdo de uma mensagem de alerta</p>
    </div>
    <div @class([
        'box-message',
        'error' => $error,
        'info' => $info
        ])>
        <p>Conteúdo de uma mensagem de alerta</p>
    </div>
    <p>Seja muito bem vindo {{ $client->name }}!</p>
    <p>{{ $message }}}</p> {{-- Sem Proteção! --}}

    @php
        $enrollments[] = 'matricula1';
        $enrollments[] = 'matricula2';
        $enrollments[] = 'matricula3';
    @endphp

    @foreach( $users as $user )
        <div style="background: #e5e7eb; padding: 20px; margin-bottom: 20px;">
        @if($loop->even)
            <p>{{ $loop->iteration }} Linha par: O nome do user é {{ $user->name }}</p>
        @else
            <p>{{ $loop->iteration }} Linha ímpar: O nome do user é {{ $user->name }}</p>
        @endif
        @foreach($enrollments as $enrollment)
            <div style="background: aquamarine; margin-bottom: 10px;">
                @if($loop->parent->index === 1 && $loop->iteration === 3)
                    <p style="color: blue">Está Matrículado no curso: {{ $enrollment }}</p>
                @else
                    <p>Está Matrículado no curso: {{ $enrollment }}</p>
                @endif
            </div>
        @endforeach
        </div>
    @endforeach
</body>
</html>
