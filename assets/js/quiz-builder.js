//quiz-builder.js - assistente de criação de quiz (professor/criar-quiz.php)

//tudo o que o professor escolhe vai sendo guardado nesse objeto, etapa por etapa
const quiz = {
    curso: '',
    cursoNome: '', //nome completo do curso, como aparece no cartão (ex.: "Análise e Desenvolvimento de Sistemas (ADS)")
    disciplina: '',
    titulo: '',
    descricao: '',
    dificuldade: '',
    visibilidade: '',
    disciplinaId: 0, //id da disciplina no banco (é ele que o servidor recebe)
    tempoLimiteSegundos: 0, //o assistente ainda não tem esse campo: 0 = sem limite (ao editar, mantém o valor que já estava salvo)
    permitirRepeticao: false, //idem
    perguntas: [] //cada pergunta: { enunciado, alternativas: [textos], correta: índice }
};

let quizEmEdicaoId = 0; //0 = quiz novo. Depois de salvar (ou ao editar), guarda o id: assim salvar de novo ATUALIZA o mesmo quiz em vez de criar outro

//disciplinas de cada curso, vindas do servidor (api/disciplinas.php). cada item: { id, nome }
//começa com os quatro cursos vazios e é preenchida por carregarDisciplinas()
const disciplinasPorCurso = {
    'ADS': [],
    'Ciência da Computação': [],
    'Informática para Internet': [],
    'Gestão da TI': []
};
let disciplinasCarregadas = false; //true quando a lista chegou do servidor

//pega os elementos da etapa 1 uma vez só
const radiosCurso = document.querySelectorAll('input[name="curso"]');
const grupoDisciplina = document.getElementById('grupo-disciplina');
const legendaDisciplina = document.getElementById('legenda-disciplina');
const listaDisciplinas = document.getElementById('lista-disciplinas');
const erroEtapa1 = document.getElementById('erro-etapa-1');
const btnContinuar1 = document.getElementById('btn-continuar-1');

//recebe um número e devolve o texto "N quizzes já criados" no singular ou plural
function textoQuizzes(quantidade) {
    if (quantidade === 0) {
        return 'Nenhum quiz criado ainda';
    }
    if (quantidade === 1) {
        return '1 quiz já criado nesta disciplina';
    }
    return quantidade + ' quizzes já criados nesta disciplina';
}

//monta o cartão de uma disciplina com createElement (textContent: o texto nunca é lido como HTML)
function criarOpcaoDisciplina(disciplina) {
    const label = document.createElement('label');
    label.className = 'opcao-card';

    const input = document.createElement('input');
    input.type = 'radio';
    input.name = 'disciplina';
    input.value = disciplina.nome;

    const nome = document.createElement('span');
    nome.textContent = disciplina.nome;

    input.addEventListener('change', function () {
        quiz.disciplina = input.value; //guarda a disciplina escolhida
        quiz.disciplinaId = disciplina.id; //e o id dela, que o servidor recebe
        erroEtapa1.hidden = true; //some com o erro, se estava aparecendo
    });

    label.appendChild(input);
    label.appendChild(nome);
    if (typeof disciplina.quizzes === 'number') { //a contagem só aparece se o servidor mandar (api/disciplinas.php hoje não manda)
        const detalhe = document.createElement('span');
        detalhe.className = 'opcao-detalhe';
        detalhe.textContent = textoQuizzes(disciplina.quizzes);
        label.appendChild(detalhe);
    }
    return label;
}

//mostra as disciplinas do curso escolhido
function mostrarDisciplinas(curso) {
    const disciplinas = disciplinasPorCurso[curso];

    listaDisciplinas.textContent = ''; //limpa a lista do curso anterior
    for (let i = 0; i < disciplinas.length; i++) {
        listaDisciplinas.appendChild(criarOpcaoDisciplina(disciplinas[i]));
    }
    if (disciplinas.length === 0) { //curso sem disciplina cadastrada: o professor pode criar a primeira
        const vazio = document.createElement('p');
        vazio.className = 'text-muted';
        vazio.textContent = disciplinasCarregadas ? 'Nenhuma disciplina cadastrada neste curso ainda.' : 'Carregando disciplinas...';
        listaDisciplinas.appendChild(vazio);
    }

    legendaDisciplina.textContent = 'Selecione a disciplina de ' + curso;
    grupoDisciplina.hidden = false; //mostra o grupo
}

//quando o curso muda: guarda o curso, zera a disciplina e mostra a lista nova
for (let i = 0; i < radiosCurso.length; i++) {
    radiosCurso[i].addEventListener('change', function () {
        quiz.curso = this.value;
        quiz.cursoNome = this.parentNode.textContent.trim(); //texto do cartão (o label que envolve o radio)
        quiz.disciplina = ''; //a disciplina antiga não vale para o curso novo
        quiz.disciplinaId = 0;
        erroEtapa1.hidden = true;
        fecharFormNovaDisciplina(); //trocou de curso: fecha o formulário de nova disciplina, se estava aberto
        mostrarDisciplinas(this.value);
    });
}

//NOVA DISCIPLINA (enviada ao servidor por api/criar-disciplina.php)

const btnNovaDisciplina = document.getElementById('btn-nova-disciplina');
const formNovaDisciplina = document.getElementById('form-nova-disciplina');
const campoNovaDisciplina = document.getElementById('campo-nova-disciplina');
const erroNovaDisciplina = document.getElementById('erro-nova-disciplina');

//fecha o formulário, limpa o campo e volta a mostrar o botão "+ Criar nova disciplina"
function fecharFormNovaDisciplina() {
    formNovaDisciplina.hidden = true;
    btnNovaDisciplina.hidden = false;
    campoNovaDisciplina.value = '';
    erroNovaDisciplina.hidden = true;
}

btnNovaDisciplina.addEventListener('click', function () {
    btnNovaDisciplina.hidden = true; //o botão some, o formulário aparece no lugar
    formNovaDisciplina.hidden = false;
    campoNovaDisciplina.focus(); //o cursor já vai para o campo
});

document.getElementById('btn-cancelar-disciplina').addEventListener('click', function () {
    fecharFormNovaDisciplina();
    btnNovaDisciplina.focus(); //devolve o foco ao botão que abriu o formulário
});

//cria a disciplina digitada no servidor e, se der certo, a adiciona ao curso escolhido já marcada
async function salvarNovaDisciplina() {
    const nome = campoNovaDisciplina.value.trim();
    const disciplinas = disciplinasPorCurso[quiz.curso];
    const btnSalvarDisciplina = document.getElementById('btn-salvar-disciplina');

    if (nome.length < 3) {
        erroNovaDisciplina.textContent = 'Digite um nome com pelo menos 3 caracteres.';
        erroNovaDisciplina.hidden = false;
        campoNovaDisciplina.focus();
        return;
    }
    for (let i = 0; i < disciplinas.length; i++) {
        if (disciplinas[i].nome.toLowerCase() === nome.toLowerCase()) {
            erroNovaDisciplina.textContent = 'Este curso já tem uma disciplina com esse nome.';
            erroNovaDisciplina.hidden = false;
            campoNovaDisciplina.focus();
            return;
        }
    }

    bloquearBotao(btnSalvarDisciplina, true); //evita duplo clique durante o envio
    const resposta = await chamarApi('criar-disciplina.php', { curso: quiz.curso, nome: nome });
    bloquearBotao(btnSalvarDisciplina, false);
    if (!resposta.sucesso) {
        erroNovaDisciplina.textContent = (resposta.campos && resposta.campos.nome) ? resposta.campos.nome : textoDoErro(resposta);
        erroNovaDisciplina.hidden = false;
        campoNovaDisciplina.focus();
        return;
    }

    const criada = resposta.dados.disciplina; //{ id, curso, nome } como ficou no banco
    disciplinas.push({ id: criada.id, nome: criada.nome }); //entra na lista, sem nenhum quiz ainda
    mostrarDisciplinas(quiz.curso); //redesenha a lista, já com a nova

    const radios = listaDisciplinas.querySelectorAll('input[type="radio"]');
    const novo = radios[radios.length - 1]; //a nova é a última da lista
    novo.checked = true; //deixa marcada
    quiz.disciplina = criada.nome; //e guardada
    quiz.disciplinaId = criada.id;
    erroEtapa1.hidden = true;

    fecharFormNovaDisciplina();
    novo.focus(); //o professor vê qual ficou selecionada
}

document.getElementById('btn-salvar-disciplina').addEventListener('click', salvarNovaDisciplina);

//Enter no campo também adiciona (não há <form>, então o Enter não faz nada sozinho)
campoNovaDisciplina.addEventListener('keydown', function (evento) {
    if (evento.key === 'Enter') {
        evento.preventDefault();
        salvarNovaDisciplina();
    }
});
campoNovaDisciplina.addEventListener('input', function () {
    erroNovaDisciplina.hidden = true; //voltou a digitar: o erro some
});

//mostra uma mensagem de erro na etapa 1 e leva o foco para o primeiro campo a corrigir
function mostrarErroEtapa1(texto, campo) {
    erroEtapa1.textContent = texto;
    erroEtapa1.hidden = false;
    campo.focus();
}

btnContinuar1.addEventListener('click', function () {
    if (quiz.curso === '') {
        mostrarErroEtapa1('Selecione o curso para continuar.', radiosCurso[0]);
        return;
    }
    if (quiz.disciplina === '') {
        mostrarErroEtapa1('Selecione a disciplina para continuar.', listaDisciplinas.querySelector('input'));
        return;
    }
    erroEtapa1.hidden = true;
        irParaEtapa(2); //etapa 1 válida: avança
});

//NAVEGAÇÃO ENTRE AS ETAPAS

const secoesEtapa = [
    document.getElementById('wizard-step-1'),
    document.getElementById('wizard-step-2'),
    document.getElementById('wizard-step-3')
];
const itensEtapa = document.querySelectorAll('.etapa-item'); //os três itens do indicador

function irParaEtapa(numero) {
    for (let i = 0; i < secoesEtapa.length; i++) {
        secoesEtapa[i].hidden = (i + 1 !== numero); //só a etapa pedida fica visível

        itensEtapa[i].classList.remove('etapa-atual', 'etapa-concluida');
        itensEtapa[i].removeAttribute('aria-current');

        //etapas que ficaram para trás mostram ✓ no círculo; as outras mostram o número
        itensEtapa[i].querySelector('.etapa-numero').textContent = (i + 1 < numero) ? '✓' : String(i + 1);

        if (i + 1 < numero) {
            itensEtapa[i].classList.add('etapa-concluida'); //etapas que ficaram para trás
        }
        if (i + 1 === numero) {
            itensEtapa[i].classList.add('etapa-atual'); //etapa de agora
            itensEtapa[i].setAttribute('aria-current', 'step'); //leitor de tela anuncia "etapa atual"
        }
    }

    //selo "Curso → Disciplina" das etapas 2 e 3 (textContent: seguro, nunca lido como HTML)
    const trilhas = document.querySelectorAll('.wizard-trilha');
    for (let i = 0; i < trilhas.length; i++) {
        trilhas[i].textContent = quiz.cursoNome + ' → ' + quiz.disciplina;
    }

    //leva o foco para o título da nova etapa (leitor de tela anuncia onde o professor está)
    const titulo = secoesEtapa[numero - 1].querySelector('h1');
    titulo.setAttribute('tabindex', '-1'); //permite receber foco por código, sem entrar na ordem do Tab
    titulo.focus();
    window.scrollTo(0, 0);
}

//ETAPA 2: informações do quiz

const campoTitulo = document.getElementById('quiz-titulo');
const campoDescricao = document.getElementById('quiz-descricao');
const radiosDificuldade = document.querySelectorAll('input[name="dificuldade"]');
const erroEtapa2 = document.getElementById('erro-etapa-2');

//mostra uma mensagem de erro na etapa 2 e leva o foco para o campo a corrigir
function mostrarErroEtapa2(texto, campo) {
    erroEtapa2.textContent = texto;
    erroEtapa2.hidden = false;
    campo.focus();
}

//guarda a dificuldade escolhida e some com o erro
for (let i = 0; i < radiosDificuldade.length; i++) {
    radiosDificuldade[i].addEventListener('change', function () {
        quiz.dificuldade = this.value;
        erroEtapa2.hidden = true;
    });
}

//quando o professor volta a digitar o título, o erro some
campoTitulo.addEventListener('input', function () {
    erroEtapa2.hidden = true;
});

document.getElementById('btn-continuar-2').addEventListener('click', function () {
    const titulo = campoTitulo.value.trim(); //trim tira espaços do começo e do fim

    if (titulo.length < 3) {
        mostrarErroEtapa2('Digite um título com pelo menos 3 caracteres.', campoTitulo);
        return;
    }
    if (quiz.dificuldade === '') {
        mostrarErroEtapa2('Selecione a dificuldade para continuar.', radiosDificuldade[0]);
        return;
    }

    quiz.titulo = titulo;
    quiz.descricao = campoDescricao.value.trim();
    erroEtapa2.hidden = true;
    irParaEtapa(3);
});

//botões Voltar: os dados continuam preenchidos, porque as etapas só ficam escondidas
document.getElementById('btn-voltar-2').addEventListener('click', function () {
    irParaEtapa(1);
});
document.getElementById('btn-voltar-3').addEventListener('click', function () {
    irParaEtapa(2);
});

//ETAPA 3: editor de uma pergunta

const MIN_ALTERNATIVAS = 2;
const MAX_ALTERNATIVAS = 5;
const LETRAS = ['A', 'B', 'C', 'D', 'E']; //uma letra para cada alternativa

const campoEnunciado = document.getElementById('pergunta-enunciado');
const listaAlternativas = document.getElementById('lista-alternativas');
const btnAddAlternativa = document.getElementById('btn-add-alternativa');
const erroEtapa3 = document.getElementById('erro-etapa-3');

//monta uma linha de alternativa (os detalhes de letra e botões são acertados em atualizarAlternativas)
function criarLinhaAlternativa() {
    const linha = document.createElement('div');
    linha.className = 'alternativa-linha';

    const radio = document.createElement('input');
    radio.type = 'radio';
    radio.name = 'correta'; //mesmo nome em todas: só uma pode ser a correta

    const letra = document.createElement('span');
    letra.className = 'alternativa-letra';

    const texto = document.createElement('input');
    texto.type = 'text';
    texto.maxLength = 200;
    texto.autocomplete = 'off';

    const btnRemover = document.createElement('button');
    btnRemover.type = 'button';
    btnRemover.className = 'btn btn-outline';
    btnRemover.textContent = '×'; 
    btnRemover.title = 'Remover alternativa'; //dica ao passar o mouse
    btnRemover.addEventListener('click', function () {
        linha.remove(); //tira a linha da tela
        atualizarAlternativas();
    });

    linha.appendChild(radio);
    linha.appendChild(letra);
    linha.appendChild(texto);
    linha.appendChild(btnRemover);
    return linha;
}

//reorganiza as linhas: letras na ordem, rótulos de acessibilidade e botões ligados ou desligados
function atualizarAlternativas() {
    const linhas = listaAlternativas.querySelectorAll('.alternativa-linha');

    for (let i = 0; i < linhas.length; i++) {
        const letra = LETRAS[i];
        linhas[i].querySelector('.alternativa-letra').textContent = letra;
        linhas[i].querySelector('input[type="radio"]').value = i;
        linhas[i].querySelector('input[type="radio"]').setAttribute('aria-label', 'Alternativa ' + letra + ' é a correta');
        linhas[i].querySelector('input[type="text"]').setAttribute('aria-label', 'Texto da alternativa ' + letra);
        linhas[i].querySelector('button').setAttribute('aria-label', 'Remover alternativa ' + letra);
        linhas[i].querySelector('button').disabled = (linhas.length <= MIN_ALTERNATIVAS); //não deixa ficar com menos de 2
    }

    btnAddAlternativa.disabled = (linhas.length >= MAX_ALTERNATIVAS); //não deixa passar de 5
}

//adicionar alternativa: cria a linha, atualiza e leva o cursor para o campo novo
btnAddAlternativa.addEventListener('click', function () {
    const linha = criarLinhaAlternativa();
    listaAlternativas.appendChild(linha);
    atualizarAlternativas();
    linha.querySelector('input[type="text"]').focus();
});

//qualquer digitação ou marcação some com o erro da etapa 3
campoEnunciado.addEventListener('input', function () {
    erroEtapa3.hidden = true;
});
listaAlternativas.addEventListener('input', function () {
    erroEtapa3.hidden = true;
});
listaAlternativas.addEventListener('change', function () {
    erroEtapa3.hidden = true;
});

//deixa o editor limpo: enunciado vazio e 4 alternativas vazias (A a D), como no protótipo
function resetarEditor() {
    campoEnunciado.value = '';
    listaAlternativas.textContent = '';
    for (let i = 0; i < 4; i++) {
        listaAlternativas.appendChild(criarLinhaAlternativa());
    }
    atualizarAlternativas();
}

resetarEditor(); //estado inicial do editor

//LISTA DE PERGUNTAS DO QUIZ

const listaPerguntas = document.getElementById('lista-perguntas');
const mensagemSemPerguntas = document.getElementById('mensagem-sem-perguntas');
const contagemPerguntas = document.getElementById('contagem-perguntas');
const statusPergunta = document.getElementById('status-pergunta');

//mostra um erro na etapa 3 e leva o foco para o campo a corrigir
function mostrarErroEtapa3(texto, campo) {
    statusPergunta.textContent = ''; //apaga o aviso de sucesso, se houver
    erroEtapa3.textContent = texto;
    erroEtapa3.hidden = false;
    campo.focus();
}

//confere o editor. devolve true se a pergunta está pronta para entrar no quiz
function perguntaValida() {
    if (campoEnunciado.value.trim() === '') {
        mostrarErroEtapa3('Escreva o enunciado da pergunta.', campoEnunciado);
        return false;
    }

    const linhas = listaAlternativas.querySelectorAll('.alternativa-linha');
    for (let i = 0; i < linhas.length; i++) {
        const campo = linhas[i].querySelector('input[type="text"]');
        if (campo.value.trim() === '') {
            mostrarErroEtapa3('Preencha o texto da alternativa ' + LETRAS[i] + ' ou remova-a.', campo);
            return false;
        }
    }

    if (listaAlternativas.querySelector('input[type="radio"]:checked') === null) {
        mostrarErroEtapa3('Marque qual alternativa é a correta.', linhas[0].querySelector('input[type="radio"]'));
        return false;
    }

    return true;
}

//lê o editor e devolve a pergunta como objeto
function lerPerguntaDoEditor() {
    const linhas = listaAlternativas.querySelectorAll('.alternativa-linha');
    const alternativas = [];
    let correta = 0;

    for (let i = 0; i < linhas.length; i++) {
        alternativas.push(linhas[i].querySelector('input[type="text"]').value.trim());
        if (linhas[i].querySelector('input[type="radio"]').checked) {
            correta = i; //posição da alternativa marcada
        }
    }

    return {
        enunciado: campoEnunciado.value.trim(),
        alternativas: alternativas,
        correta: correta
    };
}

//cria um botão de ícone de uma pergunta (↑ ↓ ✎ 🗑): o aria-label diz ao leitor de tela o que ele faz
function criarBotaoAcao(icone, rotulo, acao, aoClicar) {
    const botao = document.createElement('button');
    botao.type = 'button';
    botao.className = 'btn btn-outline btn-icone';
    botao.textContent = icone;
    botao.setAttribute('aria-label', rotulo); //o leitor de tela lê o rótulo, não o ícone
    botao.title = rotulo; //dica que aparece ao passar o mouse
    botao.dataset.acao = acao; //marca o botão para o JS achá-lo depois (data-acao)
    botao.addEventListener('click', aoClicar);
    return botao;
}

//desenha a lista de perguntas do zero, a partir de quiz.perguntas (uma linha compacta por pergunta)
function renderizarPerguntas() {
    listaPerguntas.textContent = ''; //esvazia a lista antes de desenhar de novo

    for (let i = 0; i < quiz.perguntas.length; i++) {
        const pergunta = quiz.perguntas[i];

        const item = document.createElement('li');
        item.className = 'pergunta-item';
        if (i === indiceEmEdicao) {
            item.classList.add('pergunta-item-editando'); //a pergunta que está no editor fica destacada
        }

        const numero = document.createElement('span');
        numero.className = 'pergunta-numero';
        numero.textContent = i + 1;

        const corpo = document.createElement('div');
        corpo.className = 'pergunta-corpo';

        const enunciado = document.createElement('p');
        enunciado.className = 'pergunta-enunciado';
        enunciado.textContent = pergunta.enunciado; //textContent: nunca lido como HTML

        const meta = document.createElement('p');
        meta.className = 'pergunta-meta';
        meta.textContent = '✓ Resposta correta definida · ' + pergunta.alternativas.length + ' alternativas';

        corpo.appendChild(enunciado);
        corpo.appendChild(meta);

        const acoes = document.createElement('div');
        acoes.className = 'pergunta-acoes';

        const btnSubir = criarBotaoAcao('↑', 'Subir a pergunta ' + (i + 1), 'subir', function () {
            moverPergunta(i, -1);
        });
        btnSubir.disabled = (i === 0); //a primeira não sobe

        const btnDescer = criarBotaoAcao('↓', 'Descer a pergunta ' + (i + 1), 'descer', function () {
            moverPergunta(i, 1);
        });
        btnDescer.disabled = (i === quiz.perguntas.length - 1); //a última não desce

        const btnEditar = criarBotaoAcao('\u270E\uFE0E', 'Editar a pergunta ' + (i + 1), 'editar', function () {
            editarPergunta(i);
        });

        const btnRemover = criarBotaoAcao('🗑', 'Remover a pergunta ' + (i + 1), 'remover', function () {
            removerPergunta(i);
        });

        acoes.appendChild(btnSubir);
        acoes.appendChild(btnDescer);
        acoes.appendChild(btnEditar);
        acoes.appendChild(btnRemover);

        item.appendChild(numero);
        item.appendChild(corpo);
        item.appendChild(acoes);
        listaPerguntas.appendChild(item);
    }

    const total = quiz.perguntas.length;
    contagemPerguntas.textContent = total + (total === 1 ? ' pergunta cadastrada' : ' perguntas cadastradas');
    mensagemSemPerguntas.hidden = (total > 0); //some a mensagem quando há perguntas
    atualizarEditor(); //e confere se o editor deve aparecer ou ficar escondido
}

//EDITAR, REMOVER E MOVER PERGUNTAS

const tituloEditor = document.getElementById('titulo-editor');
const tituloListaPerguntas = document.getElementById('titulo-lista-perguntas');
const editorPergunta = document.getElementById('editor-pergunta'); //caixa do editor (ganha destaque quando está editando)
const btnAddPergunta = document.getElementById('btn-add-pergunta');
const btnCancelarEdicao = document.getElementById('btn-cancelar-edicao');
const erroPublicar = document.getElementById('erro-publicar');

let indiceEmEdicao = -1; //-1 = criando pergunta nova. 0, 1, 2... = editando essa pergunta

let criandoNova = false; //true quando o professor abriu o editor pelo "+ Adicionar pergunta"

const btnNovaPergunta = document.getElementById('btn-nova-pergunta');
const areaNovaPergunta = document.getElementById('area-nova-pergunta');

//decide o que aparece: o editor (sem perguntas, editando ou criando) ou só o link "+ Adicionar pergunta"
function atualizarEditor() {
    const mostrar = (quiz.perguntas.length === 0 || indiceEmEdicao !== -1 || criandoNova);
    editorPergunta.hidden = !mostrar;
    areaNovaPergunta.hidden = mostrar; //o link some enquanto o editor está aberto
    //"Cancelar" só faz sentido se há para onde voltar (editando, ou já existem perguntas)
    btnCancelarEdicao.hidden = (quiz.perguntas.length === 0 && indiceEmEdicao === -1);
}

btnNovaPergunta.addEventListener('click', function () {
    criandoNova = true;
    atualizarEditor();
    campoEnunciado.focus(); //o cursor já vai para o enunciado
});

//sai do modo de edição e deixa o editor pronto para uma pergunta nova
function cancelarEdicao() {
    if (indiceEmEdicao === -1) {
        return; //não estava editando: não mexe no que o professor está digitando
    }
    indiceEmEdicao = -1;
    resetarEditor();
    tituloEditor.textContent = 'Nova pergunta';
    btnAddPergunta.textContent = 'Salvar pergunta';
    btnCancelarEdicao.hidden = true;
    editorPergunta.classList.remove('editor-editando'); //tira o destaque do editor
    renderizarPerguntas(); //e da pergunta na lista
}

//joga a pergunta escolhida de volta no editor para o professor alterar
function editarPergunta(indice) {
    const pergunta = quiz.perguntas[indice];
    indiceEmEdicao = indice;
    criandoNova = false; //editar uma existente substitui o que estava sendo digitado como nova

    campoEnunciado.value = pergunta.enunciado;
    listaAlternativas.textContent = '';
    for (let j = 0; j < pergunta.alternativas.length; j++) {
        const linha = criarLinhaAlternativa();
        linha.querySelector('input[type="text"]').value = pergunta.alternativas[j];
        listaAlternativas.appendChild(linha);
        if (j === pergunta.correta) {
            linha.querySelector('input[type="radio"]').checked = true; //remarca a correta
        }
    }
    atualizarAlternativas();

    tituloEditor.textContent = 'Pergunta ' + (indice + 1) + ' — editando';
    btnAddPergunta.textContent = 'Salvar pergunta'; //o mesmo texto do modo "nova pergunta"
    editorPergunta.classList.add('editor-editando'); //destaca o editor
    renderizarPerguntas(); //destaca a pergunta na lista
    btnCancelarEdicao.hidden = false;
    erroEtapa3.hidden = true;
    statusPergunta.textContent = '';
    campoEnunciado.focus();
}

btnCancelarEdicao.addEventListener('click', function () {
    if (criandoNova) {
        criandoNova = false; //cancelou uma pergunta nova: fecha o editor sem salvar
        resetarEditor();
        atualizarEditor();
        statusPergunta.textContent = 'Nova pergunta cancelada.';
        btnNovaPergunta.focus(); //devolve o foco ao link que abriu o editor
        return;
    }
    cancelarEdicao();
    statusPergunta.textContent = 'Edição cancelada.';
});

function removerPergunta(indice) {
    cancelarEdicao(); //os números mudam, então a edição em andamento é cancelada
    quiz.perguntas.splice(indice, 1); //tira 1 item da posição indicada
    renderizarPerguntas();
    statusPergunta.textContent = 'Pergunta removida.';
    tituloListaPerguntas.setAttribute('tabindex', '-1');
    tituloListaPerguntas.focus(); //o botão que foi clicado sumiu, então o foco vai para o título da lista
}

//troca a pergunta de lugar: delta -1 sobe, +1 desce
function moverPergunta(indice, delta) {
    const novo = indice + delta;
    cancelarEdicao();

    const pergunta = quiz.perguntas.splice(indice, 1)[0]; //tira da posição antiga
    quiz.perguntas.splice(novo, 0, pergunta); //coloca na posição nova
    renderizarPerguntas();
    statusPergunta.textContent = 'Pergunta movida para a posição ' + (novo + 1) + '.';

    //devolve o foco ao mesmo tipo de botão, já na nova posição (se estiver desativado, usa o Editar)
    const item = listaPerguntas.children[novo];
    let botao = item.querySelector('[data-acao="' + (delta < 0 ? 'subir' : 'descer') + '"]');
    if (botao.disabled) {
        botao = item.querySelector('[data-acao="editar"]');
    }
    botao.focus();
}

//o botão principal do editor: adiciona uma pergunta nova OU salva a que está sendo editada
btnAddPergunta.addEventListener('click', function () {
    if (!perguntaValida()) {
        return;
    }

    const pergunta = lerPerguntaDoEditor();
    let mensagem;

    if (indiceEmEdicao === -1) {
        quiz.perguntas.push(pergunta);
        mensagem = 'Pergunta ' + quiz.perguntas.length + ' adicionada ao quiz.';
    } else {
        quiz.perguntas[indiceEmEdicao] = pergunta; //troca a antiga pela alterada
        mensagem = 'Pergunta ' + (indiceEmEdicao + 1) + ' atualizada.';
    }

    criandoNova = false; //salvou: o editor volta a se esconder
    renderizarPerguntas();
    cancelarEdicao(); //se estava editando, volta ao modo "nova pergunta"
    resetarEditor(); //editor limpo para a próxima

    erroEtapa3.hidden = true;
    erroPublicar.hidden = true;
    statusPergunta.textContent = mensagem;
        //se o editor continua aberto (ainda sem perguntas), foca o enunciado; senão, foca o link "+ Adicionar pergunta"
    if (!editorPergunta.hidden) {
        campoEnunciado.focus();
    } else {
        btnNovaPergunta.focus();
    }
});

//quando o professor volta a digitar, o aviso de sucesso antigo some
campoEnunciado.addEventListener('input', function () {
    statusPergunta.textContent = '';
});
listaAlternativas.addEventListener('input', function () {
    statusPergunta.textContent = '';
});

//botão "Revisar e publicar": exige ao menos uma pergunta e nenhuma edição pendente
document.getElementById('btn-continuar-3').addEventListener('click', function () {
    if (indiceEmEdicao !== -1) {
        erroPublicar.textContent = 'Salve ou cancele a edição da pergunta antes de continuar.';
        erroPublicar.hidden = false;
        btnAddPergunta.focus();
        return;
    }
    if (quiz.perguntas.length === 0) {
        erroPublicar.textContent = 'Adicione pelo menos uma pergunta ao quiz para continuar.';
        erroPublicar.hidden = false;
        campoEnunciado.focus();
        return;
    }
    erroPublicar.hidden = true;
    abrirModalPublicacao(); //tudo certo: abre a janela de publicação
});

//monta o objeto único que o servidor recebe (api/salvar-quiz.php) a partir do que o professor montou nas três etapas
//acao: 'rascunho' (salva sem publicar) ou 'publicar'
function montarObjetoDoQuiz(acao) {
    const questoes = [];
    for (let i = 0; i < quiz.perguntas.length; i++) {
        const p = quiz.perguntas[i];
        const alternativas = [];
        for (let k = 0; k < p.alternativas.length; k++) {
            alternativas.push({ texto: p.alternativas[k], correta: (k === p.correta) }); //o índice da correta vira true/false em cada alternativa
        }
        questoes.push({ enunciado: p.enunciado, alternativas: alternativas });
    }
    return {
        quiz_id: quizEmEdicaoId, //0 = novo; maior que 0 = atualiza esse quiz
        acao: acao,
        titulo: quiz.titulo,
        descricao: quiz.descricao,
        disciplina_id: quiz.disciplinaId,
        dificuldade: quiz.dificuldade,
        visibilidade: quiz.visibilidade || 'publico', //rascunho ainda não passou pela janela de publicação: usa Público como padrão
        tempo_limite_segundos: quiz.tempoLimiteSegundos,
        permitir_repeticao: quiz.permitirRepeticao,
        questoes: questoes
    };
}

//texto de erro do envio: se o servidor apontou campos, junta as frases dele; senão usa a tabela do api.js
function textoDoErroDoQuiz(resposta) {
    if (resposta.campos) {
        const frases = Object.values(resposta.campos);
        if (frases.length > 0) {
            return frases.join(' ');
        }
    }
    return textoDoErro(resposta);
}

//mostra o erro de envio na etapa 3 (o mesmo parágrafo do "adicione pelo menos uma pergunta") e leva o foco até ele
function mostrarErroDeEnvio(resposta) {
    erroPublicar.textContent = textoDoErroDoQuiz(resposta); //textContent: seguro
    erroPublicar.hidden = false;
    btnContinuar3.focus();
}

//"Salvar rascunho": manda o quiz ao servidor sem publicar
let tempoRascunho; //guarda o timer do aviso: um clique novo cancela o anterior e o aviso não some antes da hora
document.getElementById('btn-rascunho').addEventListener('click', async function () {
    const botao = this;
    const status = document.getElementById('status-rascunho');

    if (indiceEmEdicao !== -1) {
        erroPublicar.textContent = 'Salve ou cancele a edição da pergunta antes de salvar o rascunho.';
        erroPublicar.hidden = false;
        btnAddPergunta.focus();
        return;
    }
    erroPublicar.hidden = true;
    bloquearBotao(botao, true); //evita duplo clique durante o envio
    const resposta = await chamarApi('salvar-quiz.php', montarObjetoDoQuiz('rascunho'));
    bloquearBotao(botao, false);
    if (!resposta.sucesso) {
        status.textContent = '';
        mostrarErroDeEnvio(resposta);
        return;
    }
    quizEmEdicaoId = resposta.dados.quiz_id; //próximo clique atualiza este mesmo rascunho

    status.textContent = 'Rascunho salvo.';
    clearTimeout(tempoRascunho); //cancela o timer antigo, se existir
    tempoRascunho = setTimeout(function () {
        status.textContent = ''; //depois de 3 segundos, apaga a mensagem
    }, 3000);
});

renderizarPerguntas(); //estado inicial: lista vazia com a mensagem

//MODAL DE PUBLICAÇÃO

const modalPublicacao = document.getElementById('modal-publicacao');
const btnContinuar3 = document.getElementById('btn-continuar-3');

//o valor guardado (facil, medio, dificil) vira o texto mostrado
const rotulosDificuldade = {
    facil: 'Fácil',
    medio: 'Médio',
    dificil: 'Difícil'
};

//preenche o resumo com o que o professor montou e abre a janela
function abrirModalPublicacao() {
    //o texto do Público cita o curso completo (textContent: seguro, nunca lido como HTML)
    document.getElementById('descricao-publico').textContent =
        'Qualquer aluno matriculado em ' + quiz.cursoNome + ' poderá visualizar e responder este quiz.';

    document.getElementById('resumo-titulo').textContent = quiz.titulo;
    document.getElementById('resumo-curso-disciplina').textContent = quiz.cursoNome + ' · ' + quiz.disciplina;
    document.getElementById('resumo-perguntas').textContent = quiz.perguntas.length;

    modalPublicacao.showModal(); //abre como janela modal: prende o foco dentro dela e escurece o fundo
}

//qualquer forma de fechar (Cancelar, Esc, clique no fundo) devolve o foco ao botão que abriu a janela
modalPublicacao.addEventListener('close', function () {
    if (!document.getElementById('wizard-confirmacao').hidden) {
        return; //quiz já publicado: o foco fica na tela de confirmação
    }
    btnContinuar3.focus();
});

document.getElementById('btn-cancelar-publicacao').addEventListener('click', function () {
    modalPublicacao.close();
});

//clicar no fundo escuro (fora da janela) também fecha
modalPublicacao.addEventListener('click', function (evento) {
    if (evento.target === modalPublicacao) {
        modalPublicacao.close();
    }
});

document.getElementById('btn-confirmar-publicacao').addEventListener('click', async function () {
    const botao = this;
    quiz.visibilidade = document.querySelector('input[name="visibilidade"]:checked').value;

    bloquearBotao(botao, true); //evita publicar duas vezes com clique duplo
    const resposta = await chamarApi('salvar-quiz.php', montarObjetoDoQuiz('publicar'));
    bloquearBotao(botao, false);
    modalPublicacao.close();
    if (!resposta.sucesso) {
        mostrarErroDeEnvio(resposta); //o servidor revalida tudo: o quiz NÃO foi publicado
        return;
    }
    quizEmEdicaoId = resposta.dados.quiz_id;
    mostrarConfirmacao(); //só mostra "publicado com sucesso" depois que o servidor confirmou
});

//TELA DE CONFIRMAÇÃO

const confirmacao = document.getElementById('wizard-confirmacao');

//esconde o assistente e mostra a confirmação
function mostrarConfirmacao() {
    for (let i = 0; i < secoesEtapa.length; i++) {
        secoesEtapa[i].hidden = true; //esconde as três etapas
        itensEtapa[i].classList.remove('etapa-atual');
        itensEtapa[i].classList.add('etapa-concluida'); //as três etapas aparecem como concluídas
        itensEtapa[i].querySelector('.etapa-numero').textContent = '✓'; //as três mostram ✓
        itensEtapa[i].removeAttribute('aria-current');
    }
    document.querySelector('.wizard-cancelar').hidden = true; //não faz mais sentido "cancelar"

    //título, frase e cartão-resumo (textContent: tudo seguro, nunca lido como HTML)
    const publico = (quiz.visibilidade === 'publico');
    document.getElementById('confirmacao-titulo').textContent = quiz.titulo;
    document.getElementById('confirmacao-texto').textContent = publico
        ? 'Os alunos já podem responder este quiz'
        : 'Apenas os alunos que você convidar poderão responder este quiz';
    document.getElementById('confirmacao-curso').textContent = quiz.cursoNome;
    document.getElementById('confirmacao-disciplina').textContent = quiz.disciplina;
    document.getElementById('confirmacao-perguntas').textContent = quiz.perguntas.length;

    const pill = document.getElementById('confirmacao-visibilidade');
    pill.textContent = publico ? 'Público' : 'Privado';
    pill.classList.toggle('pill-privado', !publico); //Privado ganha a cor neutra

    confirmacao.hidden = false;
    const titulo = confirmacao.querySelector('h1');
    titulo.setAttribute('tabindex', '-1');
    titulo.focus(); //o leitor de tela anuncia o resultado
    window.scrollTo(0, 0);
}

//CARREGAR DISCIPLINAS E, SE FOR EDIÇÃO, PREENCHER O ASSISTENTE

//procura uma disciplina pelo id nas listas já carregadas. devolve { curso, disciplina } ou null
function acharDisciplinaPorId(id) {
    for (const curso in disciplinasPorCurso) {
        for (let i = 0; i < disciplinasPorCurso[curso].length; i++) {
            if (disciplinasPorCurso[curso][i].id === id) {
                return { curso: curso, disciplina: disciplinasPorCurso[curso][i] };
            }
        }
    }
    return null;
}

//preenche o assistente com um quiz que já existe (vem do PHP em document.body.dataset.edicao) e vai direto para as perguntas
function preencherParaEdicao(d) {
    const achada = acharDisciplinaPorId(d.disciplina_id);
    if (achada === null) { //a disciplina do quiz não está na lista: deixa o professor escolher de novo
        erroEtapa1.textContent = 'Confirme o curso e a disciplina deste quiz.';
        erroEtapa1.hidden = false;
        return;
    }

    //etapa 1: curso e disciplina
    for (let i = 0; i < radiosCurso.length; i++) {
        if (radiosCurso[i].value === achada.curso) {
            radiosCurso[i].checked = true;
            quiz.curso = achada.curso;
            quiz.cursoNome = radiosCurso[i].parentNode.textContent.trim();
        }
    }
    mostrarDisciplinas(achada.curso);
    const radiosDisc = listaDisciplinas.querySelectorAll('input[type="radio"]');
    for (let i = 0; i < radiosDisc.length; i++) {
        if (radiosDisc[i].value === achada.disciplina.nome) {
            radiosDisc[i].checked = true;
        }
    }
    quiz.disciplina = achada.disciplina.nome;
    quiz.disciplinaId = achada.disciplina.id;

    //etapa 2: título, descrição e dificuldade
    quiz.titulo = d.titulo;
    quiz.descricao = d.descricao || '';
    campoTitulo.value = quiz.titulo;
    campoDescricao.value = quiz.descricao;
    for (let i = 0; i < radiosDificuldade.length; i++) {
        if (radiosDificuldade[i].value === d.dificuldade) {
            radiosDificuldade[i].checked = true;
            quiz.dificuldade = d.dificuldade;
        }
    }

    //publicação: mantém o que já estava salvo
    quiz.visibilidade = d.visibilidade;
    const radiosVisibilidade = document.querySelectorAll('input[name="visibilidade"]');
    for (let i = 0; i < radiosVisibilidade.length; i++) {
        radiosVisibilidade[i].checked = (radiosVisibilidade[i].value === d.visibilidade);
    }
    quiz.tempoLimiteSegundos = d.tempo_limite_segundos;
    quiz.permitirRepeticao = d.permitir_repeticao;

    //etapa 3: perguntas (o formato do servidor vira o formato que o assistente já usa)
    quiz.perguntas = [];
    for (let i = 0; i < d.questoes.length; i++) {
        const alternativas = [];
        let correta = 0;
        for (let k = 0; k < d.questoes[i].alternativas.length; k++) {
            alternativas.push(d.questoes[i].alternativas[k].texto);
            if (d.questoes[i].alternativas[k].correta) {
                correta = k;
            }
        }
        quiz.perguntas.push({ enunciado: d.questoes[i].enunciado, alternativas: alternativas, correta: correta });
    }
    renderizarPerguntas();

    quizEmEdicaoId = d.quiz_id; //salvar passa a atualizar este quiz, sem criar outro
    irParaEtapa(3);
}

//busca as disciplinas no servidor e distribui por curso. se a página foi aberta com ?editar=ID, preenche o assistente em seguida
async function carregarDisciplinas() {
    const resposta = await chamarApi('disciplinas.php', {});
    if (!resposta.sucesso) {
        erroEtapa1.textContent = 'Não foi possível carregar as disciplinas. ' + textoDoErro(resposta);
        erroEtapa1.hidden = false;
        return;
    }
    const lista = resposta.dados.disciplinas;
    for (let i = 0; i < lista.length; i++) {
        if (disciplinasPorCurso[lista[i].curso] === undefined) {
            disciplinasPorCurso[lista[i].curso] = []; //curso novo no banco que o HTML ainda não tem
        }
        disciplinasPorCurso[lista[i].curso].push({ id: lista[i].id, nome: lista[i].nome });
    }
    disciplinasCarregadas = true;
    if (quiz.curso !== '' && quiz.disciplina === '') { //o professor já escolheu o curso enquanto a lista carregava: redesenha
        mostrarDisciplinas(quiz.curso);
    }

    const textoEdicao = document.body.dataset.edicao; //só existe quando a URL tem ?editar=ID
    if (textoEdicao) {
        preencherParaEdicao(JSON.parse(textoEdicao));
    }
}
carregarDisciplinas();

