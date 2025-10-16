# gestaohoras

Plugin para gestão de horas e controle de demanda de serviços no GLPI.

> Já imaginou poder controlar a capacidade e a demanda presentes em sua esteira de serviços? 

O plugin Gestão de Horas veio para apoiar nessa necessidade! 

Com ele, você consegue estabelecer um limite de serviços que os grupos de usuários podem demandar, sendo que cada serviço solicitado consome um valor da franquia daquele grupo.

## ⚙️ Comportamento do Plugin

*   Apenas chamados das **categorias selecionadas** consumirão do saldo.
*   O custo do chamado é contabilizado a partir da soma do campo **"Duração"**, presente dentro das **Tarefas** do GLPI.
*   O saldo será consumido a partir da soma das durações das tarefas criadas dentro do chamado.
    *   Independente do tipo ou do estado da tarefa, caso ela possua uma duração, ela será somada ao "custo" do chamado.
    *   Somente chamados **FECHADOS** serão contabilizados. Tarefas de chamados ainda em aberto serão desconsideradas.
*   O custo do chamado será debitado de todos os **grupos** que estiverem atribuídos como requerentes.

## 🚀 Guia de Configuração

Para começar a usar, siga os passos abaixo:

1.  **Criar Saldo dos Grupos:**
    *   Após a instalação, acesse **Administração > Gestão de Horas**.
    *   Crie o saldo para os grupos desejados. O "Saldo padrão" funciona como o limite que será renovado mensalmente.

2.  **Configurar Categorias:**
    *   Acesse **Administração > Gestão de Horas > Configuração de Categorias**.
    *   Selecione quais categorias de chamados consumirão o saldo dos grupos.

3.  **Habilitar Ações Automáticas:**
    *   Vá para **Configurar > Ações Automáticas**.
    *   Habilite a ação `DebitoDeHoras` para executar a cada 1 minuto. Ela é responsável por calcular os custos e lançar os débitos.
    *   Habilite a ação `RecarregarSaldos` para executar todo início de mês. Ela é responsável por recarregar os saldos mensalmente.

## 📚 Mais Informações

Para um guia mais detalhado, leia o artigo no Medium: Controle a capacidade e a demanda de sua esteira de serviços utilizando o GLPI
