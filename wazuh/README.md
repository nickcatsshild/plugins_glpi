# Plugin GLPI Wazuh

Este plugin integra alertas e eventos do servidor Wazuh ao GLPI, permitindo a automação da criação de chamados para alertas selecionados.

## Funcionalidades

- Conecte-se a um ou mais servidores e indexadores Wazuh
- Sincronize agentes Wazuh com dispositivos do GLPI
- Busque alertas e vulnerabilidades do Wazuh
- Exiba eventos diretamente nas visualizações de dispositivos do GLPI
- Crie chamados automaticamente a partir de alertas selecionados

## Configuração

1. **Instale o plugin** no GLPI.

2. Acesse **Configuração → Plugins → Wazuh** e defina as conexões Wazuh:
    - Preencha:
        - Endereço e porta do servidor Wazuh
        - Endereço e porta do indexador
        - Usuário e senha
    - Marque a conexão como **Ativa**
    - Salve a configuração

3. **Sincronize os agentes Wazuh**:
    - Vá em **Administração → Agentes Wazuh**
    - Clique no botão **Sincronizar Agentes**
    - Uma lista de agentes dos servidores Wazuh definidos deve aparecer

4. **Vincule agentes aos dispositivos**:
    - Use o menu **Dispositivos** para atribuir cada agente ao respectivo ativo do GLPI

5. **Buscando alertas e vulnerabilidades**:
    - Por padrão, o plugin busca dados **a cada hora**
    - Você pode ajustar isso em **Configuração → Ações Automáticas**:
        - `FetchAlerts`
        - `FetchVulnerabilities`

6. **Visualizando alertas e criando chamados**:
    - Navegue até **Ativos → Computadores** ou **Dispositivos de Rede**
    - Abra as abas **"Wazuh ..."** para ver os eventos relacionados
    - Selecione alertas da lista e escolha **Ações → Criar chamado** para gerar um novo chamado a partir dos itens selecionados

---

Para suporte ou mais documentação, consulte a página do plugin ou entre em contato com os mantenedores.
