<div class="presenca-hoje {{ $presencaHoje->isNotEmpty() ? 'is-confirmada' : '' }}">
    @if($presencaHoje->isNotEmpty())
        <div class="presenca-hoje__icone">✅</div>
        <div>
            <strong>Presença confirmada hoje!</strong>
            @foreach($presencaHoje as $presenca)
                <div class="presenca-hoje__linha">
                    {{ $presenca['unidade_treino'] }} • {{ $presenca['horario'] }} • {{ $presenca['hora'] }}
                    @if($presenca['outra_unidade'])
                        <span class="badge badge-warning">Outra unidade</span>
                    @endif
                </div>
            @endforeach
        </div>
    @else
        <div class="presenca-hoje__icone">📷</div>
        <div>
            <strong>Nenhuma presença registrada hoje</strong>
            <div class="presenca-hoje__linha">
                Ao chegar na academia, escaneie com a câmera do celular o QR Code exibido pelo professor para confirmar sua presença.
            </div>
        </div>
    @endif
</div>

@if($presencaHistorico->isNotEmpty())
    <div class="table-responsive" style="margin-top:16px">
        <table class="table table-sm align-middle mb-0">
            <thead>
            <tr>
                <th>Data</th>
                <th>Unidade</th>
                <th>Horário</th>
                <th>Registrado</th>
                <th>Origem</th>
                <th>Observação</th>
            </tr>
            </thead>
            <tbody>
            @foreach($presencaHistorico as $presenca)
                <tr>
                    <td style="white-space:nowrap">{{ optional($presenca['data'])->format('d/m/Y') ?: '-' }}</td>
                    <td>
                        <strong>{{ $presenca['unidade_treino'] }}</strong>
                        @if($presenca['outra_unidade'])
                            <div style="margin-top:4px"><span class="badge badge-warning">Fora da unidade</span></div>
                        @endif
                    </td>
                    <td>{{ $presenca['horario'] }}</td>
                    <td style="white-space:nowrap">{{ $presenca['hora'] }}</td>
                    <td>
                        @php
                            $origemPresenca = $presenca['origem'] ?? 'qr';
                            $origemLabel = $origemPresenca === 'manual' ? 'Manual' : ($origemPresenca === 'facial' ? 'Foto' : 'QR Code');
                            $origemBadge = $origemPresenca === 'manual' ? 'badge-neutral' : ($origemPresenca === 'facial' ? 'badge-warning' : 'badge-success');
                        @endphp
                        <span class="badge {{ $origemBadge }}">
                            {{ $origemLabel }}
                        </span>
                    </td>
                    <td>{{ $presenca['observacao'] ?: '-' }}</td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
@else
    <p class="text-muted" style="margin:14px 0 0">Você ainda não possui presenças registradas.</p>
@endif
