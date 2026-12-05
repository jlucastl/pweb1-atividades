# Respostas: sábado letivo (28/11/2026)

Nome: _João Lucas Teixeira Leite_
Tema: _Oficina Mecânica_

# Atividade 1 -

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