@props(['disco'])

<article class="cartao">
    <span class="etiqueta">{{ $disco->genero }}</span>
    <h3><a href="{{ route('discos.show', $disco) }}">{{ $disco->titulo }}</a></h3>
    <p>{{ $disco->artista->nome }}</p>
</article>