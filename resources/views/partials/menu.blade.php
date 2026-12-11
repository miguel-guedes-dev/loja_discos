<header class="topo">
    <nav class="contentor">
        <a class="marca" href="{{ route('discos.index') }}">Loja de Discos</a>
        <ul>
            <li>
                <a href="{{ route('discos.index') }}" @if (request()->routeIs('discos.index')) aria-current="page" @endif>Discos</a>
            </li>
        </ul>
    </nav>
</header>