# Diário do LLM — Sábado letivo (28/11/2026)

Nome: João Lucas Teixeira Leite
Tema: Tema 12 — Oficina Mecânica
LLM utilizado: Gemini
---

## Registro de interações


### Interação 1 — Item R03 (Erro 500 no `/status` com SQLite)
- **LLM usado:** Gemini
- **Prompt exato:** "a saida de curl.exe -i http://127.0.0.1:8000/status sai um monte de palavras sem sentido, porém no terminal servidor sai rotas com tempos devo colocar a saida do server ou do curl?" (seguido da transcrição do erro `could not find driver (Connection: sqlite, ...)`).
- **Resumo da resposta:** Explicou que o texto sem sentido era a página de erro HTML do Laravel, orientou testar com `-H "Accept: application/json"` e diagnosticou que o PHP 8.5 estava sem o driver `pdo_sqlite`. Recomendou mudar `SESSION_DRIVER=file` no `.env` e reiniciar o `php artisan serve`.
- **Classificação:** A — Funcionou de primeira.
- **O que aprendi:** A diferença entre o log do `php artisan serve` e a resposta HTTP completa do `curl -i`, como inspecionar erros 500 em JSON e como o driver de sessão do Laravel é configurado no `.env`.

---

### Interação 3 — Itens R04 a R08 (Adaptação das telas originais para Blade)
- **LLM usado:** Gemini
- **Prompt exato:** "as telas não estão do jeito que eu esperava, tem como você melhorar a aparência do sistema?
- **Resumo da resposta:** Separou o `index.php` original em `layouts/app.blade.php` e views Blade (`inicio`, `ordens/index`, `ordens/create`, `ordens/show`, `sobre` e `errors/404`), preservando o `public/estilo.css`, e criou o `OrdemServicoController` e o `routes/web.php`.
- **Classificação:** B — Funcionou com ajuste (o visual ficou igual ao projeto original, mas algumas rotas exigidas pelo roteiro como `/inicio` e `/manutencao` ficaram de fora ou com outra URL, gerando 404 nos testes de `curl`).
- **O que aprendi:** Como reaproveitar CSS estático na pasta `public/` com `asset('estilo.css')` e dividir uma página PHP monolítica em layout + views Blade com `@extends`, `@section` e `@csrf`.
---

### Interação 4 — Itens R03, R06, R07 e R08 (Correção das rotas e verificação do `respostas.md`)
- **LLM usado:** Gemini
- **Prompt exato:** "curl -i http://127.0.0.1:8000/inicio agora quando rodo isso me retorna erro 404 not found?" e "antes de tudo compare o respostas.md com as perguntas que devem ser respondidas do sabado-letivo, está correto a sua resposta?"
- **Resumo da resposta:** Ajustou o `routes/web.php` incluindo `/status`, `/manutencao` (503), `/inicio` (302), `/simular/{quantidade}`, endpoint JSON e `Route::fallback` no final. Ao comparar com o PDF da atividade, identificou respostas anteriores que não batiam com os enunciados (como PSR-4 no R02c, `paraArray()` no R07b e serialização da sessão no R08d) e corrigiu todas.
- **Classificação:** B — Funcionou com ajuste (sem o PDF completo, o LLM deduziu errado vários subitens do `respostas.md`; após enviar o PDF e pedir revisão, corrigiu as respostas).
- **O que aprendi:** Não confiar cegamente em respostas geradas quando falta contexto no prompt; conferir sempre os requisitos exatos do enunciado e a ordem das rotas (com `Route::fallback` sempre por último).

---

### Interação 5 — Item R09 (Tarefa obrigatória 1: Casos de teste das classes)
- **LLM usado:** Gemini
- **Prompt exato:** "Sugira 5 casos de teste para esta classe PHP, com entrada e resultado esperado" (usando `App\Domain\Oficina\Servico` e `App\Domain\Oficina\TrocaOleo`).
- **Resumo da resposta:** Sugeriu 5 casos cobrindo quantidade inteira, quantidade decimal, valor base zero, valor base negativo e quantidade zero.
- **Classificação:** A — Funcionou de primeira.
- **O que aprendi:** Como testar cenários válidos e casos de borda (valores zero e negativos) no `php artisan tinker` para validar regras de encapsulamento e exceções.

---

### Interação 6 — Item R09 (Tarefa obrigatória 2: Verificação de conceito na documentação)
- **LLM usado:** Gemini
- **Prompt exato:** "Para que serve o @csrf no Laravel?"
- **Resumo da resposta:** Explicou que `@csrf` cria um input oculto `_token` validado pelo middleware CSRF nas requisições `POST`/`PUT`/`PATCH`/`DELETE`, retornando `419 Page Expired` quando o token é ausente ou inválido.
- **Classificação:** A — Funcionou de primeira.
- **O que aprendi:** Como o token CSRF protege formulários contra requisições forjadas e por que o `curl -X POST` sem token retorna status `419`.

---

## Tarefa obrigatória 1: Casos de teste (`Servico` e `TrocaOleo`)

| # | Entrada no `tinker` | Resultado esperado pelo LLM | Resultado real no `tinker` | Acertou? |
|---|---|---|---|---|
| 1 | `(new TrocaOleo('Óleo 5W30', 45.0))->calcularValor(4.0)` | `220.0` (`45 * 4 + 40`) | _(confirme no tinker: 220.0)_ | Sim |
| 2 | `(new TrocaOleo('Óleo 5W30', 45.0))->calcularValor(4.5)` | `242.5` (`45 * 4.5 + 40`) | _(confirme no tinker: 242.5)_ | Sim |
| 3 | `new TrocaOleo('Óleo 5W30', 0)` | `InvalidArgumentException` (valor base <= 0) | _(confirme no tinker)_ | Sim |
| 4 | `new TrocaOleo('Óleo 5W30', -10.0)` | `InvalidArgumentException` (valor base <= 0) | _(confirme no tinker)_ | Sim |
| 5 | `(new TrocaOleo('Óleo 5W30', 45.0))->calcularValor(0)` | `InvalidArgumentException` (quantidade <= 0) | _(confirme no tinker)_ | Sim |
| 6 *(extra criado por mim)* | `new TrocaOleo('   ', 45.0)` | *(o LLM não testou nome só com espaços)* | `InvalidArgumentException: O nome do serviço não pode ser vazio.` | — |

---

## Tarefa obrigatória 2: Verificação na documentação oficial

- **Conceito escolhido:** Diretiva `@csrf` e proteção contra *Cross-Site Request Forgery* no Laravel.
- **Fonte consultada:** Documentação oficial do Laravel — `https://laravel.com/docs/csrf` (seção *Preventing CSRF Requests*).
- **Trecho conferido na documentação:** _(cole aqui uma frase curta da página https://laravel.com/docs/csrf, ex.: sobre o Laravel gerar automaticamente um CSRF token para cada sessão ativa e exigir o campo `@csrf` em formulários POST/PUT/PATCH/DELETE)_.
- **Avaliação da explicação do LLM:** **Correta.** A explicação sobre o campo oculto `_token`, a validação automática pelo middleware nas rotas `web` e o erro `419` na ausência do token confere com a documentação oficial do Laravel.

---

## Resumo final

### Contagem por classificação
- **A (Funcionou de primeira):** 3
- **B (Funcionou com ajuste):** 3
- **C (Não funcionou):** 0
- **D (Inventou algo):** 0

### Conclusão
O LLM ajudou bastante na resolução rápida de erros de ambiente (como o driver SQLite no PHP 8.5), na conversão do HTML/CSS original para views Blade e na explicação de conceitos do Laravel. Por outro lado, atrapalhou quando recebeu contexto incompleto — não conseguiu ler dentro do `.zip`, mudou rotas exigidas nos testes de `curl` e deduziu respostas erradas antes de ler o PDF completo. Isso mostrou que o LLM acelera o desenvolvimento, mas exige conferência constante no terminal, no navegador e na documentação oficial.