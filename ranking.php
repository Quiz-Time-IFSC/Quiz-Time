<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ranking - QuizTime IFSC</title>

    <link rel="stylesheet" href="assets/css/global.css"> <!--tokens e componentes compartilhados-->
    <link rel="stylesheet" href="assets/css/ranking.css"> <!--estilos específicos dessa tela-->
</head>
<body>
    <header class="runner-header"> <!--cabeçalho compartilhado (regras no global.css)-->
        <div class="runner-logo">
            <span class="app-logo-mark">Q</span>
            <span class="app-logo-text">QuizTime IFSC</span>
        </div>
        <span class="avatar-usuario" role="img" aria-label="Rafael Agra">RF</span>
    </header>

    <main class="ranking"> <!--coluna central que guarda todo o conteúdo da tela-->
         <a class="ranking-voltar" href="resultado.php">&larr; Voltar para o resultado</a> <!--volta para a tela anterior-->
         <p class="selo-curso">Informática para Internet (CTII)</p> <!--curso, em destaque escuro-->
         <h1>Ranking &mdash; Estruturas Condicionais e Laços</h1> <!--título com o nome do quiz. vai vir do backend -->
         <p class="text-muted">Classificação geral dos alunos que já responderam este quiz</p> <!--legenda-->

         <section class="ranking-destaque" aria-label="Sua posição no ranking"> <!--faixa azul com a posição do aluno logado-->
            <span class="ranking-destaque-pos">12º</span> <!--posição do aluno. vai vir do backend (posicao_ranking)-->
            <span class="avatar avatar-voce" aria-hidden="true">RF</span> <!--círculo com as iniciais. decorativo, o leitor de tela ignora-->
            <span class="ranking-destaque-nome">Rafael A. <span class="tag">Você</span></span> <!--nome do aluno e etiqueta "Você"-->
            <span class="ranking-destaque-acertos">8 acertos</span> <!--quantidade de acertos-->
            <strong class="ranking-destaque-pct">80%</strong> <!--percentual de acerto-->
        </section>

        <p class="text-muted ranking-resumo">12ª posição entre 27 participantes. A turma tem 30 alunos.</p>

        <table class="ranking-tabela" aria-label="Classificação dos alunos"> <!--tabela do ranking. o aria-label da um nome para o leitor de tela-->
            <tr> <!--linha de títulos-->
                <th scope="col">Pos.</th>
                <th scope="col">Aluno</th>
                <th scope="col" class="col-num">Acertos</th> <!--col-num alinha os números a direita-->
                <th scope="col" class="col-num">%</th>
            </tr>
            <tr> <!--1 lugar-->
                <td><span class="medalha medalha-ouro">1º</span></td> <!--1º lugar: círculo dourado-->
                <td><span class="avatar" aria-hidden="true">AS</span>Ana S.</td> <!--avatar decorativo + nome-->
                <td class="col-num">10</td>
                <td class="col-num">100%</td>
            </tr>
            <tr><!--2 lugar-->
                <td><span class="medalha medalha-prata">2º</span></td> <!--2º lugar: círculo prateado-->
                <td><span class="avatar" aria-hidden="true">BL</span>Bruno L.</td>
                <td class="col-num">9</td>
                <td class="col-num">90%</td>
            </tr>
            <tr><!--3 lugar-->
                <td><span class="medalha medalha-bronze">3º</span></td> <!--3º lugar: círculo bronze-->
                <td><span class="avatar" aria-hidden="true">CD</span>Carla D.</td>
                <td class="col-num">9</td>
                <td class="col-num">90%</td>
            </tr>
            <tr>
                <td>4º</td> <!--4 lugar em diante: posição em texto, sem medalha-->
                <td><span class="avatar" aria-hidden="true">DM</span>Diego M.</td>
                <td class="col-num">9</td>
                <td class="col-num">90%</td>
            </tr>
            <tr>
                <td>5º</td>
                <td><span class="avatar" aria-hidden="true">EP</span>Elisa P.</td>
                <td class="col-num">9</td>
                <td class="col-num">90%</td>
            </tr>
            <tr>
                <td>6º</td>
                <td><span class="avatar" aria-hidden="true">FR</span>Fábio R.</td>
                <td class="col-num">8</td>
                <td class="col-num">80%</td>
            </tr>
            <tr>
                <td>7º</td>
                <td><span class="avatar" aria-hidden="true">GT</span>Gabi T.</td>
                <td class="col-num">8</td>
                <td class="col-num">80%</td>
            </tr>
            <tr>
                <td>8º</td>
                <td><span class="avatar" aria-hidden="true">HN</span>Hugo N.</td>
                <td class="col-num">8</td>
                <td class="col-num">80%</td>
            </tr>
            <tr>
                <td>9º</td>
                <td><span class="avatar" aria-hidden="true">IC</span>Iara C.</td>
                <td class="col-num">8</td>
                <td class="col-num">80%</td>
            </tr>
            <tr>
                <td>10º</td>
                <td><span class="avatar" aria-hidden="true">JV</span>João V.</td>
                <td class="col-num">8</td>
                <td class="col-num">80%</td>
            </tr>
            <tr class="linha-separador" aria-hidden="true"> <!--indica que existem posições entre o 10º e o aluno. aria-hidden: o leitor de tela ignora, porque a posição de cada linha já é lida-->
                <td colspan="4">&hellip;</td> <!--colspan="4": a célula ocupa as 4 colunas. &hellip; é o caractere de reticências-->
            </tr>
            <tr class="linha-voce"> <!--linha do aluno logado: recebe destaque azul-->
                <td>12º</td>
                <td><span class="avatar avatar-voce" aria-hidden="true">RF</span>Rafael A. <span class="tag">Você</span></td>
                <td class="col-num">8</td>
                <td class="col-num">80%</td>
            </tr>
        </table>
    </main>
</body>
</html>