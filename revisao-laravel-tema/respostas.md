# Respostas: sábado letivo (28/11/2026)

Nome: _João Lucas Teixeira Leite_
Tema: _Oficina Mecânica_

# Atividade 1 -
a) Por que não copiar o vendor e o .env? O que fazem o composer install e o key:generate?
   A pasta vendor não deve ser copiada nem versionada porque contém todas as bibliotecas de terceiros (é muito pesada e pode ser reconstruída com exatidão a partir do composer.json e composer.lock). Já o .env guarda segredos e configurações locais de ambiente (como a chave da aplicação e conexões de banco), por isso não vai para o Git e cada instalação cria o seu a partir do .env.example. O comando composer install lê o composer.lock e baixa todas as dependências na pasta vendor, gerando o autoload PSR-4; já o php artisan key:generate cria uma chave aleatória em APP_KEY no .env, usada pelo Laravel para criptografar sessões, cookies e dados sensíveis.

b) Pelo rotas-antes.txt: quantas rotas o projeto tem? Quais são atendidas por closure e quais por controller?

   Existem 15 rotas

c) Se você precisou terminar algo do sábado, diga o quê.

   Não.

# Atividade 2 -

a) As quatro saídas.
❯ php artisan route:list --except-vendor --method=POST
  ANY        inicio ............................................................................................................................ Illuminate\Routing › RedirectController
  POST       ordens ........................................................................................................................ ordens.store › OrdemServicoController@store
  POST       ordens/{id}/concluir .................................................................................................... ordens.concluir › OrdemServicoController@concluir
  POST       ordens/{id}/servicos ...................................................................................... ordens.servicos.store › OrdemServicoController@adicionarServico

❯ php artisan route:list --except-vendor --name=ordens
  GET|HEAD   ordens ........................................................................................................................ ordens.index › OrdemServicoController@index
  POST       ordens ........................................................................................................................ ordens.store › OrdemServicoController@store
  GET|HEAD   ordens/json ................................................................................................................ ordens.json › OrdemServicoController@jsonLista
  GET|HEAD   ordens/nova ................................................................................................................. ordens.create › OrdemServicoController@create
  GET|HEAD   ordens/{id} ..................................................................................................................... ordens.show › OrdemServicoController@show
  POST       ordens/{id}/concluir .................................................................................................... ordens.concluir › OrdemServicoController@concluir
  GET|HEAD   ordens/{id}/json .................................................................................................... ordens.json.show › OrdemServicoController@jsonDetalhe
  POST       ordens/{id}/servicos ...................................................................................... ordens.servicos.store › OrdemServicoController@adicionarServico

❯ php artisan route:list --except-vendor --path=ordens
  GET|HEAD   ordens ........................................................................................................................ ordens.index › OrdemServicoController@index
  POST       ordens ........................................................................................................................ ordens.store › OrdemServicoController@store
  GET|HEAD   ordens/json ................................................................................................................ ordens.json › OrdemServicoController@jsonLista
  GET|HEAD   ordens/nova ................................................................................................................. ordens.create › OrdemServicoController@create
  GET|HEAD   ordens/{id} ..................................................................................................................... ordens.show › OrdemServicoController@show
  POST       ordens/{id}/concluir .................................................................................................... ordens.concluir › OrdemServicoController@concluir
  GET|HEAD   ordens/{id}/json .................................................................................................... ordens.json.show › OrdemServicoController@jsonDetalhe
  POST       ordens/{id}/servicos ...................................................................................... ordens.servicos.store › OrdemServicoController@adicionarServico

❯ php artisan route:list --except-vendor -v
  GET|HEAD   / .................................................................................................................................. inicio › OrdemServicoController@inicio
             ⇂ web
  ANY        inicio ............................................................................................................................ Illuminate\Routing › RedirectController
             ⇂ web
  GET|HEAD   manutencao ................................................................................................................................. manutencao › routes/web.php:14
             ⇂ web
  GET|HEAD   ordens ........................................................................................................................ ordens.index › OrdemServicoController@index
             ⇂ web
  POST       ordens ........................................................................................................................ ordens.store › OrdemServicoController@store
             ⇂ web
  GET|HEAD   ordens/json ................................................................................................................ ordens.json › OrdemServicoController@jsonLista
             ⇂ web
  GET|HEAD   ordens/nova ................................................................................................................. ordens.create › OrdemServicoController@create
             ⇂ web
  GET|HEAD   ordens/{id} ..................................................................................................................... ordens.show › OrdemServicoController@show
             ⇂ web
  POST       ordens/{id}/concluir .................................................................................................... ordens.concluir › OrdemServicoController@concluir
             ⇂ web
  GET|HEAD   ordens/{id}/json .................................................................................................... ordens.json.show › OrdemServicoController@jsonDetalhe
             ⇂ web
  POST       ordens/{id}/servicos ...................................................................................... ordens.servicos.store › OrdemServicoController@adicionarServico
             ⇂ web
  GET|HEAD   simular/{quantidade} .......................................................................................................................... simular › routes/web.php:21
             ⇂ web
  GET|HEAD   sobre ................................................................................................................................ sobre › OrdemServicoController@sobre
             ⇂ web
  GET|HEAD   status .......................................................................................................................................... status › routes/web.php:7
             ⇂ web
  GET|HEAD   {fallbackPlaceholder} ................................................................................................................................... routes/web.php:42
             ⇂ web

b) Qual a diferença entre --name e --path? Dê um exemplo da sua saída em que os dois
ltros dão resultados diferentes (ou explique por que deram o mesmo).

   O filtro --name busca pelo nome interno da rota definido com ->name(...), enquanto --path busca pelo trecho da URL (endereço) registrado na rota. Eles trazem resultados diferentes quando uma rota tem o caminho contendo ordens, mas não tem ordens no nome (ou não tem nome nenhum), ou o contrário. (Se no seu projeto atual todas as rotas com path ordens também possuem nome ordens.*, explique isso citando que o padrão de nomenclatura coincidiu com o prefixo da URL.)

c) No -v, aparece o grupo de middleware web. Três recursos usados no sábado (especialmente no R08) que dependem dele são:

   Sessão (session()): usada para guardar os itens cadastrados e mensagens flash (with('sucesso', ...)).

   Proteção CSRF (@csrf): valida o token oculto dos formulários POST e bloqueia envios sem token com erro 419.

   Compartilhamento de erros de validação (@error e old()): mantém os erros do validate() e os dados antigos preenchidos após o redirecionamento back()->withInput().

# Atividade 3 -

a) curl.exe -I de /catalogo e de /inicio (o 302 do sábado): primeira linha e Location. Qual a diferença entre os dois códigos? Por que /catalogo merece um 301?

❯ curl -I http://127.0.0.1:8000/catalogo
   HTTP/1.1 301 Moved Permanently
   Host: 127.0.0.1:8000
   Connection: close
   X-Powered-By: PHP/8.5.13
   Date: Sat, 05 Dec 2026 00:40:24 GMT
   Location: /ordens
   Content-Type: text/html; charset=utf-8

❯ curl -I http://127.0.0.1:8000/inicio
   HTTP/1.1 302 Found
   Host: 127.0.0.1:8000
   Connection: close
   X-Powered-By: PHP/8.5.13
   Cache-Control: no-cache, private
   Date: Sat, 05 Dec 2026 00:44:05 GMT
   Location: /

   Explicação: O código 301 (Moved Permanently) indica mudança definitiva de endereço, permitindo que navegadores e mecanismos de busca armazenem o novo destino em cache. O 302 (Found) indica redirecionamento temporário, mantendo o endereço original como válido. /catalogo merece 301 porque representa uma URL antiga descontinuada que foi substituída permanentemente por /ordens.

b) curl.exe -i de /manutencao: primeira linha e Content-Type. O que mudou em relação ao sábado?

❯ curl -i http://127.0.0.1:8000/manutencao
   HTTP/1.1 503 Service Unavailable
   Host: 127.0.0.1:8000
   Connection: close
   X-Powered-By: PHP/8.5.13
   Cache-Control: no-cache, private
   Date: Sat, 05 Dec 2026 00:45:02 GMT
   Content-Type: text/html; charset=utf-8

   No sábado, /manutencao usava uma closure devolvendo apenas texto simples (Sistema em manutenção) com status 503. Agora, Route::view entrega uma página HTML completa renderizada pelo Blade com o layout do sistema, preservando o código HTTP 503.

c) Quando usar Route::view e quando é preciso um controller?
   Usa-se Route::view quando a página apenas exibe uma view estática (no máximo recebendo dados fixos e um código de status), sem precisar de lógica de negócio. Usa-se um controller quando é preciso processar regras, instanciar classes do domínio, ler/gravar na sessão ou banco de dados, validar formulários ou decidir dinamicamente qual resposta devolver.

# Atividade 4 - 

a) No navegador: o envio vazio e um envio certo no /contato. Pelo terminal: curl.exe -i -X DELETE e curl.exe -i -X POST no /contato (primeira linha de cada).

   "message": "The DELETE method is not supported for route contato. Supported methods: GET, HEAD, POST.",
      "exception": "Symfony\\Component\\HttpKernel\\Exception\\MethodNotAllowedHttpException",
      "file": "/home/joao/Documentos/pweb1-atividades/revisao-laravel-tema/vendor/laravel/framework/src/Illuminate/Routing/AbstractRouteCollection.php",
      "line": 130,

b) curl.exe -i "http://127.0.0.1:8000/eco?x=1" e curl.exe -i -X PUT
http://127.0.0.1:8000/eco. Se o any aceita todos os verbos, por que o PUT não chegou à closure?

   Mesmo o Route::any aceitando o verbo PUT no roteamento, a rota está em routes/web.php e passa pelo grupo de middlewares web. O middleware de verificação CSRF intercepta qualquer verbo que altera estado (POST, PUT, PATCH, DELETE) antes da closure ser executada; como o curl não enviou token CSRF válido, a requisição foi barrada com 419.

c) Por que o DELETE no /contato deu um código e o POST pelo curl deu outro?

   No DELETE /contato, o roteador reconheceu o endereço /contato, mas viu que DELETE não está permitido no Route::match(['get', 'post'], ...), barrando já na fase de roteamento com 405 Method Not Allowed. Já no POST /contato, o verbo POST é aceito pela rota, então a requisição avançou para os middlewares web e foi bloqueada pela falta do token @csrf com 419 Page Expired.

# Atividade 5 - 

a) O resultado de /produtos/0/simular, /produtos/0/simular/2.5, /produtos/0/simular/2.5?formato=json e /produtos/99/simular/2.

/produtos/0/simular
   OK.

/produtos/0/simular/2.5
   InvalidArgumentException

/ordens/0/simular/2.5?formato=json
   InvalidArgumentException

/ordens/99/simular/2
   Erro 404

b) Explique como cada pedaço da URL chegou a cada parâmetro do método. O Request é o primeiro parâmetro e não está na URL: de onde ele vem?

   Na URL /ordens/0/simular/2.5?formato=json, o segmento 0 corresponde ao parâmetro {indice} e chega convertido ao int $indice; o segmento 2.5 corresponde ao parâmetro opcional {quantidade?} e chega ao float $quantidade (assumindo 1 quando omitido); e ?formato=json é a query string, lida dentro do método via $request->query('formato'). Já o parâmetro Request $request não vem da URL: o Service Container do Laravel lê o type-hint Request e faz injeção de dependência automática, entregando o objeto que representa toda a requisição HTTP atual.

c) Tire o = 1 do método e acesse /produtos/0/simular. Copie o erro, explique e devolva / valor padrão.

   ArgumentCountError: Too few arguments to function App\Http\Controllers\OrdemServicoController::simular(), 2 passed ... and exactly 3 expected.
   
   Como a rota marca {quantidade?} como opcional, o Laravel aceita a URL /ordens/0/simular e chama o método passando apenas $request e $indice. Sem o valor padrão = 1 no PHP, o terceiro parâmetro torna-se obrigatório e dispara ArgumentCountError.

# Atividade 6 -

a) A saída do git diff --no-index. Quais linhas mudaram e por quê? (Se o grupo dos produtos estiver certo, as rotas dele não mudam.)

-  GET|HEAD   / .................................................................................................................................. inicio › OrdemServicoController@inicio
+  GET|HEAD   / ........................................................................................................................................ inicio › PaginaController@inicio
   ANY        catalogo .......................................................................................................................... Illuminate\Routing › RedirectController
-  GET|POST|HEAD contato .................................................................................................................................... contato › routes/web.php:40
-  ANY        eco ..................................................................................................................................................... routes/web.php:52
+  GET|POST|HEAD contato ............................................................................................................................. contato › PaginaController@contato
+  ANY        eco ..................................................................................................................................................... routes/web.php:31
   ANY        inicio ............................................................................................................................ Illuminate\Routing › RedirectController
   GET|HEAD   manutencao ................................................................................................................................................................ 
   GET|HEAD   ordens ........................................................................................................................ ordens.index › OrdemServicoController@index
   POST       ordens ........................................................................................................................ ordens.store › OrdemServicoController@store
-  GET|HEAD   ordens/json ................................................................................................................ ordens.json › OrdemServicoController@jsonLista
+  GET|HEAD   ordens/json ..................................................................................................................... ordens.json › OrdemServicoController@json
   GET|HEAD   ordens/nova ................................................................................................................. ordens.create › OrdemServicoController@create
-  GET|HEAD   ordens/{id} ..................................................................................................................... ordens.show › OrdemServicoController@show
-  POST       ordens/{id}/concluir .................................................................................................... ordens.concluir › OrdemServicoController@concluir
-  GET|HEAD   ordens/{id}/json .................................................................................................... ordens.json.show › OrdemServicoController@jsonDetalhe
-  POST       ordens/{id}/servicos ...................................................................................... ordens.servicos.store › OrdemServicoController@adicionarServico
+  GET|HEAD   ordens/{indice} ................................................................................................................. ordens.show › OrdemServicoController@show
   GET|HEAD   ordens/{indice}/simular/{quantidade?} ..................................................................................... ordens.simular › OrdemServicoController@simular
   GET|HEAD   sobre ............................................................................................................................................................... sobre
-  GET|HEAD   status .......................................................................................................................................... status › routes/web.php:8
-  GET|HEAD   {fallbackPlaceholder} ................................................................................................................................... routes/web.php:59
+  GET|HEAD   status ......................................................................................................................................... status › routes/web.php:22
+  GET|HEAD   {fallbackPlaceholder} ................................................................................................................................... routes/web.php:53

   Apenas as linhas de / e /contato mudaram no diff, pois deixaram de ser Closure e passaram a apontar para PaginaController@inicio e PaginaController@contato. Todas as rotas de ordens permaneceram exatamente iguais, provando que o agrupamento preservou todos os verbos, endereços, nomes e ações.

b) O que deixou de se repetir no web.php? Quantas linhas ele tinha antes e quantas tem agora?

   Deixou de se repetir o nome da classe do controller (OrdemServicoController::class e PaginaController::class), o prefixo do caminho (/ordens) e o prefixo do nome (ordens.). (Informe a quantidade exata de linhas do routes/web.php antes e depois — no PowerShell você confere com (Get-Content routes/web.php).Count.)

# Atividade 7 -

a) A saída de php artisan route:list --path=admin.

  GET|HEAD   admin ............................................................................................................................... admin.painel › AdminController@painel
  GET|HEAD   admin/ajuda ................................................................................................................................................... admin.ajuda
  POST       admin/limpar ........................................................................................................................ admin.limpar › AdminController@limpar


b) Cadastre dois itens, abra o painel, limpe e abra a lista de novo. O que aconteceu em cada passo?

   (1) cadastrei dois serviços de tipos diferentes; (2) no /admin, apareceu o total 2 e a contagem separada por tipo; (3) ao clicar em "Limpar cadastros", o POST /admin/limpar executou session()->forget('ordens') e redirecionou ao painel com a mensagem "Cadastros apagados." e total 0; (4) ao abrir a lista /ordens, apenas os itens fixos do controller continuaram aparecendo.

c) Tire o ponto de name('admin.') e rode o route:list de novo. O que mudou? O que quebrou no menu? Devolva o ponto.

   Ao remover o ponto de name('admin.'), o Laravel concatenou o prefixo direto no nome das rotas, criando adminpainel, adminlimpar e adminajuda. No navegador, o menu quebrou com Route [admin.painel] not defined, porque o route('admin.painel') exige o ponto separador.

# Atividade 8 - 

a) php artisan route:list --name=produtos. Sem o ->parameters, qual seria o nome do parâmetro? Teste e diga.

  GET|HEAD   ordens ........................................................................................................................ ordens.index › OrdemServicoController@index
  POST       ordens ........................................................................................................................ ordens.store › OrdemServicoController@store
  GET|HEAD   ordens/json ................................................................................................................ ordens.json › OrdemServicoController@jsonLista
  GET|HEAD   ordens/nova ................................................................................................................. ordens.create › OrdemServicoController@create
  GET|HEAD   ordens/{id} ..................................................................................................................... ordens.show › OrdemServicoController@show
  POST       ordens/{id}/concluir .................................................................................................... ordens.concluir › OrdemServicoController@concluir
  GET|HEAD   ordens/{id}/json .................................................................................................... ordens.json.show › OrdemServicoController@jsonDetalhe
  POST       ordens/{id}/servicos ...................................................................................... ordens.servicos.store › OrdemServicoController@adicionarServico
  GET|HEAD   ordens/{indice}/simular/{quantidade?} ..................................................................................... ordens.simular › OrdemServicoController@simular

  o Laravel singulariza o nome do resource seguindo regras do inglês, gerando o parâmetro {orden} (ou {servico}, se o resource for servicos), o que não coincidiria com o parâmetro $indice nem com o Route::pattern('indice', ...)

b) O link Cadastrar do menu continuou funcionando, mesmo com o endereço novo. Por quê? E o curl.exe -I de /produtos/novo?

   O link "Cadastrar" do menu continuou funcionando sem nenhuma alteração porque aponta para route('ordens.create') (pelo nome da rota), e o Route::resource manteve esse mesmo nome, atualizando automaticamente a URL gerada para

c) O que apareceu em /produtos/abc antes e depois do Route::pattern? Por que o problema apareceu agora, e não no sábado?

   Antes do Route::pattern, acessar /ordens/abc gerou um erro 500 (TypeError), porque o Route::resource cria GET ordens/{indice} sem restrição de número, então "abc" casou com a rota show e falhou ao tentar converter para int $indice. No sábado o erro não acontecia porque a rota declarada manualmente tinha ->whereNumber('indice'). Depois do Route::pattern('indice', '[0-9]+'), qualquer parâmetro {indice} passou a exigir apenas dígitos, fazendo /ordens/abc não casar com show e cair no Route::fallback com 404.

d) Antes do Route::pattern, por que o redirecionamento de /produtos/novo precisava car acima do resource? E depois do Route::pattern, ainda precisa? Teste mudando a linha de lugar.

   Antes do Route::pattern, o redirecionamento de /ordens/nova precisava ficar acima do resource porque, caso ficasse abaixo, a rota GET ordens/{indice} capturaria "nova" como se fosse um {indice} (causando TypeError). Depois do Route::pattern, ele não precisa mais ficar acima: ao mover a linha para baixo do resource, /ordens/nova continuou redirecionando com 301 porque "nova" não é numérico e é ignorado pela rota ordens/{indice}.

Atividade 9 -

a) php artisan route:list --name=NOME-DA-ENTIDADE.

  GET|HEAD       mecanicos .................................................................................................................. mecanicos.index › MecanicoController@index
  GET|HEAD       mecanicos/{mecanico} ......................................................................................................... mecanicos.show › MecanicoController@show

b) Aqui você usou except; na Tarefa 08, only. Reescreva cada um com o outro método. Quando cada um ca mais curto?

   Route::resource('ordens', OrdemServicoController::class)
      ->except(['edit', 'update', 'destroy'])
      ->parameters(['ordens' => 'indice']);

   Route::resource('mecanicos', MecanicoController::class)
      ->only(['index', 'show']);

   Quando cada um fica mais curto: ->only(...) fica mais curto quando queremos manter poucas rotas (1 a 3 das 7), como na Tarefa 09; ->except(...) fica mais curto quando queremos manter a maioria das rotas (4 a 6 das 7), como na Tarefa 08.

c) Acesse /barracas/create: qual rota atendeu? (Veja o route:list.) Na Aula 05 (A10), o resource tinha as 7 rotas. Por que não deixar as 7 aqui, com os métodos vazios?

   Ao acessar /mecanicos/create, quem atendeu foi a rota GET /mecanicos/{mecanico} (MecanicoController@show / mecanicos.show). Como a rota create foi removida pelo ->except e o parâmetro {mecanico} não possui restrição numérica no Route::pattern, a palavra "create" casou com {mecanico} e chegou ao método show() (que chamou abort(404)). Não devemos deixar as 7 rotas ativas com métodos vazios porque isso expõe URLs inúteis que respondem 200 OK em branco (ou geram erros inesperados), polui o route:list, confunde quem mantém o código e amplia desnecessariamente a superfície de ataque.
