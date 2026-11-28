# Respostas: sábado letivo (28/11/2026)

Nome: _João Lucas Teixeira Leite_
Tema: _Oficina Mecânica_

## R02: Classes do domínio

### Saída do tinker
```
$s1 = new App\Domain\Oficina\TrocaOleo('Óleo 5W30 Sintético', 45.0);
$s1->calcularValor(4.5);
$s1->paraArray();

= [
    "nome" => "Óleo 5W30 Sintético",
    "tipo" => "troca de óleo (por litro)",
    "valor_base" => 45.0,
  ]

> $s2 = new App\Domain\Oficina\Revisao('Revisão Preventiva', 250.0);
$s2->calcularValor(2);

= 500.0

> $s3 = new App\Domain\Oficina\Funilaria('Reparo de Para-lama', 300.0);
$s3->calcularValor(2);

= 690.0

> new App\Domain\Oficina\Revisao('Revisão Inválida', 0);

   InvalidArgumentException  O valor base deve ser maior que zero.

exit
```

a) Saída colada acima.
b) Tabela de classes preenchida no README.md: **sim**
c) Por causa do padrão de autoload **PSR-4** usado pelo Composer no Laravel. No `composer.json`, o namespace `App\` é mapeado diretamente para a pasta `app/`. Quando o PHP precisa carregar `App\Domain\Oficina\TrocaOleo`, o autoloader converte o namespace no caminho de pastas e o nome da classe no nome do arquivo (`app/Domain/Oficina/TrocaOleo.php`). Se a pasta ou o nome do arquivo divergirem, o Laravel não encontra a classe e lança erro de classe não encontrada sem necessidade de `require` manual.

## R03: Rotas rápidas

### Saídas
```
❯ curl -i http://127.0.0.1:8000/status
   HTTP/1.1 200 OK
   Host: 127.0.0.1:8000
   Connection: close
   X-Powered-By: PHP/8.5.13
   Cache-Control: no-cache, private
   Date: Sat, 28 Nov 2026 18:32:29 GMT
   Content-Type: application/json

❯ curl -i http://127.0.0.1:8000/manutencao
   HTTP/1.1 503 Service Unavailable
   Host: 127.0.0.1:8000
   Connection: close
   X-Powered-By: PHP/8.5.13
   Cache-Control: no-cache, private
   Date: Sat, 28 Nov 2026 18:32:43 GMT
   Content-Type: text/plain; charset=UTF-8

❯ curl -i http://127.0.0.1:8000/inicio
   HTTP/1.1 302 Found
   Host: 127.0.0.1:8000
   Connection: close
   X-Powered-By: PHP/8.5.13
   Cache-Control: no-cache, private
   Date: Sat, 28 Nov 2026 18:32:54 GMT
   Location: /
   Content-Type: text/html; charset=utf-8


```

a) Content-Type do `/status`: `application/json` — Location do `/inicio`: `http://127.0.0.1:8000`
b) O status retornado é **404 Not Found**. A closure nem chegou a rodar porque a rota possui uma restrição de parâmetro com expressão regular (`->where('quantidade', '[0-9]+(\.[0-9]+)?')`) que aceita apenas números. Como `'abc'` não casa com esse padrão, o roteador do Laravel descarta a rota antes de executar a função e encaminha a requisição para o erro 404/fallback.
c) Em `/simular`, participou apenas o **Model** (representado pela classe de domínio `App\Domain\Oficina\TrocaOleo`), acionado diretamente pela closure na rota (`routes/web.php`), **sem Controller e sem View**. A classe do domínio corresponde à camada **Model**, pois concentra os dados e as regras de negócio/cálculo.

## R04: Layout, menu e página inicial

a) O Blade juntou três arquivos para montar a página inicial:
   1. `resources/views/layouts/app.blade.php` (layout base com `@yield` e `@include`);
   2. `resources/views/partials/menu.blade.php` (menu inserido via `@include('partials.menu')`);
   3. `resources/views/inicio.blade.php` (conteúdo específico que usa `@extends('layouts.app')` e `@section`).
b) Porque `route('inicio')` gera a URL dinamicamente a partir do **nome da rota** definido em `routes/web.php`, em vez de fixar um endereço rígido (`href="/"`). Se o endereço da rota mudar no futuro, todos os links do menu continuam funcionando sem precisar alterar as views.

## R05: A lista pelo controller

a) Isso acontece por causa do **polimorfismo**. Na lista, todos os itens são tratados como instâncias da classe mãe abstrata (`Servico`), que define a assinatura comum do método `calcularValor()`. Porém, em tempo de execução, cada objeto é de uma classe filha diferente (`TrocaOleo`, `Revisao`, `Funilaria`), e o PHP executa automaticamente a implementação específica de `calcularValor()` de cada filha — gerando resultados diferentes a partir da mesma chamada na view.
b) Caminho da requisição: `GET /servicos` *(ou `/ordens`, conforme seu `web.php`)* `-> rota (routes/web.php) -> Controller@index -> classes do domínio em App\Domain\Oficina -> view Blade (index.blade.php estendendo layouts/app.blade.php) -> resposta HTML 200`. A classe do domínio entra primeiro no controller (nos métodos `itens()`/`criar()`, ao instanciar os objetos fixos e da sessão) e depois na view, quando os métodos públicos dos objetos (`getNome()`, `tipo()`, `calcularValor()`) são chamados para renderizar os dados.

## R06: Detalhe, abort(404) e fallback

### Saídas
```
curl -i http://127.0.0.1:8000/ordens/99
   HTTP/1.1 404 Not Found
   Host: 127.0.0.1:8000
   Connection: close
   X-Powered-By: PHP/8.5.13
   Cache-Control: no-cache, private
   date: Sat, 28 Nov 2026 18:56:30 GMT
   Content-Type: text/html; charset=utf-8

curl -i http://127.0.0.1:8000/qualquer-coisa
   HTTP/1.1 404 Not Found
   Host: 127.0.0.1:8000
   Connection: close
   X-Powered-By: PHP/8.5.13
   Cache-Control: no-cache, private
   Date: Sat, 28 Nov 2026 18:57:23 GMT
   Content-Type: text/html; charset=utf-8

```

a) Em `/servicos/99`, a URL casou com a rota `show` e chegou ao **controller**, que verificou que o índice `99` não existia no array e chamou **`abort(404)`**, devolvendo a página 404 padrão do Laravel. Já em `/qualquer-coisa`, nenhuma rota cadastrada casou com a URL, então quem respondeu foi o **`Route::fallback`**, devolvendo a view personalizada `nao-encontrada` com o layout do sistema e status 404.
b) Saídas coladas acima.

## R07: JSON pelo controller

### Saídas
```
HTTP/1.1 200 OK
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.5.13
Cache-Control: no-cache, private
Date: Sat, 28 Nov 2026 18:59:12 GMT
Content-Type: application/json
```

a) Saída colada acima.
b) Sem o `paraArray()`, o JSON retorna uma lista de objetos vazios (`[{}, {}, {}]`). Isso acontece porque o `response()->json()` usa internamente o `json_encode()` do PHP, que só consegue ler e serializar atributos **`public`** (a menos que a classe implemente `JsonSerializable`). Como os atributos das classes do domínio são **`private`** (encapsulamento), eles ficam inacessíveis ao `json_encode()`, tornando necessário o método `paraArray()` para expor os dados como array associativo.

## R08: Formulário de cadastro

a) Testes:
1. Enviar vazio: O formulário voltou com mensagens de erro de validação do Laravel nos campos obrigatórios (ex.: campo nome e valor obrigatórios).
2. Preço `abc`: O formulário voltou mantendo os valores preenchidos (`old()`) e exibindo o erro de validação informando que o campo de valor deve ser numérico.
3. Preço `0`: O formulário voltou mantendo os dados digitados e exibindo a mensagem da exceção da classe de domínio: *"O valor base deve ser maior que zero."*
4. Cadastro certo: O formulário redirecionou para a listagem exibindo a mensagem de sucesso no topo e o novo serviço adicionado na lista.

b) No teste (3), quem recusou foi a **classe do domínio**, e não o `validate()`. A validação do Laravel só exigiu `required|numeric`, e `0` é um número válido para essa regra. Em seguida, o controller tentou instanciar o objeto dentro do bloco `try/catch` usando `criar($dados)`; o construtor da classe lançou `InvalidArgumentException('O valor base deve ser maior que zero.')`, o `catch` capturou a exceção e executou `return back()->withErrors([...])->withInput()`, gravando a mensagem na sessão para que a diretiva `@error` a exibisse no formulário.

c)
```
HTTP/1.1 419 unknown status
```
O status é **419** por causa da proteção contra **CSRF (Cross-Site Request Forgery)** ativada por padrão no middleware das rotas `web` do Laravel. Toda requisição `POST` precisa enviar um token CSRF válido (gerado por `@csrf` no formulário) vinculado ao cookie de sessão; como o `curl` enviou o `POST` sem token nem sessão válida, o Laravel bloqueou a requisição com código `419`.

d) *(Confira sua versão com `php artisan --version` e a chave `'serialization'` em `config/session.php` antes de finalizar.)* Porque a sessão do Laravel nas versões mais novas (a partir do Laravel 13, ou quando `'serialization'` está configurado como `'json'` em `config/session.php`) serializa os dados em **JSON** em vez de usar a serialização nativa de objetos do PHP (`serialize()`). Como as classes do domínio têm atributos `private`, salvar o objeto diretamente em JSON perderia seus dados privados (virando `{}`). Guardando apenas o array `$dados`, o controller consegue remontar o objeto íntegro a cada requisição chamando `criar($dados)`.

e) Aconteceram **2 requisições HTTP** (padrão *Post/Redirect/Get*):
   1. **Requisição 1 (`POST`):** ao clicar em Cadastrar, o navegador envia um `POST` com os campos do formulário e o token `@csrf` para o método `store()` do controller. O Laravel valida os dados, o `criar()` instancia o objeto da classe do domínio validando a regra de negócio, `session()->push()` salva o array `$dados` na sessão e o controller devolve uma resposta **`302 Found`** redirecionando para a rota da listagem com a mensagem flash de sucesso na sessão.
   2. **Requisição 2 (`GET`):** ao receber o `302` com o cabeçalho `Location`, o navegador faz automaticamente um `GET` para a rota da lista; o método `index()` combina os itens fixos com os arrays salvos na sessão (remontados em objetos), renderiza a view da lista com o layout exibindo a mensagem de sucesso e devolve **HTML `200 OK`**.

## R10: Testes finais e explicações

### route:list
```
  GET|HEAD   / ....................................................................................................... inicio › OrdemServicoController@inicio
  ANY        inicio ................................................................................................. Illuminate\Routing › RedirectController
  GET|HEAD   manutencao ...................................................................................................... manutencao › routes/web.php:14
  GET|HEAD   ordens ............................................................................................. ordens.index › OrdemServicoController@index
  POST       ordens ............................................................................................. ordens.store › OrdemServicoController@store
  GET|HEAD   ordens/json ..................................................................................... ordens.json › OrdemServicoController@jsonLista
  GET|HEAD   ordens/nova ...................................................................................... ordens.create › OrdemServicoController@create
  GET|HEAD   ordens/{id} .......................................................................................... ordens.show › OrdemServicoController@show
  POST       ordens/{id}/concluir ......................................................................... ordens.concluir › OrdemServicoController@concluir
  GET|HEAD   ordens/{id}/json ......................................................................... ordens.json.show › OrdemServicoController@jsonDetalhe
  POST       ordens/{id}/servicos ........................................................... ordens.servicos.store › OrdemServicoController@adicionarServico
  GET|HEAD   simular/{quantidade} ............................................................................................... simular › routes/web.php:21
  GET|HEAD   sobre ..................................................................................................... sobre › OrdemServicoController@sobre
  GET|HEAD   status ............................................................................................................... status › routes/web.php:7
  GET|HEAD   {fallbackPlaceholder} ........................................................................................................ routes/web.php:42

                                                                                                                                          Showing [15] routes
```

### Caminho de três requisições
1. Closure: `GET /simular/4.5 -> rota (routes/web.php) -> closure -> objeto App\Domain\Oficina\TrocaOleo -> texto 200`
2. Controller e view: `GET /servicos -> rota (routes/web.php) -> ServicoController@index -> objetos de App\Domain\Oficina -> view servicos.index -> HTML 200` *(ajuste para `OrdemServicoController` e `/ordens` se for o caso)*
3. JSON: `GET /servicos/json -> rota (routes/web.php) -> ServicoController@json -> objetos de App\Domain\Oficina (via paraArray()) -> response()->json() -> JSON 200`

### Perguntas de revisão
1. Qual a diferença entre uma requisição GET e uma POST? Dê um exemplo de cada no seu sistema.
   A requisição **GET** busca/consulta recursos sem modificar o estado do servidor; seus parâmetros vão na URL e ela pode ser recarregada sem efeitos colaterais. Exemplo: `GET /servicos` (listar serviços) ou `GET /servicos/0` (ver detalhes).
   A requisição **POST** envia dados no corpo da requisição para criar ou alterar recursos no servidor, não expondo os campos na URL e exigindo token CSRF nas rotas `web` do Laravel. Exemplo: `POST /servicos` (cadastrar um novo serviço).

2. O que o `declare(strict_types=1);` muda? O que aconteceria ao passar `'12'` (texto) para um parâmetro `float` com ele ligado?
   O `declare(strict_types=1);` ativa a tipagem estrita no arquivo PHP, impedindo conversões automáticas (coerção implícita) entre tipos escalares. Com ele ligado, passar a string `'12'` para um parâmetro `float` não converte para `12.0` — o PHP lança um **`TypeError`**.

3. Por que os atributos das suas classes são `private`? Como a view consegue mostrar o nome do item?
   Os atributos são `private` para garantir o **encapsulamento**, impedindo que código externo altere o estado do objeto diretamente e burle as validações do construtor (como definir um valor base `0` ou negativo). A view mostra o nome indiretamente chamando o método público getter (`$servico->getNome()`) no objeto enviado pelo controller.

4. Qual a diferença entre `{{ $x }}` e `{!! $x !!}` no Blade? Qual é mais seguro e por quê?
   `{{ $x }}` escapa caracteres especiais de HTML (via `htmlspecialchars`), exibindo tags como `<script>` como texto comum. `{!! $x !!}` imprime o conteúdo bruto, permitindo que o navegador interprete HTML/JavaScript. **`{{ $x }}` é mais seguro** porque previne ataques de **XSS (Cross-Site Scripting)**.

5. No seu projeto, onde está o Model, a View e o Controller? (Lembre: ainda não usamos banco de dados.)
   - **Model:** nas classes do domínio em `app/Domain/Oficina/` (`Servico`, `TrocaOleo`, `Revisao`, `Funilaria`), que concentram os dados, validações e cálculos.
   - **View:** nos arquivos Blade em `resources/views/` (`layouts/app.blade.php`, `partials/menu.blade.php`, `inicio.blade.php`, `nao-encontrada.blade.php` e a pasta de views dos serviços/ordens).
   - **Controller:** em `app/Http/Controllers/` (`ServicoController.php` ou `OrdemServicoController.php`), que recebe as requisições, manipula os objetos do domínio e devolve views ou JSON.

6. O que acontece se uma rota nova for escrita abaixo do `Route::fallback`?
   Ela nunca será alcançada corretamente: como o `Route::fallback` captura qualquer requisição que não casou com as rotas anteriores, a requisição para a rota nova cairá no fallback (retornando 404) antes de chegar nela. Por isso, o `Route::fallback` deve ser sempre a última rota do `routes/web.php`.

7. O que significam os códigos 200, 302, 404, 419 e 503? Em que parte do seu sistema cada um aparece?
   - **200 (OK):** Requisição bem-sucedida. Aparece em `/`, `/sobre`, `/status`, `/simular/4.5`, na listagem, no detalhe existente e no endpoint JSON.
   - **302 (Found / Redirect):** Redirecionamento temporário. Aparece em `GET /inicio` (redireciona para `/`), no retorno de `POST` após cadastrar com sucesso e ao voltar ao formulário com erros de validação.
   - **404 (Not Found):** Recurso ou rota inexistente. Aparece em `/simular/abc` (falha no `where`), em um índice inexistente (`/servicos/99`, via `abort(404)`) e em URLs inválidas (`/qualquer-coisa`, via `Route::fallback`).
   - **419 (Page Expired):** Falha na verificação do token CSRF ou sessão expirada no Laravel. Aparece ao disparar `POST` sem token CSRF válido (como no `curl.exe -i -X POST`).
   - **503 (Service Unavailable):** Serviço temporariamente indisponível. Aparece na rota `GET /manutencao`.