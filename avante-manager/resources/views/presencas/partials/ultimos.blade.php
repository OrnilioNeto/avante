@forelse($ultimos as $item)
    <div class="qr-ultimo-item">
        <div class="qr-ultimo-info">
            <strong>{{ $item['nome'] }}</strong>
            <span>{{ $item['hora'] }} • {{ $item['origem'] === 'manual' ? 'Manual' : 'QR Code' }}</span>
        </div>
        <div>
            @if($item['visita'])
                <span class="badge badge-warning">Visitante{{ $item['unidade'] ? ' • ' . $item['unidade'] : '' }}</span>
            @endif
        </div>
    </div>
@empty
    <p class="text-muted" style="margin:0;font-size:13px">Nenhum check-in ainda. A lista será atualizada automaticamente.</p>
@endforelse
