# 🎱 Bingo do Churrasco

Sistema de Bingo online desenvolvido em PHP para eventos e confraternizações. Permite que os participantes recebam cartelas personalizadas e acompanhem o sorteio em tempo real.

## ✨ Funcionalidades

- **Interface do Jogador**: Entrada simples com nome opcional, visualização da cartela pessoal e marcação automática dos nomes sorteados
- **Painel Administrativo**: Controle de sorteio e validação de ganhadores
- **Cartelas Únicas**: Cada jogador recebe uma cartela com 13 nomes aleatórios
- **Sistema de Vitória**: Primeiro a completar 5 nomes sorteados ganha
- **Tempo Real**: Atualizações automáticas via polling

## 🛠️ Tecnologias

- **Backend**: PHP 7.4+
- **Banco de Dados**: MySQL
- **Frontend**: HTML, CSS, JavaScript (Vanilla)

## 📁 Estrutura do Projeto

```
├── index.php          # Interface do jogador
├── admin.php          # Painel administrativo
├── config.php         # Configurações do banco de dados
├── css/
│   └── styles.css     # Estilos da aplicação
├── js/
│   ├── player.js      # Lógica do jogador
│   └── admin.js       # Lógica do admin
└── api/
    ├── create_card.php      # Cria nova cartela
    ├── draw.php             # Realiza sorteio
    ├── poll.php             # Consulta números sorteados
    ├── claim.php            # Reivindica vitória
    ├── validate_claim.php   # Valida reivindicação
    ├── list_claims.php      # Lista reivindicações
    ├── get_names_for_ids.php # Retorna nomes por IDs
    └── helpers.php          # Funções auxiliares
```

## ⚙️ Configuração

### 1. Banco de Dados

Crie um banco de dados MySQL e execute o seguinte SQL:

```sql
CREATE TABLE names (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(255) NOT NULL
);

CREATE TABLE cards (
    id INT AUTO_INCREMENT PRIMARY KEY,
    token VARCHAR(32) UNIQUE NOT NULL,
    items JSON NOT NULL,
    player_name VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE draws (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name_id INT NOT NULL,
    drawn_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (name_id) REFERENCES names(id)
);

CREATE TABLE claims (
    id INT AUTO_INCREMENT PRIMARY KEY,
    card_token VARCHAR(32) NOT NULL,
    status ENUM('pending', 'approved', 'rejected') DEFAULT 'pending',
    claimed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

Popule a tabela `names` com os nomes dos participantes do churrasco:

```sql
INSERT INTO names (nome) VALUES 
('João'), ('Maria'), ('Pedro'), ('Ana'), -- adicione mais nomes
```

### 2. Configuração do Ambiente

Edite o arquivo `config.php` com as credenciais do seu banco de dados:

```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'seu_banco');
define('DB_USER', 'seu_usuario');
define('DB_PASS', 'sua_senha');
```

### 3. Chave do Administrador

No arquivo `api/draw.php`, altere a chave de administrador:

```php
$admin_key = 'sua_chave_secreta';
```

## 🚀 Como Usar

### Para Jogadores
1. Acesse `index.php`
2. Opcionalmente digite seu nome
3. Clique em "Entrar e pegar minha cartela"
4. Aguarde os sorteios - os nomes são marcados automaticamente
5. Quando completar 5 nomes, clique em "BINGO!"

### Para Administradores
1. Acesse `admin.php`
2. Digite a chave de administrador
3. Clique em "Sortear" para sortear um novo nome
4. Valide as reivindicações de vitória quando aparecerem

## 📋 Parâmetros Configuráveis

No arquivo `config.php`:

| Parâmetro | Descrição | Valor Padrão |
|-----------|-----------|--------------|
| `NAMES_PER_CARD` | Quantidade de nomes por cartela | 13 |
| `MATCHES_TO_WIN` | Nomes necessários para ganhar | 5 |

## 📄 Licença

Este projeto é de código aberto e pode ser usado livremente.

---

Feito com ❤️ para churrascos mais divertidos!
