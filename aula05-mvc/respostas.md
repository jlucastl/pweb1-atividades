Atividade 01 - 

1. Qual é o Content-Type da rota /sobre ? E da /contato ? Por que são iguais, se uma devolve texto e a outra uma view?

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
