(function () {
    'use strict';

    var carregando = null;

    function carregarImagem(src) {
        return new Promise(function (resolve, reject) {
            var img = new Image();
            img.onload = function () { resolve(img); };
            img.onerror = function () { reject(new Error('Não foi possível abrir a imagem.')); };
            img.src = src;
        });
    }

    function carregarScript(src) {
        return new Promise(function (resolve, reject) {
            var existente = document.querySelector('script[data-face-api="1"]');
            if (existente) {
                if (existente.getAttribute('data-loaded') === '1') {
                    resolve();
                } else {
                    existente.addEventListener('load', function () { resolve(); });
                    existente.addEventListener('error', function () { reject(new Error('Falha ao carregar biblioteca de reconhecimento.')); });
                }
                return;
            }
            var script = document.createElement('script');
            script.src = src;
            script.async = true;
            script.setAttribute('data-face-api', '1');
            script.addEventListener('load', function () {
                script.setAttribute('data-loaded', '1');
                resolve();
            });
            script.addEventListener('error', function () {
                reject(new Error('Falha ao carregar biblioteca de reconhecimento.'));
            });
            document.head.appendChild(script);
        });
    }

    function carregar() {
        if (window.faceapi && window.faceapi.nets
            && window.faceapi.nets.ssdMobilenetv1.isLoaded
            && window.faceapi.nets.faceLandmark68Net.isLoaded
            && window.faceapi.nets.faceRecognitionNet.isLoaded) {
            return Promise.resolve(window.faceapi);
        }
        if (!carregando) {
            carregando = (async function () {
                if (!window.faceapi) {
                    await carregarScript('/vendor/face-api/face-api.min.js');
                }
                var faceapi = window.faceapi;
                var base = '/models/face-api';
                await faceapi.nets.ssdMobilenetv1.loadFromUri(base);
                await faceapi.nets.faceLandmark68Net.loadFromUri(base);
                await faceapi.nets.faceRecognitionNet.loadFromUri(base);
                return faceapi;
            })().catch(function (err) {
                carregando = null;
                throw err;
            });
        }
        return carregando;
    }

    async function detectarDescritores(imagemOuArquivo) {
        var faceapi = await carregar();
        var img = imagemOuArquivo;
        var objectUrl = null;
        try {
            if (imagemOuArquivo instanceof Blob || imagemOuArquivo instanceof File) {
                objectUrl = URL.createObjectURL(imagemOuArquivo);
                img = await carregarImagem(objectUrl);
            } else if (typeof imagemOuArquivo === 'string') {
                img = await carregarImagem(imagemOuArquivo);
            }
            var options = new faceapi.SsdMobilenetv1Options({ minConfidence: 0.5 });
            var resultados = await faceapi
                .detectAllFaces(img, options)
                .withFaceLandmarks()
                .withFaceDescriptors();
            return resultados.map(function (r) {
                return Array.from(r.descriptor);
            });
        } finally {
            if (objectUrl) {
                URL.revokeObjectURL(objectUrl);
            }
        }
    }

    function distanciaEuclidiana(a, b) {
        if (!a || !b || a.length !== b.length) {
            return Infinity;
        }
        var soma = 0;
        for (var i = 0; i < a.length; i++) {
            var diff = a[i] - b[i];
            soma += diff * diff;
        }
        return Math.sqrt(soma);
    }

    function melhorCorrespondencia(descritor, alunos, opcoes) {
        var limite = opcoes && typeof opcoes.limite === 'number' ? opcoes.limite : 0.48;
        var margem = opcoes && typeof opcoes.margem === 'number' ? opcoes.margem : 0.06;
        var melhor = null;
        var segundo = null;

        for (var i = 0; i < alunos.length; i++) {
            var aluno = alunos[i];
            if (!aluno || !aluno.descriptor || aluno.descriptor.length !== descritor.length) {
                continue;
            }
            var d = distanciaEuclidiana(descritor, aluno.descriptor);
            if (!melhor || d < melhor.distancia) {
                segundo = melhor;
                melhor = { aluno: aluno, distancia: d };
            } else if (!segundo || d < segundo.distancia) {
                segundo = { aluno: aluno, distancia: d };
            }
        }

        if (!melhor) {
            return null;
        }
        if (melhor.distancia > limite) {
            return null;
        }
        if (segundo && (segundo.distancia - melhor.distancia) < margem) {
            return null;
        }

        return {
            aluno_id: melhor.aluno.id,
            nome: melhor.aluno.nome,
            distancia: Number(melhor.distancia.toFixed(4))
        };
    }

    window.AvanteFace = {
        carregar: carregar,
        detectarDescritores: detectarDescritores,
        distanciaEuclidiana: distanciaEuclidiana,
        melhorCorrespondencia: melhorCorrespondencia
    };
})();
