@php($faixaSelecionada = \App\Support\GraduacaoFaixas::normalizar($selected ?? null))
@foreach(\App\Support\GraduacaoFaixas::grupos() as $grupo => $valores)
    <optgroup label="{{ $grupo }}">
        @foreach($valores as $valor)
            <option value="{{ $valor }}" @selected($faixaSelecionada === $valor)>{{ \App\Support\GraduacaoFaixas::nome($valor) }}</option>
        @endforeach
    </optgroup>
@endforeach
