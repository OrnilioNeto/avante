@extends('layouts.app')

@section('page_styles')
@include('partials.dashboard-styles')
<style>
    .galeria-admin-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
        gap: 16px;
    }
    .galeria-admin-item {
        border: 1px solid #dde5dc;
        border-radius: 16px;
        overflow: hidden;
        background: linear-gradient(180deg, #ffffff 0%, #f8faf7 100%);
        display: flex;
        flex-direction: column;
    }
    .galeria-admin-item img {
        width: 100%;
        aspect-ratio: 4 / 3;
        object-fit: cover;
        display: block;
        background: #edf2ee;
    }
    .galeria-admin-item__body {
        padding: 12px;
        display: flex;
        flex-direction: column;
        gap: 8px;
        flex: 1;
    }
    .galeria-admin-item__legenda {
        font-size: 13px;
        color: #1a221c;
        font-weight: 600;
        line-height: 1.4;
        word-break: break-word;
    }
    .galeria-admin-item__meta {
        font-size: 11.5px;
        color: #5c6b61;
        line-height: 1.45;
        word-break: break-word;
    }
    .galeria-admin-item__meta strong {
        color: #32415b;
    }
    .galeria-admin-item form {
        margin-top: auto;
    }
    .galeria-upload-info {
        margin: 10px 0 0;
        color: #5c6b61;
        font-size: 12.5px;
        line-height: 1.5;
    }
    .galeria-upload-status {
        margin-top: 10px;
        font-size: 12.5px;
        font-weight: 700;
        color: #2f6b32;
    }
    @media (max-width: 640px) {
        .galeria-admin-grid {
            grid-template-columns: repeat(auto-fill, minmax(160px, 1fr));
            gap: 12px;
        }
    }
</style>
@endsection

@section('content')
@php
    $fotosAgrupadas = $fotos->groupBy(function ($foto) {
        return optional($foto->data)->format('Y-m-d') . '|' . $foto->filial_id;
    });
    $filialPadrao = old('filial_id', request('filial_id', $filiais->first()?->id));
    $dataPadrao = old('data', request('data', $hoje->toDateString()));
@endphp

<div class="dashboard-shell">
    <section class="dashboard-hero">
        <div class="dashboard-hero__grid">
            <div>
                <span class="dashboard-hero__eyebrow">Galeria</span>
                <h1>Fotos dos treinos</h1>
                <p>Envie as fotos do treino por unidade e data. Elas aparecem no carrossel da página dos alunos daquela unidade, tanto as fotos de hoje quanto as de dias anteriores. Com o reconhecimento facial ativo, os alunos reconhecidos nas fotos têm a presença marcada automaticamente na lista do dia.</p>
                <div class="dashboard-actions">
                    <a href="{{ route('presencas.index') }}" class="secondary">Listas de presença</a>
                    <a href="{{ route('alunos.index') }}" class="secondary">Ver alunos</a>
                </div>
            </div>
            <div class="dashboard-hero__meta">
                <div class="hero-stat">
                    <span class="hero-stat__label">Hoje</span>
                    <span class="hero-stat__value" style="font-size:20px">{{ $hoje->format('d/m/Y') }}</span>
                    <span class="hero-stat__hint">Data no fuso da academia</span>
                </div>
                <div class="hero-stat">
                    <span class="hero-stat__label">Fotos</span>
                    <span class="hero-stat__value">{{ $fotos->count() }}</span>
                    <span class="hero-stat__hint">Fotos listadas no filtro</span>
                </div>
            </div>
        </div>
    </section>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Corrija os erros:</strong>
            <ul style="margin:6px 0 0 18px">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card">
        <div class="card-header">Registrar fotos do treino</div>
        <div class="card-body">
            @if($filiais->isEmpty())
                <p class="text-muted" style="margin:0">Nenhuma unidade disponível para a sua conta.</p>
            @else
                <form id="galeria-upload-form" method="POST" action="{{ route('galeria.store') }}" enctype="multipart/form-data" data-reconhecimento-url="{{ route('reconhecimento.faces') }}" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(210px,1fr));gap:14px;align-items:end">
                    <input type="hidden" name="reconhecimentos" id="galeria-reconhecimentos-input" value="">
                    @csrf
                    <div>
                        <label class="form-label" for="galeria-filial">Unidade</label>
                        <select name="filial_id" id="galeria-filial" class="form-select" required>
                            @foreach($filiais as $filial)
                                <option value="{{ $filial->id }}" @selected((int) $filialPadrao === (int) $filial->id)>{{ $filial->nome }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="form-label" for="galeria-data">Data do treino</label>
                        <input type="date" name="data" id="galeria-data" class="form-control" value="{{ $dataPadrao }}" required>
                    </div>
                    <div>
                        <label class="form-label" for="galeria-legenda">Legenda (opcional)</label>
                        <input type="text" name="legenda" id="galeria-legenda" class="form-control" maxlength="255" placeholder="Ex.: Treino de sexta à noite" value="{{ old('legenda') }}">
                    </div>
                    <div style="grid-column:1/-1">
                        <label class="form-label" for="galeria-fotos-input">Fotos (até 12 por vez)</label>
                        <input type="file" name="fotos[]" id="galeria-fotos-input" accept="image/jpeg,image/png,image/webp" multiple required>
                        <p class="galeria-upload-info">Selecione várias fotos do rolo da câmera. Elas são otimizadas automaticamente para carregar rápido no celular dos alunos.</p>
                        <div class="galeria-upload-status" id="galeria-upload-status" aria-live="polite"></div>
                    </div>
                    <div style="grid-column:1/-1;display:flex;gap:10px;align-items:flex-start;flex-wrap:wrap">
                        <label style="display:flex;gap:8px;align-items:center;font-size:13px;font-weight:700;color:#32415b;cursor:pointer">
                            <input type="checkbox" name="usar_reconhecimento" id="galeria-usar-reconhecimento" value="1" checked>
                            Marcar presença automaticamente pelos alunos reconhecidos nas fotos
                        </label>
                        <span class="text-muted" id="galeria-reconhecimento-info" style="font-size:12px;line-height:1.5">Verificando cadastros faciais da unidade...</span>
                    </div>
                    <div>
                        <button type="submit" class="btn btn-primary" id="galeria-upload-submit" style="width:100%">Enviar fotos</button>
                    </div>
                </form>
            @endif
        </div>
    </div>

    <div class="card">
        <div class="card-header" style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap">
            <span>Fotos registradas</span>
            <form method="GET" action="{{ route('galeria.index') }}" style="display:flex;gap:8px;flex-wrap:wrap;align-items:end">
                <div>
                    <label class="form-label" style="margin-bottom:4px;font-size:11px">Unidade</label>
                    <select name="filial_id" class="form-select" style="min-height:36px;padding:6px 10px;font-size:13px">
                        <option value="">Todas</option>
                        @foreach($filiais as $filial)
                            <option value="{{ $filial->id }}" @selected((string) request('filial_id') === (string) $filial->id)>{{ $filial->nome }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="form-label" style="margin-bottom:4px;font-size:11px">Data</label>
                    <input type="date" name="data" value="{{ request('data') }}" style="min-height:36px;padding:6px 10px;font-size:13px;width:auto">
                </div>
                <button type="submit" class="btn btn-secondary btn-sm">Filtrar</button>
                @if(request()->hasAny(['filial_id', 'data']))
                    <a href="{{ route('galeria.index') }}" class="btn btn-outline-secondary btn-sm">Limpar</a>
                @endif
            </form>
        </div>
        <div class="card-body">
            @if($fotos->isEmpty())
                <p class="text-muted" style="margin:0">Nenhuma foto registrada ainda. Envie as primeiras fotos do treino no formulário acima.</p>
            @else
                <div style="display:grid;gap:20px">
                    @foreach($fotosAgrupadas as $grupo)
                        @php
                            $primeira = $grupo->first();
                            $dataGrupo = optional($primeira->data)->format('Y-m-d');
                            $ehHoje = $dataGrupo === $hoje->toDateString();
                        @endphp
                        <div>
                            <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;margin-bottom:12px">
                                <strong style="font-size:15px;color:#1a221c">{{ optional($primeira->data)->format('d/m/Y') }}</strong>
                                @if($ehHoje)<span class="badge badge-success">Hoje</span>@endif
                                <span class="badge badge-neutral">{{ $primeira->filial?->nome ?: 'Unidade' }}</span>
                                <span class="badge badge-neutral">{{ $grupo->count() }} foto{{ $grupo->count() === 1 ? '' : 's' }}</span>
                            </div>
                            <div class="galeria-admin-grid">
                                @foreach($grupo as $foto)
                                    <div class="galeria-admin-item">
                                        <img src="{{ route('galeria.foto', $foto) }}" alt="Foto do treino de {{ optional($foto->data)->format('d/m/Y') }}" loading="lazy">
                                        <div class="galeria-admin-item__body">
                                            @if($foto->legenda)
                                                <div class="galeria-admin-item__legenda">{{ $foto->legenda }}</div>
                                            @endif
                                            <div class="galeria-admin-item__meta">
                                                @if($foto->enviadoPor)
                                                    Enviada por <strong>{{ $foto->enviadoPor->name }}</strong><br>
                                                @endif
                                                {{ optional($foto->created_at)->format('d/m/Y H:i') }}
                                                @if($foto->nome_original)
                                                    <br>{{ $foto->nome_original }}
                                                @endif
                                            </div>
                                            <form method="POST" action="{{ route('galeria.destroy', $foto) }}" onsubmit="return confirm('Remover esta foto da galeria?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-outline-danger btn-sm" style="width:100%">Remover foto</button>
                                            </form>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@section('page_scripts')
<script src="{{ asset('js/reconhecimento-facial.js') }}"></script>
<script>
    (function () {
        const form = document.getElementById('galeria-upload-form');
        if (!form) {
            return;
        }
        const input = document.getElementById('galeria-fotos-input');
        const status = document.getElementById('galeria-upload-status');
        const submitBtn = document.getElementById('galeria-upload-submit');
        const filialSelect = document.getElementById('galeria-filial');
        const reconhecimentoCheck = document.getElementById('galeria-usar-reconhecimento');
        const reconhecimentoInfo = document.getElementById('galeria-reconhecimento-info');
        const reconhecimentoInput = document.getElementById('galeria-reconhecimentos-input');
        const reconhecimentoUrl = form.getAttribute('data-reconhecimento-url') || '/reconhecimento-facial/descritores';

        let alunosFace = [];
        let alunosFaceFilial = null;
        let carregandoAlunos = null;
        let busy = false;

        function setStatus(message) {
            if (status) {
                status.textContent = message || '';
            }
        }

        async function carregarAlunosFace(forcar) {
            if (!filialSelect || !reconhecimentoCheck || !reconhecimentoCheck.checked) {
                alunosFace = [];
                return [];
            }
            const filialId = filialSelect.value;
            if (!filialId) {
                alunosFace = [];
                return [];
            }
            if (!forcar && alunosFaceFilial === filialId) {
                return alunosFace;
            }
            if (carregandoAlunos && carregandoAlunos.filial === filialId) {
                return carregandoAlunos.promise;
            }
            if (reconhecimentoInfo) {
                reconhecimentoInfo.textContent = 'Carregando cadastros faciais da unidade...';
            }
            const promise = (async function () {
                try {
                    const resp = await fetch(reconhecimentoUrl + '?filial_id=' + encodeURIComponent(filialId), {
                        headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                        credentials: 'same-origin'
                    });
                    if (!resp.ok) {
                        throw new Error('http');
                    }
                    const data = await resp.json();
                    const lista = Array.isArray(data.alunos) ? data.alunos : [];
                    alunosFace = lista;
                    alunosFaceFilial = filialId;
                    if (reconhecimentoInfo) {
                        reconhecimentoInfo.textContent = lista.length
                            ? lista.length + ' aluno(s) com reconhecimento facial ativo nesta unidade.'
                            : 'Nenhum aluno com reconhecimento facial ativo nesta unidade; as fotos ser?o enviadas sem marca??o autom?tica.';
                    }
                    return lista;
                } catch (e) {
                    alunosFace = [];
                    alunosFaceFilial = null;
                    if (reconhecimentoInfo) {
                        reconhecimentoInfo.textContent = 'Reconhecimento facial indispon?vel no momento; as fotos ser?o enviadas sem marca??o autom?tica.';
                    }
                    return [];
                } finally {
                    carregandoAlunos = null;
                }
            })();
            carregandoAlunos = { filial: filialId, promise: promise };
            return promise;
        }

        if (filialSelect) {
            filialSelect.addEventListener('change', function () {
                alunosFaceFilial = null;
                alunosFace = [];
                carregarAlunosFace(true);
            });
        }
        if (reconhecimentoCheck) {
            reconhecimentoCheck.addEventListener('change', function () {
                if (reconhecimentoCheck.checked) {
                    carregarAlunosFace(false);
                }
            });
        }
        carregarAlunosFace(false);

        function loadImage(file) {
            return new Promise(function (resolve, reject) {
                const url = URL.createObjectURL(file);
                const img = new Image();
                img.onload = function () {
                    URL.revokeObjectURL(url);
                    resolve(img);
                };
                img.onerror = function () {
                    URL.revokeObjectURL(url);
                    reject(new Error('image'));
                };
                img.src = url;
            });
        }

        async function comprimir(file) {
            if (!file.type || file.type.indexOf('image/') !== 0) {
                return file;
            }
            try {
                const img = await loadImage(file);
                const largura = img.naturalWidth || img.width;
                const altura = img.naturalHeight || img.height;
                if (!largura || !altura) {
                    return file;
                }
                const maximo = 1600;
                const escala = Math.min(1, maximo / Math.max(largura, altura));
                const novaLargura = Math.max(1, Math.round(largura * escala));
                const novaAltura = Math.max(1, Math.round(altura * escala));
                const canvas = document.createElement('canvas');
                canvas.width = novaLargura;
                canvas.height = novaAltura;
                const ctx = canvas.getContext('2d');
                if (!ctx) {
                    return file;
                }
                ctx.fillStyle = '#ffffff';
                ctx.fillRect(0, 0, novaLargura, novaAltura);
                ctx.drawImage(img, 0, 0, novaLargura, novaAltura);
                const blob = await new Promise(function (resolve) {
                    canvas.toBlob(resolve, 'image/jpeg', 0.82);
                });
                if (!blob) {
                    return file;
                }
                if (blob.size >= file.size && file.size < 1.5 * 1024 * 1024) {
                    return file;
                }
                const nome = (file.name.replace(/\.[^.]+$/, '') || 'foto') + '.jpg';
                return new File([blob], nome, { type: 'image/jpeg', lastModified: Date.now() });
            } catch (e) {
                return file;
            }
        }

        async function reconhecerArquivos(arquivos) {
            const resultados = {};
            if (!reconhecimentoCheck || !reconhecimentoCheck.checked) {
                return resultados;
            }
            const alunos = await carregarAlunosFace(false);
            if (!alunos.length) {
                return resultados;
            }
            if (!window.AvanteFace) {
                return resultados;
            }
            setStatus('Carregando modelo de reconhecimento facial...');
            await window.AvanteFace.carregar();
            for (let i = 0; i < arquivos.length; i++) {
                setStatus('Reconhecendo rostos: foto ' + (i + 1) + ' de ' + arquivos.length + '...');
                let descritores = [];
                try {
                    descritores = await window.AvanteFace.detectarDescritores(arquivos[i]);
                } catch (e) {
                    descritores = [];
                }
                const porAluno = {};
                for (let j = 0; j < descritores.length; j++) {
                    const match = window.AvanteFace.melhorCorrespondencia(descritores[j], alunos, { limite: 0.48, margem: 0.06 });
                    if (match) {
                        const atual = porAluno[match.aluno_id];
                        if (!atual || match.distancia < atual.distancia) {
                            porAluno[match.aluno_id] = { aluno_id: match.aluno_id, distancia: match.distancia };
                        }
                    }
                }
                resultados[i] = Object.keys(porAluno).map(function (k) { return porAluno[k]; });
                await new Promise(function (resolve) { setTimeout(resolve, 0); });
            }
            return resultados;
        }

        if (input) {
            input.addEventListener('change', function () {
                if (status) {
                    status.textContent = input.files && input.files.length
                        ? input.files.length + ' foto(s) selecionada(s).'
                        : '';
                }
            });
        }

        form.addEventListener('submit', async function (ev) {
            if (busy) {
                ev.preventDefault();
                return;
            }
            if (!input || !input.files || input.files.length === 0) {
                return;
            }
            if (typeof DataTransfer === 'undefined') {
                return;
            }
            ev.preventDefault();
            busy = true;
            if (submitBtn) {
                submitBtn.disabled = true;
            }
            try {
                if (reconhecimentoInput) {
                    reconhecimentoInput.value = '';
                }
                setStatus('Otimizando fotos antes do envio...');
                const dt = new DataTransfer();
                for (let i = 0; i < input.files.length; i++) {
                    const processada = await comprimir(input.files[i]);
                    dt.items.add(processada);
                }
                input.files = dt.files;

                let resultados = {};
                if (reconhecimentoCheck && reconhecimentoCheck.checked) {
                    try {
                        resultados = await reconhecerArquivos(Array.from(dt.files));
                    } catch (e) {
                        resultados = {};
                    }
                }
                if (reconhecimentoInput) {
                    reconhecimentoInput.value = JSON.stringify(resultados);
                }
                setStatus('Enviando fotos...');
                form.submit();
            } catch (e) {
                busy = false;
                if (submitBtn) {
                    submitBtn.disabled = false;
                }
                setStatus('N?o foi poss?vel preparar as fotos. Tente novamente.');
            }
        });
    })();
</script>
@endsection
