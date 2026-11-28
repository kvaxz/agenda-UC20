# Roteiro de teste por perfil

Importe o `banco/banco2.sql` antes. Marque cada item ao testar (tarefa #14).

## Visitante (sem login)
- [X] A página inicial mostra destaque, eventos da semana e próximos eventos.
- [X] Em Explorar, o filtro por nome, categoria e data funciona, e "Limpar" volta tudo.
- [X] Um evento abre com imagens, data, horário, local, endereço, ingresso e mapa.
- [X] O evento pendente, o reprovado e o que já passou não aparecem na agenda.
- [X] Abrir `/admin/painel.php` leva para o login.

## Organizador
- [X] Criar conta: o site só cria conta de organizador.
- [X] Cadastrar evento com imagem: ele entra como Pendente e não aparece na agenda.
- [X] Os campos obrigatórios mostram erro quando vazios.
- [X] Editar um evento: ele volta para Pendente.
- [X] Evento reprovado mostra o motivo e o botão "Corrigir e reenviar".
- [X] Ele só vê os próprios eventos.

## Curador
- [X] O painel mostra os eventos pendentes.
- [X] Aprovar: o evento aparece na agenda pública.
- [X] Reprovar sem motivo (ou com menos de 10 letras): mostra erro.
- [X] Reprovar com motivo: o organizador vê o motivo.
- [X] Abrir `/admin/painel.php` leva de volta ao painel do curador.

## Administrador
- [X] O painel mostra todos os eventos com o status e os números.
- [X] Aprovar e reprovar eventos pendentes funciona.
- [X] Destacar e excluir evento funciona.
- [X] Categorias: criar, renomear e desativar (sem nome repetido).
- [X] Curadores: cadastrar, editar e desativar. O curador desativado não consegue entrar.

## Celular (tarefa #15)
Abra o site no celular, ou use o modo celular do navegador (F12), e confira:
- [X] A agenda pública e a página do evento não têm rolagem para o lado.
- [X] Os filtros ficam um embaixo do outro.
- [X] Os painéis de organizador, curador e administrador ficam legíveis.
- [X] Os botões são fáceis de tocar.
