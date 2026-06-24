<p align="center">
  <img src="https://img.shields.io/badge/Laravel-11-red?style=for-the-badge&logo=laravel" />
  <img src="https://img.shields.io/badge/PostgreSQL-PostGIS-blue?style=for-the-badge&logo=postgresql" />
  <img src="https://img.shields.io/badge/Claude-Sonnet_4.6-purple?style=for-the-badge" />
  <img src="https://img.shields.io/badge/Licença-MIT-green?style=for-the-badge" />
</p>

<h1 align="center">🌿 CARtilha</h1>

<p align="center">
  <strong>Assistente inteligente para o Cadastro Ambiental Rural (CAR)</strong><br/>
  Traduz o Código Florestal em linguagem simples e interpreta a situação real de cada imóvel rural com dados geoespaciais do SICAR.
</p>

---

## 🎯 Sobre o Projeto

O **CARtilha** é uma plataforma web open source desenvolvida para o **haCARthon 2026** — Maratona de Soluções para o CAR, promovida por MGI, FBDS, ENAP e Impact Hub Brasil.

A solução atende ao **Desafio 3: Aumentar o entendimento das Legislações do CAR**, respondendo à pergunta:

> *"Como podemos aumentar o conhecimento e entendimento da legislação ambiental associada ao CAR pelos pequenos e médios proprietários rurais, para promover a preservação e recuperação florestal?"*

---

## 🚀 Funcionalidades

- **Chat com IA contextualizado** — respostas baseadas na Lei 12.651/2012 e nos dados reais do imóvel
- **Dois perfis de usuário** — linguagem simples para produtores rurais, técnica para analistas ambientais
- **Integração com SICAR** — consulta automática por código CAR com dados geoespaciais reais
- **432.614 imóveis de Pernambuco** carregados em PostGIS para consulta em tempo real
- **Arquitetura modular** — troca de provedor de IA em uma única classe (compatível com Ollama, Gemini, etc.)
- **100% responsivo** — funciona no celular, tablet e desktop

---

## 🧩 Personas Atendidas

| Persona | Perfil | Como o CARtilha ajuda |
|---|---|---|
| 🌾 **Seu Raimundo** | Pequeno/médio produtor rural | Explica APP, Reserva Legal e benefícios em linguagem simples |
| 📋 **Luana** | Analista ambiental estadual | Fornece análise técnica, artigos da lei e situação do imóvel |

---

## 🛠️ Stack Tecnológica

| Camada | Tecnologia |
|---|---|
| Backend | Laravel 11 + PHP 8.5 |
| Banco de dados | PostgreSQL 16 + PostGIS 3.4 |
| IA | Anthropic Claude Sonnet 4.6 (plugável) |
| Dados geoespaciais | SICAR — shapefiles oficiais via ogr2ogr |
| Frontend | HTML/CSS/JS + marked.js |
| Servidor | Nginx + PHP-FPM — Ubuntu 24.04 |

---

## 📦 Instalação

### Pré-requisitos

- PHP 8.2+
- PostgreSQL 16 + PostGIS 3.4
- Composer 2+
- gdal-bin (ogr2ogr)
- Chave de API Anthropic (ou outro LLM compatível)

### Passos

```bash
# 1. Clone o repositório
git clone https://github.com/seu-usuario/cartilha.git
cd cartilha

# 2. Instale as dependências
composer install

# 3. Configure o ambiente
cp .env.example .env
php artisan key:generate

# 4. Configure o banco no .env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=cartilha_db
DB_USERNAME=cartilha
DB_PASSWORD=sua_senha

ANTHROPIC_API_KEY=sua_chave

# 5. Execute as migrations
php artisan migrate

# 6. Importe os dados do SICAR
# Baixe os shapefiles em: https://www.car.gov.br/publico/municipios/downloads
bash scripts/importar_sicar.sh

# 7. Sirva a aplicação
php artisan serve
```

---

## 🗂️ Estrutura dos Dados

Os shapefiles do SICAR são importados para o PostgreSQL via `ogr2ogr`:

| Tabela | Descrição |
|---|---|
| `pe_area_imovel` | Perímetros dos imóveis rurais |
| `pe_apps` | Áreas de Preservação Permanente |
| `pe_reserva_legal` | Reservas Legais |
| `pe_vegetacao_nativa` | Remanescentes de vegetação nativa |
| `pe_hidrografia` | Hidrografia |
| `pe_area_consolidada` | Áreas consolidadas |
| `pe_uso_restrito` | Áreas de uso restrito |
| `pe_servidao_administrativa` | Servidões administrativas |
| `pe_area_pousio` | Áreas de pousio |

---

## 🔌 Troca de Provedor de IA

A camada de IA é isolada em `app/Services/AnthropicService.php`. Para usar um modelo alternativo gratuito:

```bash
# Exemplo com Ollama (local, sem custo)
# Substitua a URL e o modelo em AnthropicService.php
```

---

## 📄 Bases Legais

- [Lei nº 12.651/2012 — Código Florestal Brasileiro](https://www.planalto.gov.br/ccivil_03/_ato2011-2014/2012/lei/l12651.htm)
- [Decreto nº 7.830/2012 — Regulamenta o SICAR](https://www.planalto.gov.br/ccivil_03/_ato2011-2014/2012/decreto/d7830.htm)
- [Portal de Downloads do SICAR](https://www.car.gov.br/publico/municipios/downloads)

---

## 🏆 Desenvolvido para

**haCARthon 2026** — Maratona de Soluções para o Cadastro Ambiental Rural  
Promovido por: MGI · FBDS · ENAP · Impact Hub Brasil · Governo da Noruega

---

## 📝 Licença

Este projeto está licenciado sob a [MIT License](LICENSE).

---

<p align="center">
  Feito com 🌱 para fortalecer a gestão ambiental brasileira
</p>