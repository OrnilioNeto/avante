@php
    $temFotosGaleria = $galeriaFotos->isNotEmpty();
    $temFotosHoje = $galeriaFotos->contains(function ($foto) use ($hojeGaleria) {
        return optional($foto->data)->toDateString() === $hojeGaleria;
    });
@endphp

<div class="card mb-4" id="galeria-treinos">
    <div class="card-header" style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap">
        <span>Fotos dos treinos</span>
        @if($temFotosGaleria)
            <div class="galeria-filtros" role="group" aria-label="Filtrar fotos">
                <button type="button" class="galeria-filtro is-active" data-filtro="todas">Todas</button>
                @if($temFotosHoje)
                    <button type="button" class="galeria-filtro" data-filtro="hoje">Hoje</button>
                @endif
                <button type="button" class="galeria-filtro" data-filtro="anteriores">Anteriores</button>
            </div>
        @endif
    </div>
    <div class="card-body">
        @if(!$temFotosGaleria)
            <p class="text-muted" style="margin:0">Nenhuma foto dos treinos registrada ainda.</p>
        @else
            <div class="galeria-carrossel" data-galeria-carrossel>
                <div class="galeria-viewport" data-galeria-viewport>
                    <div class="galeria-trilha" data-galeria-trilha>
                        @foreach($galeriaFotos as $foto)
                            @php($ehHojeFoto = optional($foto->data)->toDateString() === $hojeGaleria)
                            <div class="galeria-slide" data-hoje="{{ $ehHojeFoto ? '1' : '0' }}" data-galeria-slide="{{ $loop->index }}">
                                <img src="{{ route('galeria.foto', $foto) }}" alt="Foto do treino de {{ optional($foto->data)->format('d/m/Y') }}" loading="lazy">
                                <div class="galeria-caption">
                                    <div class="galeria-caption__data">
                                        {{ optional($foto->data)->format('d/m/Y') }}
                                        @if($ehHojeFoto)
                                            <span class="galeria-hoje-chip">Hoje</span>
                                        @endif
                                    </div>
                                    @if($foto->filial)
                                        <div class="galeria-caption__unidade">{{ $foto->filial->nome }}</div>
                                    @endif
                                    @if($foto->legenda)
                                        <div class="galeria-caption__legenda">{{ $foto->legenda }}</div>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <button type="button" class="galeria-nav galeria-nav--prev" data-galeria-prev aria-label="Foto anterior">‹</button>
                    <button type="button" class="galeria-nav galeria-nav--next" data-galeria-next aria-label="Próxima foto">›</button>
                </div>

                <div class="galeria-rodape" data-galeria-rodape>
                    <span class="galeria-contador" data-galeria-contador>1 / {{ $galeriaFotos->count() }}</span>
                    <div class="galeria-thumbs" data-galeria-thumbs>
                        @foreach($galeriaFotos as $foto)
                            <button type="button" class="galeria-thumb {{ $loop->first ? 'is-active' : '' }}" data-galeria-thumb="{{ $loop->index }}" aria-label="Ver foto {{ $loop->iteration }}">
                                <img src="{{ route('galeria.foto', $foto) }}" alt="" loading="lazy">
                            </button>
                        @endforeach
                    </div>
                </div>

                <div class="galeria-vazio-filtro" data-galeria-vazio style="display:none">Nenhuma foto neste filtro.</div>
            </div>
        @endif
    </div>
</div>
