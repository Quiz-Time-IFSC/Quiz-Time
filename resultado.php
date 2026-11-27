<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultado - QuizTime IFSC</title>

    <link rel="stylesheet" href="assets/css/global.css"> <!--tokens e componentes compartilhados-->
    <link rel="stylesheet" href="assets/css/resultado.css"> <!--estilos específicos dessa tela-->
</head>
<body>
    <header class="runner-header">
        <div class="runner-logo">
            <span class="app-logo-mark">Q</span>
            <span class="app-logo-text">QuizTime IFSC</span>
        </div>
        <span class="avatar-usuario" role="img" aria-label="Rafael Agra">RF</span>
    </header>

    <main class="resultado"> <!--coluna central que guarda todo o conteúdo da tela-->
        <p class="selo-curso">Informática para Internet (CTII)</p> <!--curso, em destaque escuro-->
        <div class="resultado-icone" aria-hidden="true">✓</div> <!--círculo verde decorativo. O leitor da tela ignora-->
        <h1>Quiz concluído!</h1> <!--título da tela-->
        <p class="text-muted">Estruturas Condicionais e Laços</p> <!--nome do quiz. virá do backend-->
        <section class="card-resultado"> <!--card branco que reúne a nota do aluno-->
            <div class="grafico-percentual" style="--percentual: 80%;" role="img" aria-label="Percentual de acerto: 80%"> <!--anel: quanto fica verde vem do style (o backend troca o 80)-->
                <div class="grafico-miolo"> <!--circulo branco no centro: esconde o meio e deixa só o anel-->
                    <span class="percentual-numero">80%</span> <!--número grande dentro do anel-->
                </div>
            </div>
            <div class="placar"> <!--acertos e erros lado a lado-->
                <div class="placar-item"> <!--bloco dos acertos-->
                    <strong class="placar-acertos">8</strong> <!--número de acertos, em verde-->
                    <span class="text-muted">Acertos</span> <!--legenda-->
                </div>
                <div class="placar-item"> <!--bloco dos erros-->
                    <strong class="placar-erros">2</strong> <!--número de erros, em vermelho-->
                    <span class="text-muted">Erros</span> <!--legenda--> 
                </div>
            </div>
            <p class="posicao-ranking"><span aria-hidden="true">🏆</span> Sua posição no ranking: 12º de 27 alunos</p> <!--vem do backend-->
        </section>
        <nav class="resultado-acoes" aria-label="Próximos passos"> <!--botões de navegação abaixo do card-->
            <a class="btn btn-primary" href="ranking.php?id=12">Ver ranking completo</a> <!--ação principal, em azul. o id do quiz vai vir do backend-->
            <a class="btn btn-outline" href="#gabarito">Ver gabarito detalhado</a> <!--leva à seção do gabarito, nessa mesma página-->
            <a class="btn btn-outline" href="dashboard.php">Voltar ao dashboard</a> <!--volta à lista de quizzes-->
        </nav>

        <section id="gabarito" class="gabarito"> <!--o id é o destino do botão "ver gabarito detalhado" (href="#gabarito")-->
            <h2>Gabarito detalhado</h2> <!--título da seção-->

            <div class="card-resultado gabarito-questao"> <!--um card por questão, reaproveitando o card da nota-->
                <p class="text-muted">Questão 1 de 3</p> <!--posição da questão-->
                <h3>Qual estrutura de repetição é mais indicada quando não se sabe previamente quantas vezes o laço será executado, mas existe uma condição de parada?</h3> <!--enunciado. vai vir do backend-->

                <div class="gabarito-item incorreta"> <!--alternativa que o aluno marcou e estava errada-->
                    for 
                    <span class="gabarito-selo">Sua resposta</span> <!--texto que acompanha a cor, para não depender só dela-->
                </div>
                <div class="gabarito-item"> <!--alternativa comum: sem destaque-->
                    switch / case
                </div>
                <div class="gabarito-item correta"> <!--alternativa correta-->
                    while 
                    <span class="gabarito-selo">Resposta correta</span>
                </div> 
                <div class="gabarito-item"> <!--alternativa comum: sem destaque-->
                    if / else 
                </div>
            </div>
            <div class="card-resultado gabarito-questao"> <!--questão 2: o aluno acertou-->
                <p class="text-muted">Questão 2 de 3</p> <!--posição da questão-->
                <h3>Qual estrutura é mais indicada para escolher entre vários valores fixos de uma mesma variável?</h3> <!--enunciado. vai vir do backend-->

                <div class="gabarito-item">for</div> <!--alternativa comum: sem destaque-->
                <div class="gabarito-item">while</div> 
                <div class="gabarito-item">do / while</div>
                <div class="gabarito-item correta"> <!--alternativa correta e também marcada pelo aluno-->
                    switch / case 
                    <span class="gabarito-selo"> Sua resposta - correta</span> <!--quando o aluno acerta, o selo mostra as duas informações-->
                </div>
            </div>

            <div class="card-resultado gabarito-questao"> <!--questão 3: o aluno não respondeu-->
                <p class="text-muted">Questão 3 de 3</p> <!--posição da questão-->
                <h3>Qual laço executa o bloco de código pelo menos uma vez, antes de testar a condição?</h3> <!--enunciado. vai vir do backend-->
                <p class="text-muted">Você não respondeu essa questão.</p> <!--aviso para questão em branco: não há alternativa vermelha-->

                <div class="gabarito-item">for</div>
                <div class="gabarito-item">while</div>
                <div class="gabarito-item correta"> <!--alternativa correta-->
                    do / while 
                    <span class="gabarito-selo">Resposta correta</span>
                </div>
                <div class="gabarito-item">switch / case</div>
            </div>
        </section>
    </main>
</body>
</html>
