# Isolamento de dados dos clientes

Os registos de clientes pertencem ao utilizador autenticado que os cria. Todas as operações de leitura, edição e eliminação são filtradas pela relação `User::clientes()`.

## Migração

Execute `php artisan migrate --force` para adicionar `clientes.user_id`. A coluna é temporariamente nullable para preservar registos criados antes desta alteração. Registos legados sem proprietário ficam deliberadamente fora das listagens e não podem ser consultados através das rotas da aplicação.

Antes de reactivar dados legados num ambiente com informação real, faça uma análise da origem dos registos e atribua cada um ao proprietário correcto através de um processo administrativo auditado. Não atribua automaticamente todos os registos a um utilizador arbitrário.

Quando uma conta é eliminada, os registos de clientes associados são eliminados pela chave estrangeira em cascata. Faça backup e confirme a política de retenção antes de executar esta operação em produção.

## Notificações

O comando de aniversários processa apenas clientes com proprietário e envia a cada conta com e-mail verificado somente os aniversários dos seus próprios clientes. Não existe destinatário de e-mail fixo no código.
