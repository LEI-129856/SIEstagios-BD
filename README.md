# SIEstágios — Sistema de Gestão de Estágios

> **Projeto de grupo.** Este trabalho foi desenvolvido por um grupo de quatro estudantes (Grupo 38) e é aqui publicado por um dos elementos.

Protótipo de um sistema de informação para a gestão de estágios curriculares, desenvolvido em grupo no âmbito da unidade curricular de **Bases de Dados** (Licenciatura em Engenharia Informática, ISCTE, 2025/26 — Parte 2 do projeto).

O foco do trabalho está na **base de dados relacional** e nos mecanismos que garantem a integridade dos dados. A aplicação web em PHP é um protótipo que demonstra a interação com essa base de dados.

## O que faz

A aplicação tem três perfis de utilizador:

| Perfil | Funcionalidades |
| --- | --- |
| **Administrador** | Inserir alunos; inserir, editar e apagar estágios |
| **Formador** | Atribuir as notas de um estágio (empresa, escola, procura, relatório); a nota final e a classificação são calculadas automaticamente |
| **Aluno** | Pesquisar empresas com vagas disponíveis, filtrando por ramo de atividade, e consultar os estágios de cada empresa |

## Base de dados

- **20 tabelas** (utilizadores, alunos, formadores, turmas, cursos, empresas, estabelecimentos, estágios, classificações, entre outras)
- **3 triggers**
  - `T1_Insert_Classificar_Estagio` e `T1_Update_Classificar_Estagio`: garantem que a classificação do estágio está entre 1 e 5
  - `T2_Validar_Datas_Estagio`: impede que a data de início seja posterior à data de fim
- **2 stored procedures**
  - `P1`: regista um novo estágio, depois de validar a existência do aluno, do estabelecimento, da empresa e do formador
  - `P2`: lista os estágios que começam nos próximos N dias
- **2 funções**
  - `F1_media_classificacao_estabelecimento`: média de classificação de um estabelecimento num ano letivo
  - `F2_media_ponderada_estagio`: média ponderada das notas de um estágio, com pesos configuráveis
- **2 views**
  - `v1`: número de estágios e média de notas por formador, comparada com a média global
  - `v2`: média de notas por empresa e curso

## Tecnologias

MariaDB · SQL · PHP · HTML · CSS

## Como executar

Requisitos: [XAMPP](https://www.apachefriends.org/) (Apache, PHP e MariaDB) ou ambiente equivalente.

1. Arrancar o Apache e o MySQL/MariaDB.
2. No phpMyAdmin, criar uma base de dados chamada `projeto_p2` e importar `database/projeto_p2.sql`.
3. Copiar a pasta `app/` para a pasta `htdocs` do XAMPP.
4. Abrir `http://localhost/app/` no browser e escolher um perfil.

A ligação à base de dados está em `app/bd.php` e usa as definições por omissão do XAMPP (utilizador `root`, sem password).

## Estrutura do repositório

```
.
├── app/          # Protótipo web (PHP, HTML, CSS)
│   ├── admin/
│   ├── aluno/
│   ├── formador/
│   └── bd.php
└── database/
    └── projeto_p2.sql   # Esquema, dados de exemplo, triggers, procedures, funções e views
```

## Nota sobre segurança

Este é um **protótipo académico**, feito para demonstrar a base de dados. Não deve ser usado em produção:

- não tem autenticação nem sessões (o perfil é escolhido na página inicial);
- as passwords dos dados de exemplo estão em texto simples;
- várias queries PHP incluem valores do formulário diretamente no SQL, o que as torna vulneráveis a SQL injection.

Todos os utilizadores e dados no ficheiro SQL são fictícios.

## Autores

Trabalho realizado em grupo por quatro estudantes de Engenharia Informática do ISCTE (Grupo 38). O repositório é publicado por Bruno Frasco, um dos elementos do grupo. O código resulta do trabalho conjunto de todos.
