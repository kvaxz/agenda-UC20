# Agenda Cultural de Campo Grande (MS)

Trabalho da UC20 - Metodologias Ágeis (Faculdade Senac MS)

**Equipe:** Geovane Martins, Fabio Camargo e Gabriel Cavalieri

Plataforma que reúne os eventos culturais de Campo Grande. Os organizadores cadastram os eventos e só aparecem na agenda pública os que foram aprovados por um curador.

## Como rodar

1. Instale o PHP (com a extensão `pdo_mysql`) e o MySQL, ou use o XAMPP.
2. Importe o arquivo `banco/banco2.sql` no MySQL (phpMyAdmin, aba Importar). Ele cria o banco `agenda_cultural` com as tabelas e os dados iniciais.
3. Se o seu MySQL tiver senha no usuário `root`, ajuste os dados no topo de `inc/conexao.php`.
4. Abra o terminal na pasta do projeto e rode `php -S localhost:8000`.
5. Abra `http://localhost:8000` no navegador.

Para voltar os dados ao começo, importe o `banco/banco2.sql` de novo (ele apaga e recria as tabelas).

## Contas

| Perfil | Nome | E-mail | Senha |
|---|---|---|---|
| Organizador | Gabriel Cavalieri | cavalieri2005@hotmail.com | (preencher) |
| Curador | Henrique Ribeiro | curador@gmail.com | (preencher) |
| Administrador | adm | adm@gmail.com | (preencher) |

Novas contas podem ser criadas na página de cadastro.

## Perfis

- **Visitante:** vê a agenda, filtra e abre os detalhes dos eventos aprovados, sem login.
- **Organizador:** cadastra eventos e acompanha o status dos próprios eventos.
- **Curador:** analisa os eventos pendentes, aprova ou reprova.
- **Administrador:** vê todos os eventos e gerencia curadores e categorias.

## Estrutura

- `index.php`, `eventos.php`, `evento.php`: área pública.
- `login.php`, `conta.php`, `sair.php`: acesso (toda conta criada pelo site é de organizador, e os curadores são cadastrados pelo administrador).
- `organizador/`, `curador/`, `admin/`: painéis de cada perfil.
- `inc/`: acesso ao banco (`conexao.php` e `dados.php`), regras de negócio (`regras.php`) e peças da interface (`ui.php`).
- `banco/`: modelagem (`banco1.md`) e script SQL (`banco2.sql`).
- `css/`: estilos.
- `img/`: imagens dos eventos.
