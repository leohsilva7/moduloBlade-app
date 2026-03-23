<div {{ $attributes->merge(['class' => 'teste1'])->class(['teste3', 'teste4' => $type === 'user']) }}>
    <p>Listagem dos Usuários</p>
    @php
        dump($type, $users)
    @endphp
</div>
