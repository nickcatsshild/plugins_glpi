<div align="center">
    <img src="https://raw.githubusercontent.com/faizaleticia/gitlabintegration/master/img/glpi_logo.png" width="300px"/>
</div>

#

<p align="center">
  <img alt="Release version" src="https://img.shields.io/github/v/release/faizaleticia/gitlabintegration">
   <img alt="Repository size" src="https://img.shields.io/github/repo-size/faizaleticia/gitlabintegration">
  <img alt="Open issues" src="https://img.shields.io/github/issues-raw/faizaleticia/gitlabintegration">
  <img alt="Last commit on GitHub" src="https://img.shields.io/github/last-commit/faizaleticia/gitlabintegration">
  <img alt="GitHub license" src="https://img.shields.io/github/license/faizaleticia/gitlabintegration">
  <img alt="Author Fáiza" src="https://img.shields.io/badge/author-F%C3%A1iza%20Let%C3%ADcia%20Schoeninger-blue">
</p>

# Integração com o Gitlab

O Gitlab Integration é um plugin para ser usado no GLPI - Gestionnaire Libre de Parc Informatique quando os chamados precisam de integração com o Gitlab.

## Instalação

Clone este repositório dentro da pasta `plugins` do GLPI.

Configure os parâmetros para usar o Gitlab Integration:
  - Renomeie o arquivo `gitlabintegration.ini.example` para `gitlabintegration.ini`.
  - Altere os valores das variáveis `GITLAB_URL` e `GITLAB_TOKEN`.
    - `GITLAB_URL`: recebe a URL para acessar o repositório do Gitlab.
    - `GITLAB_TOKEN`: recebe o token para acessar o repositório do Gitlab.

Depois disso, é necessário instalar e habilitar o plugin.

## Concedendo permissões aos perfis de usuário

Para conceder permissão, é necessário acessar a opção `Permissões Gitlab` localizada em `Administração`.

Então, é possível adicionar qualquer perfil disponível.

## Criando uma Issue

Para criar uma Issue, um chamado deve ser aberto.
Após localizar o chamado aberto, no final do formulário do chamado, há um campo chamado `Projeto Gitlab`. Neste campo, deve ser selecionado o projeto do repositório Gitlab e, em seguida, clique em `Criar Issue`.

Feito isso, a Issue terá sido criada com sucesso!
