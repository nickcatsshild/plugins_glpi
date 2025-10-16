Plugin ProjectBridge para GLPI
==============================

Por Probesys: https://probesys.com

Idioma: francês / inglês (e mais se você quiser traduzir para outros idiomas)

Funciona com: GLPI 9.3.x, 9.4.x e 9.5.x

Este plugin permite descontar o tempo dos contratos, vinculando chamados a tarefas de projeto e tarefas de projeto a contratos.

## Histórico

Este plugin é baseado no antigo plugin do GLPI "Best management". Nós reescrevemos e repensamos todo o código e as funcionalidades.

## Funcionalidades

* Configurar destinatários de alertas de expiração e de cota atingida
* Vincular contratos padrão a entidades: chamados criados nessa entidade serão automaticamente vinculados ao contrato selecionado (e, portanto, à tarefa de projeto em andamento correspondente)
* Vincular contratos a projetos
* Criar automaticamente um projeto e sua tarefa ao criar um contrato
* Renovar um contrato quando a cota é atingida ou ele expira
* Alterar o vínculo de um chamado para outro projeto e, consequentemente, outro contrato

## Configuração

No painel de configuração, você pode:

1. Corresponder os nomes dos status com seus valores na sua configuração do GLPI.
2. Definir usuários que receberão alertas do ProjectBridge.
3. Incluir a duração de tarefas de chamados privados no contrato.

![Setup](https://raw.githubusercontent.com/Probesys/glpi-plugins-projectbridge/github/screenshots/configuration-panel.png)

## Uso

* Na página do contrato, se nenhuma tarefa de projeto estiver ativa, você pode criar uma nova:

![Usage](https://raw.githubusercontent.com/Probesys/glpi-plugins-projectbridge/github/screenshots/create-and-affect-new-contract.gif)

* Renovar um contrato quando a cota é atingida ou ele expira:

![Usage](https://raw.githubusercontent.com/Probesys/glpi-plugins-projectbridge/github/screenshots/renew-contract.gif) 

## Problemas Conhecidos

* Quando não há data de início do contrato ou ela está em um formato incorreto, a renovação não funciona
* O script `link_data.php` não vincula todos os contratos existentes a projetos, uma verificação manual é necessária
* Os alertas ainda são enviados mesmo que as notificações estejam desativadas

## Possíveis Evoluções

* Adicionar uma forma de vincular todos os chamados relacionados às suas tarefas de projeto no `link_data.php`
* Usar as notificações do GLPI para enviar os alertas de contrato

## Contato 
glpi@probesys.com
