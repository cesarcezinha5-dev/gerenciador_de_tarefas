# Gerenciador de Tarefas

Projeto em PHP e MySQL para criar, editar, listar, remover e concluir tarefas.
O sistema também permite anexar arquivos PDF ou ZIP, remover anexos e enviar
notificações por e-mail.

## Requisitos

- XAMPP com Apache e MySQL/MariaDB
- PHP 8 ou superior
- PHPMailer incluído na pasta `bibliotecas/PHPMailer`
- Conta Gmail com autenticação em duas etapas e senha de aplicativo, para envio
  de e-mail

## Instalação

1. Copie a pasta do projeto para `C:\xampp\htdocs\`.
2. Inicie Apache e MySQL pelo XAMPP.
3. Crie um banco chamado `tarefas`.
4. Crie as tabelas `tarefas` e `anexos` no banco.
5. Copie `config.example.php` para `config.php`.
6. Preencha `config.php` com os dados do seu banco e email.
7. Abra `http://localhost/tarefas/tarefas.php` no navegador.

Exemplo das tabelas:

```sql
CREATE TABLE tarefas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(255) NOT NULL,
    descricao TEXT,
    prioridade INT DEFAULT 1,
    prazo DATE NULL,
    concluida TINYINT(1) DEFAULT 0
);

CREATE TABLE anexos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    tarefa_id INT NOT NULL,
    nome VARCHAR(255) NOT NULL,
    arquivo VARCHAR(255) NOT NULL
);
```

## Configuração

O arquivo `config.php` não é enviado ao GitHub porque contém dados locais e
senhas. Use `config.example.php` como modelo.

As constantes principais são:

- `BD_SERVIDOR`
- `BD_USUARIO`
- `BD_SENHA`
- `BD_BANCO`
- `EMAIL_NOTIFICACAO`
- `EMAIL_USUARIO`
- `EMAIL_SENHA`

Para envio por Gmail, use uma senha de aplicativo em `EMAIL_SENHA`.
Não use a senha normal da conta.

## Estrutura

- `tarefas.php`: cadastro e lista de tarefas
- `editar.php`: edição de tarefas
- `tarefa.php`: detalhes e anexos
- `banco.php`: conexão e consultas ao banco
- `ajudantes.php`: validações, anexos e envio de email
- `template.php`: página principal
- `template_tarefa.php`: página de detalhes
- `template_email.php`: conteúdo do email
- `bibliotecas/PHPMailer`: biblioteca de envio SMTP

## Uso

No cadastro ou edição, marque “Lembrete por e-mail” para enviar uma notificação.
Ao abrir uma tarefa, é possível baixar ou remover anexos.
