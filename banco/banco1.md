# Banco1: Modelagem do banco de dados

Agenda Cultural de Campo Grande (MS) | Sprint 1

## Tabelas

**usuarios**
- id (chave primária)
- nome
- email (único)
- senha (guardada com hash)
- perfil (organizador, curador ou admin)
- ativo (sim ou não, usado para desativar curadores)
- criado_em

**categorias**
- id (chave primária)
- nome (único)
- ativa (sim ou não, usado para desativar categorias)

**eventos**
- id (chave primária)
- organizador_id (chave estrangeira para usuarios)
- categoria_id (chave estrangeira para categorias)
- curador_id (chave estrangeira para usuarios, vazio até alguém analisar)
- nome
- descricao
- inicio e fim (data e hora)
- local e endereco
- ingresso_tipo (gratuito ou pago) e ingresso_valor
- status (pendente, aprovado ou reprovado)
- motivo_reprovacao (preenchido só quando reprovado)
- destaque (sim ou não)
- criado_em

**imagens**
- id (chave primária)
- evento_id (chave estrangeira para eventos)
- arquivo (nome do arquivo na pasta img)
- ordem (a primeira é a capa)

## Relacionamentos

- Um usuário (organizador) cadastra vários eventos.
- Uma categoria tem vários eventos.
- Um evento tem várias imagens.
- Um usuário (curador) analisa vários eventos.

## Diagrama

```mermaid
erDiagram
    usuarios ||--o{ eventos : "cadastra (organizador)"
    usuarios ||--o{ eventos : "analisa (curador)"
    categorias ||--o{ eventos : "classifica"
    eventos ||--o{ imagens : "possui"

    usuarios {
        int id PK
        string nome
        string email
        string senha
        string perfil
        bool ativo
    }
    categorias {
        int id PK
        string nome
        bool ativa
    }
    eventos {
        int id PK
        int organizador_id FK
        int categoria_id FK
        int curador_id FK
        string nome
        datetime inicio
        datetime fim
        string status
        string motivo_reprovacao
    }
    imagens {
        int id PK
        int evento_id FK
        string arquivo
        int ordem
    }
```

## Regras que o banco ajuda a garantir

- Todo evento novo entra com status pendente.
- Excluir um evento apaga as imagens dele.
- Não existem dois usuários com o mesmo e-mail nem duas categorias com o mesmo nome.
- Categoria e usuário são desativados (campo ativo/ativa), e não apagados, para não quebrar os eventos já cadastrados.
