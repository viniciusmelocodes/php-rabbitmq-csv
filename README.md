# PHP RabbitMQ CSV

Aplicacao de linha de comando que le o arquivo `planilha_modelo.csv`, envia cada linha como mensagem para uma fila RabbitMQ e permite visualizar os dados consumindo a fila.

## Requisitos

- PHP 8.1 ou superior com extensoes `json` e `mbstring`
- Composer
- RabbitMQ acessivel (local via Docker ou instancia remota)

## Configuracao inicial

1. Instale as dependencias:
   ```bash
   cd /home/vinicius/dev/php-rabbitmq-csv
   composer install
   ```
2. Ajuste variaveis de ambiente conforme necessario antes de executar os scripts:
   ```bash
   export RABBITMQ_HOST=127.0.0.1
   export RABBITMQ_PORT=5673
   export RABBITMQ_USER=guest
   export RABBITMQ_PASSWORD=guest
   export RABBITMQ_VHOST=/
   export RABBITMQ_QUEUE=planilha_modelo
   export PLANILHA_MODELO_PATH=/home/vinicius/Downloads/planilha_modelo.csv
   ```
   Todos os valores acima possuem padroes definidos em `config/app.php`. Se preferir, edite diretamente o arquivo de configuracao.

## Ambiente Docker

O repositório inclui um `docker-compose.yml` com dois serviços:

- `rabbitmq`: broker com painel de gestão na porta `15673`
- `app`: container PHP pronto para executar os scripts `bin/publish.php` e `bin/consume.php`

### 1. Preparar o ambiente

```bash
docker compose build
docker compose up -d
```

O painel do RabbitMQ ficará disponível em <http://localhost:15673> (usuário `guest`, senha `guest`). O container `app` permanece ativo (com o comando `sleep infinity`) para que você possa executar scripts e abrir um shell sempre que precisar.

### 2. Instalar dependências PHP dentro do container

O volume monta o diretório do projeto no container, então é preciso rodar o Composer uma vez:

```bash
docker compose run --rm app composer install
```

### 3. Executar os scripts

- Abrir um shell interativo (opcional):
  ```bash
  docker compose exec app bash
  ```
- Publicar dados da planilha:
  ```bash
  docker compose run --rm app php bin/publish.php
  ```
- Consumir mensagens:
  ```bash
  docker compose exec app php bin/consume.php
  ```

Use `CTRL+C` para encerrar o consumidor quando terminar.

### 4. Variáveis de ambiente e planilha

O container `app` já exporta os valores necessários para se comunicar com o RabbitMQ interno (`RABBITMQ_HOST=rabbitmq`, `RABBITMQ_PORT=5672`, etc.).

Caso utilize um arquivo CSV diferente, ajuste o caminho exportando `PLANILHA_MODELO_PATH` antes de rodar os comandos, por exemplo:

```bash
docker compose run --rm app \
  bash -lc 'export PLANILHA_MODELO_PATH=/app/dados/meu_arquivo.csv && php bin/publish.php'
```

Garanta que o arquivo esteja disponível dentro do diretório do projeto (montado em `/app`).

### 5. Encerrar o ambiente

```bash
docker compose down
```

## Publicando dados da planilha

1. Certifique-se de que o RabbitMQ esta em execucao e que as variaveis de ambiente estao definidas.
2. Execute o script de publicacao:
   ```bash
   /home/vinicius/dev/php-rabbitmq-csv/bin/publish.php
   ```
3. Por padrao o script usa o arquivo configurado em `PLANILHA_MODELO_PATH`. Para usar outro arquivo:
   ```bash
   /home/vinicius/dev/php-rabbitmq-csv/bin/publish.php /caminho/para/arquivo.csv
   ```
4. Ao final, sera exibida a quantidade de registros enviados para a fila, por exemplo:
   ```
   Foram enviados 42 registros do arquivo /home/vinicius/Downloads/planilha_modelo.csv para a fila planilha_modelo.
   ```

## Consumindo e exibindo os dados

1. Em outro terminal (com as mesmas variaveis de ambiente), execute:
   ```bash
   /home/vinicius/dev/php-rabbitmq-csv/bin/consume.php
   ```
2. Cada mensagem recebida sera formatada no terminal, incluindo a data e todas as colunas do CSV. Exemplo:
   ```
   --------------------------------------------------------------------------------
   Mensagem recebida em 2025-11-07 10:21:33
   contrato:                23776870
   sequencia:               38
   valor_desconto:          100
   motivo_desconto:         13
   periodo_aplicacao:       1
   observacao:              Desconto por motivo X
   ```
3. Use `Ctrl+C` para encerrar o consumidor.

## Fluxo de trabalho sugerido

1. Inicie o RabbitMQ (`docker compose up -d` ou apontando para uma instancia existente).
2. Em um terminal, rode `bin/consume.php` para acompanhar as mensagens.
3. Em outro terminal, rode `bin/publish.php` para enviar os dados da planilha.
4. Verifique no consumidor ou no painel do RabbitMQ se os registros foram entregues.

## Estrutura do projeto

- `bin/publish.php`: script CLI que le o CSV e publica uma mensagem por linha
- `bin/consume.php`: consumidor CLI que apresenta cada mensagem recebida
- `src/`: codigo fonte organizado por dominio (configuracao, csv, rabbit, aplicacao)
- `config/app.php`: valores padrao e leitura de variaveis de ambiente
- `docker-compose.yml`: ambiente auxiliar para RabbitMQ local

## Proximos passos

- Persistir as mensagens consumidas em banco de dados ou arquivo
- Adicionar testes automatizados para o parsing do CSV e uso das filas
- Criar uma interface web para monitoramento em tempo real
