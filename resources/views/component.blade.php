<!doctype html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Document</title>
</head>
<body>
    <x-badge.online/>
    <x-badge.offline/>
    <style>
        .mb-4{
            margin-bottom: 16px;
        }
    </style>
    <x-user type="client" :users="$users" class="mb-4"/>
    <x-form.input/>
    <x-bio>
        <x-slot name="title" style="color: red">Biografia teste</x-slot>
        Teste
    </x-bio>
</body>
</html>
