Atividade 01 - 

1. Qual é o Content-Type da rota /sobre ? E da /contato ? Por que são iguais, se uma devolve texto e a outra uma view?

    ❯ curl -i http://127.0.0.1:8000/sobre
        HTTP/1.1 200 OK
        Host: 127.0.0.1:8000
        Connection: close
        X-Powered-By: PHP/8.5.13
        Content-Type: text/html; charset=utf-8
        Cache-Control: no-cache, private
        Date: Sat, 28 Nov 2026 23:31:22 GMT

    ❯ curl -i http://127.0.0.1:8000/contato
        HTTP/1.1 200 OK
        Host: 127.0.0.1:8000
        Connection: close
        X-Powered-By: PHP/8.5.13
        Content-Type: text/html; charset=utf-8
        Cache-Control: no-cache, private
        Date: Sat, 28 Nov 2026 23:32:02 GMT

    Content-Type de /sobre e /contato: Ambos retornam text/html; charset=UTF-8 (ou text/html; charset=utf-8). São iguais porque, por padrão, quando uma rota no Laravel devolve uma string simples ou uma view renderizada, o framework encapsula a resposta em um objeto Response com cabeçalho padrão text/html.

2. Na saída do route:list , o que significa cada coluna?

  GET|HEAD  / .............................................................................................................................. routes/web.php:5
  GET|HEAD  contato ....................................................................................................................... routes/web.php:13
  GET|HEAD  sobre .......................................................................................................................... routes/web.php:9
  GET|HEAD  storage/{path} ............................. storage.local › vendor/laravel/framework/src/Illuminate/Filesystem/FilesystemServiceProvider.php:111
  PUT       storage/{path} ...................... storage.local.upload › vendor/laravel/framework/src/Illuminate/Filesystem/FilesystemServiceProvider.php:119
  GET|HEAD  up .......................................................................................................... Illuminate\Foundation › HealthCheck

    1ª coluna (Verbo HTTP): métodos aceitos pela rota (GET|HEAD, POST, etc.).

    2ª coluna (URI): caminho da URL registrado (/sobre, /contato).

    3ª coluna (Nome / Ação): nome da rota (se houver) seguido da ação executada (Closure para funções anônimas ou Controller@metodo).

Atividade 02 -

1. Por que /produtos/abc devolve 404? Qual trecho do código causa isso?

    ❯ curl -i http://127.0.0.1:8000/servicos/abc
        HTTP/1.1 404 Not Found
        Host: 127.0.0.1:8000
        Connection: close
        X-Powered-By: PHP/8.5.13
        Cache-Control: no-cache, private
        date: Sat, 28 Nov 2026 23:40:45 GMT
        Content-Type: text/html; charset=utf-8

    Porque o encadeamento ->whereNumber('id') restringe o parâmetro {id} a apenas dígitos numéricos ([0-9]+). Como abc não casa com essa expressão, o roteador ignora a rota e não encontra nenhuma outra correspondente, retornando 404 Not Found.

2. O que o ? em {nome?} muda? O que acontece se você tirar o = 'visitante' e acessar /saudacao ?

    O ? torna o segmento da URL opcional. Se você remover = 'visitante' da assinatura da função e acessar /saudacao, o PHP lança um erro ArgumentCountError (HTTP 500), pois a função exige um argumento que não foi fornecido pela rota.

Atividade 03 - 

1. Na saída de /inicio , qual é o status e qual cabeçalho diz para onde ir? Onde vimos isso na Aula 01?

    ❯ curl -i http://127.0.0.1:8000/inicio
        HTTP/1.1 302 Found
        Host: 127.0.0.1:8000
        Connection: close
        X-Powered-By: PHP/8.5.13
        Cache-Control: no-cache, private
        Date: Sat, 28 Nov 2026 23:46:58 GMT
        Location: /
        Content-Type: text/html; charset=utf-8

    O status é 302 Found (redirecionamento temporário) e o cabeçalho que indica o destino é Location: [http://127.0.0.1:8000](http://127.0.0.1:8000). Isso corresponde ao mecanismo de redirecionamento HTTP estudado na Aula 01.

2. Por que o link continuou funcionando depois que a URL mudou?

    Porque o helper route('sobre') resolve a URL dinamicamente a partir do nome da rota, e não do caminho fixo escrito no HTML.

Atividade 04 -

GET em /sobre (ou /quem-somos)  200 OK   Requisição bem-sucedida; o servidor encontrou a rota e devolveu o conteúdo.

GET em /inicio	302 Found	Redirecionamento temporário para a URL indicada no cabeçalho Location.

GET em /servicos/abc	404 Not Found	Recurso não encontrado; abc não atendeu whereNumber('id') e caiu no fallback.

GET em /mensagem	405 Method Not Allowed	A rota existe, mas não aceita o verbo GET (apenas POST).

POST em /mensagem pelo curl	419 Page Expired	A requisição POST foi bloqueada por falta de um token CSRF válido.

1. O POST pelo curl devolveu 419. Que proteção é essa? Qual cookie da atividade 02 da aula anterior tem relação com ela? 

    É a proteção CSRF (Cross-Site Request Forgery), que impede que sites maliciosos enviem formulários em nome do usuário autenticado. Ela se relaciona ao cookie XSRF-TOKEN (e à sessão laravel_session).

2. Como um formulário da sua própria página consegue passar por essa proteção? (Você vai fazer isso na atividade 09.)

    ```
    Incluindo a diretiva @csrf dentro do <form>, que gera um <input type="hidden" name="_token" value="..."> validado pelo Laravel ao receber o POST.
    ```

Atividade 05 -

1. O HTML que o navegador recebeu ( Ctrl+U ) tem @extends ou @yield ? Por quê? Quem transformou o Blade em HTML?

    Não. O navegador recebe apenas HTML puro. Quem transforma as diretivas Blade em código PHP e depois em HTML é o motor de templates Blade no lado do servidor (gerando arquivos compilados em storage/framework/views).

2. Por que o CSS fica em public/css , e não em resources/views ? (Lembre do papel da pasta public/ .)

    Porque public/ é a única pasta exposta diretamente pelo servidor web (Document Root). Arquivos em resources/views são protegidos e não podem ser acessados diretamente pelo navegador.

3. O que acontece se você esquecer o @endsection ? Teste, copie o erro e corrija.

Me foi retornado o seguinte erro:
    ParseError / syntax error, unexpected end of file

Atividade 06 - 

1. Qual a diferença entre {{ }} e {!! !!} ? Qual função da Aula 02 o {{ }} usa por baixo?

    escapa caracteres especiais HTML antes de imprimir, prevenindo ataques XSS; internamente o Laravel usa e(), que chama htmlspecialchars() do PHP. Já {!! !!} imprime o conteúdo bruto sem escapar, permitindo que tags e <script> sejam executados pelo navegador.

2. Por que usar @forelse em vez de @foreach com um @if separado?

    Porque combina o laço (@foreach) e o tratamento de lista vazia (@empty) em uma única estrutura mais limpa e legível, dispensando envolver o loop em um @if (count($lista) > 0) separado.

Atividade 07 - 

1. O que mudou na coluna de ação do route:list ?

        GET|HEAD  / .............................................................................................................. inicio › PaginaController@inicio
        GET|HEAD  contato ...................................................................................................... contato › PaginaController@contato
        POST      mensagem ...................................................................................................................... routes/web.php:11
        GET|HEAD  saudacao/{nome?} .............................................................................................................. routes/web.php:23
        GET|HEAD  servicos ..................................................................................................... servicos.index › routes/web.php:27
        GET|HEAD  servicos/{id} ................................................................................................................. routes/web.php:19
        GET|HEAD  sobre ............................................................................................................ sobre › PaginaController@sobre
        GET|HEAD  storage/{path} ............................. storage.local › vendor/laravel/framework/src/Illuminate/Filesystem/FilesystemServiceProvider.php:111
        PUT       storage/{path} ...................... storage.local.upload › vendor/laravel/framework/src/Illuminate/Filesystem/FilesystemServiceProvider.php:119
        GET|HEAD  up .......................................................................................................... Illuminate\Foundation › HealthCheck
        GET|HEAD  {fallbackPlaceholder} ......................................................................................................... routes/web.php:15

    Antes aparecia Closure (função anônima); agora aparece o nome completo do controller e do método (PaginaController@inicio, PaginaController@sobre, PaginaController@contato).

2. Qual é o namespace do PaginaController ? Por que ele bate com a pasta onde o arquivo está? (Lembre do PSR-4.)

    O namespace é App\Http\Controllers. Pelo padrão PSR-4 configurado no composer.json ("App\\": "app/"), o autoloader traduz o namespace diretamente para o caminho de diretórios app/Http/Controllers/PaginaController.php.

3. O que acontece se você errar o nome do método na rota (por exemplo, 'sobr' )? Teste, copie o erro e corrija.

    Me retorna esse erro:
        BadMethodCallException: Method App\Http\Controllers\PaginaController::sobr does not exist.

Atividade 08 - 

1. Na listagem, o mesmo método dá resultados diferentes para cada item. Que conceito da Aula 03 é esse?
    Polimorfismo (com sobrescrita de método): Revisao, TrocaOleo e Funilaria implementam calcularValor() cada uma com sua própria fórmula.   

2. O que o abort(404) faz? Qual status aparece no curl.exe -i de /produtos/99 ?
    Interrompe imediatamente a execução do controller lançando uma exceção HTTP 404. No curl.exe -i de /servicos/99, o status devolvido é 404 Not Found.

3. Quem chama o seu controller? Descreva o caminho desde a URL até a view.

    O navegador envia a requisição → public/index.php inicia o Laravel → o roteador consulta routes/web.php → o container do Laravel instancia ServicoController e chama o método (index ou show) → o controller monta os objetos de app/Domain e retorna view(...) → o Blade compila a view em HTML e devolve a resposta HTTP.

Atividade 09 -

1. Quando a validação falha, por que os campos continuam preenchidos? Quem faz isso?

    Quando $request->validate() falha, o Laravel grava os valores digitados na sessão temporária (flash data) e redireciona de volta; o helper old('campo') recupera esses valores nos inputs.

2. Por que o store redireciona em vez de mostrar uma view diretamente? (Pense no que acontece se o usuário apertar F5.)

    Padrão Post/Redirect/Get (PRG): se retornasse uma view direto no POST, apertar F5 reenviaria o formulário e duplicaria o cadastro.

3. Os itens cadastrados continuam lá depois que você fecha o navegador? Por quê? O que vai resolver isso nas próximas aulas?

    Não (ou expiram ao encerrar a sessão), porque estão guardados apenas na sessão temporária, não em persistência definitiva. Nas próximas aulas isso será resolvido com banco de dados (Eloquent ORM / migrations).

Atividade 10 - 

index	GET	/ordens	ordens.index	Listar todas as ordens de serviço

create	GET	/ordens/create	ordens.create	Exibir o formulário de criação de ordem

store	POST	/ordens	ordens.store	Validar e salvar uma nova ordem

show	GET	/ordens/{orden}	ordens.show	Exibir os detalhes de uma ordem específica

edit	GET	/ordens/{orden}/edit	ordens.edit	Exibir o formulário de edição de uma ordem

update	PUT|PATCH	/ordens/{orden}	ordens.update	Atualizar os dados de uma ordem existente

destroy	DELETE	/ordens/{orden}	ordens.destroy	Excluir uma ordem existente

1. HTML só envia formulários com GET ou POST. Como o Laravel sabe que o botão de excluir é um DELETE?
    ```
    Por meio de Method Spoofing: a diretiva @method('DELETE') cria um campo oculto <input type="hidden" name="_method" value="DELETE"> dentro do formulário POST, que o Laravel intercepta e trata como requisição DELETE.
    ```

2. Qual status o curl.exe -X DELETE devolveu? Por quê?

    419 Page Expired, porque rotas que alteram estado (POST, PUT, PATCH, DELETE) em routes/web.php passam pelo middleware CSRF e exigem um token válido.

3. Compare: quantas linhas de rota você escreveu na atividade 09 para duas ações, e quantas aqui para sete? Que vantagem e que cuidado isso traz?

    Na Atividade 09 foram necessárias 2 linhas de rota para 2 ações (create e store), enquanto aqui 1 única linha (Route::resource) gerou 7 rotas padronizadas. A vantagem é produtividade e convenção REST consistente; o cuidado é que todas as 7 rotas ficam expostas automaticamente — se você não implementar edit e update, convém restringir com ->except(['edit', 'update']) ou tratar com abort(404).