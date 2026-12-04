# Atividade do Sábado Letivo — Programação Web I

## Identificação

- **Aluno:** João Lucas Teixeira Leite
- **Disciplina:** Programação Web I — Tecnologia em ADS (IFCE Campus Boa Viagem)
- **Professor:** Prof. Dr. Renato William Rodrigues de Souza
- **Data:** 28/11/2026
- **Tema escolhido:** Tema 12 — Oficina Mecânica
- **Problema que o sistema resolve:** Organizar o cadastro, a listagem, o acompanhamento e o cálculo automático de valores de serviços e ordens de serviço de uma oficina mecânica, aplicando orientação a objetos em PHP integrada à arquitetura MVC do Laravel.

---

## Classes do domínio (R02)

Localização: `app/Domain/Oficina/` (namespace `App\Domain\Oficina`, com `declare(strict_types=1);`, atributos `private`, validação com `InvalidArgumentException` e método `paraArray()`).

| Classe | Mãe ou filha | O que o método polimórfico (`calcularValor`) faz |
| :--- | :--- | :--- |
| `Servico` | Mãe (`abstract`) | Define o contrato abstrato `calcularValor(float $quantidade): float` e `tipo(): string`, valida `valor_base > 0` no construtor e fornece `paraArray()`. |
| `TrocaOleo` | Filha (`extends Servico`) | Calcula o valor da troca de óleo (por litro) multiplicando o valor base pela quantidade de litros informada (incluindo taxa fixa de serviço/filtro, quando aplicável). |
| `Revisao` | Filha (`extends Servico`) | Calcula o valor da revisão multiplicando o `valor_base` pela quantidade/etapas informadas (ex.: `250.0 * 2 = 500.0`). |
| `Funilaria` | Filha (`extends Servico`) | Calcula o valor da funilaria multiplicando o `valor_base` pela quantidade/horas e aplicando o acréscimo de 15% sobre o total (ex.: `300.0 * 2 * 1.15 = 690.0`). |

---

## Rotas do sistema (R10)

Arquivo: `routes/web.php`

| Verbo | Endereço | Nome | Quem atende |
| :--- | :--- | :--- | :--- |
| `GET` | `/` | `inicio` | `OrdemServicoController@inicio` |
| `GET` | `/sobre` | `sobre` | `OrdemServicoController@sobre` |
| `GET` | `/status` | `status` | Closure (retorna JSON `200` com `sistema`, `tema`, `autor` e `versao`) |
| `GET` | `/manutencao` | `manutencao` | Closure (retorna texto `503 Service Unavailable`) |
| `ANY` | `/inicio` | `—` | `RedirectController` (`Route::redirect`, status `302` para `/`) |
| `GET` | `/simular/{quantidade}` | `simular` | Closure (instancia `TrocaOleo`, calcula valor e retorna texto `200`) |
| `GET` | `/ordens` | `ordens.index` | `OrdemServicoController@index` |
| `GET` | `/ordens/nova` | `ordens.create` | `OrdemServicoController@create` |
| `POST` | `/ordens` | `ordens.store` | `OrdemServicoController@store` |
| `GET` | `/ordens/json` | `ordens.json` | `OrdemServicoController@jsonLista` |
| `GET` | `/ordens/{id}` | `ordens.show` | `OrdemServicoController@show` |
| `GET` | `/ordens/{id}/json` | `ordens.json.show` | `OrdemServicoController@jsonDetalhe` |
| `POST` | `/ordens/{id}/servicos` | `ordens.servicos.store` | `OrdemServicoController@adicionarServico` |
| `POST` | `/ordens/{id}/concluir` | `ordens.concluir` | `OrdemServicoController@concluir` |
| `GET` | `/{fallbackPlaceholder}` | `—` | Closure (`Route::fallback`, retorna view `404` personalizada) |

---

## Estrutura dos arquivos da atividade

```text
sabado-letivo/
├── .entregaveis
├── README.md
├── respostas.md
├── prompts.md
├── app/
│   ├── Domain/Oficina/
│   │   ├── Servico.php
│   │   ├── TrocaOleo.php
│   │   ├── Revisao.php
│   │   └── Funilaria.php
│   └── Http/Controllers/
│       └── OrdemServicoController.php
├── public/
│   └── estilo.css
├── resources/views/
│   ├── layouts/app.blade.php
│   ├── ordens/
│   │   ├── index.blade.php
│   │   ├── create.blade.php
│   │   └── show.blade.php
│   ├── errors/404.blade.php
│   ├── inicio.blade.php
│   └── sobre.blade.php
├── routes/web.php
└── storage/app/ordens.json
```

---

## Como executar e testar

### 1. Iniciar o servidor
```bash
composer install
php artisan serve
```
Acesse no navegador: `http://127.0.0.1:8000`

*(Observação de ambiente: `SESSION_DRIVER=file` configurado no `.env`, com persistência das ordens em `storage/app/ordens.json`.)*

### 2. Testar classes de domínio no Tinker (R02)
```bash
php artisan tinker
```

### 3. Verificar rotas e endpoints HTTP (R03, R06, R07, R08 e R10)
```powershell
php artisan route:list --except-vendor
curl.exe -i http://127.0.0.1:8000/status
curl.exe -i http://127.0.0.1:8000/manutencao
curl.exe -i http://127.0.0.1:8000/inicio
curl.exe -i http://127.0.0.1:8000/ordens/json
curl.exe -i http://127.0.0.1:8000/ordens/99
curl.exe -i http://127.0.0.1:8000/qualquer-coisa
curl.exe -i -X POST http://127.0.0.1:8000/ordens
```

---

## Documentação complementar

- **`respostas.md`:** saídas do `tinker`, respostas HTTP do `curl.exe -i`, `route:list`, fluxo de requisições MVC e perguntas de revisão (R02 a R10).
- **`prompts.md`:** diário de uso do LLM, tabela de casos de teste no `tinker` e verificação na documentação oficial do Laravel (R09).