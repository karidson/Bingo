# 🎱 Bingo do Churrasco

Bingo online para eventos e confraternizações. Cada convidado abre o link no celular, recebe uma cartela com nomes dos participantes e vê os nomes sorteados serem marcados sozinhos. Quem completar a quantidade de nomes necessária aperta **BINGO!**, e o organizador confere e valida.

![PHP](https://img.shields.io/badge/PHP-7.4+-777BB4?style=flat&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-5.7+-4479A1?style=flat&logo=mysql&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-puro-F7DF1E?style=flat&logo=javascript&logoColor=black)

> Projeto pessoal, feito por Karidson Bessa. É uma versão simples e funcional, sem frameworks.

## Como funciona

1. **O convidado** abre `index.php` e toca em "Entrar e pegar minha cartela". O sistema sorteia uma cartela única (13 nomes, ajustável).
2. **O organizador** abre `admin.php`, digita a chave de administrador e toca em "Sortear" para cada rodada.
3. **As telas se atualizam sozinhas** a cada 1,5 segundo, sem recarregar a página, e os nomes sorteados ficam marcados nas cartelas.
4. **Ao completar 5 nomes** (ajustável), o convidado toca em "BINGO!". A reivindicação só é aceita se os números realmente baterem com os sorteios.
5. **O organizador valida ou rejeita** a reivindicação no painel.

## Funcionalidades

- Cartelas únicas e aleatórias, geradas no servidor para cada convidado.
- Sorteio sem repetição, protegido por chave de administrador.
- Atualização em tempo real por consulta periódica (polling).
- Conferência automática no servidor antes de aceitar um "BINGO!".
- Painel do organizador para validar ou rejeitar ganhadores.

## Tecnologias

PHP 7.4+ (PDO) · MySQL · HTML, CSS e JavaScript puro, sem dependências

## Como instalar

1. **Banco de dados:** crie um banco MySQL e importe a estrutura e os nomes de exemplo:

   ```bash
   mysql -u usuario -p nome_do_banco < schema.sql
   mysql -u usuario -p nome_do_banco < exemplo_nomes.sql
   ```

   Edite `exemplo_nomes.sql` (ou insira direto na tabela `names`) com os nomes dos convidados do seu evento.

2. **Configuração:** copie `config.example.php` para `config.php` e preencha:

   | Parâmetro | Para que serve |
   |---|---|
   | `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS` | Acesso ao banco |
   | `ADMIN_KEY` | Chave que o organizador digita em `admin.php`. **Troque o valor de exemplo.** Se ficar vazia, o sorteio fica bloqueado. |
   | `NAMES_PER_CARD` | Nomes por cartela (padrão 13) |
   | `MATCHES_TO_WIN` | Nomes necessários para ganhar (padrão 5) |

3. **Publique** a pasta em qualquer servidor com PHP e acesse `index.php`.

Para testar no seu computador: `php -S localhost:8000` dentro da pasta do projeto.

## Estrutura

```
index.php            tela do jogador
admin.php            painel do organizador
config.example.php   modelo de configuração
schema.sql           estrutura do banco
exemplo_nomes.sql    nomes de exemplo
api/                 sorteio, cartelas, consulta, reivindicação e validação
js/                  lógica do jogador e do organizador
css/                 estilos
```

## Segurança

- Consultas ao banco com *prepared statements* (PDO).
- A chave de administrador fica no `config.php`, que não vai para o repositório, e é comparada de forma segura.
- Sistema pensado para eventos pequenos e de curta duração. Para uso público, coloque atrás de HTTPS.

## Limitações e ideias para evoluir

- Ao recarregar a página, a cartela não volta a aparecer na tela (o identificador fica guardado no navegador, mas ela não é redesenhada).
- Visual mais caprichado e adaptado ao celular.
- Tela de projeção com o último nome sorteado, para telão.
- Mais de um tipo de bingo (linha, cartela cheia) e vários jogos ao mesmo tempo.
