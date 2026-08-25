# 🌤️ Previsão do Tempo

Aplicação web que consulta a **previsão do tempo** de qualquer cidade usando a API do [OpenWeatherMap](https://openweathermap.org/) e mantém um **histórico das consultas** salvo em disco via PHP.

Projeto desenvolvido para estudo de consumo de API, manipulação do DOM com JavaScript e persistência simples de dados com PHP.

---

## ✨ Funcionalidades

- 🔎 Buscar o clima atual por nome da cidade
- 🌡️ Exibir temperatura, descrição, umidade e ícone do tempo
- 🌎 Resultados em português (`lang=pt_br`) e em graus Celsius (`units=metric`)
- 🗃️ Salvar cada consulta em um histórico (`consultas.json`)
- 📜 Página de histórico com todas as consultas realizadas (data/hora incluída)

---

## 🛠️ Tecnologias

- **HTML5** e **CSS3**
- **JavaScript** (Fetch API, manipulação do DOM)
- **PHP** (persistência do histórico em arquivo JSON)
- **API OpenWeatherMap**

---

## 📁 Estrutura do projeto

```
PrevisaoDoTempo/
└── CLIMA/
    ├── index.html            # Tela principal de busca
    ├── script.js             # Consulta a API e envia a consulta para o PHP
    ├── styles.css            # Estilos da aplicação
    ├── salvar_consulta.php   # Recebe a consulta e grava no JSON
    ├── historico.php         # Exibe o histórico de consultas
    └── consultas.json        # Arquivo onde o histórico é armazenado
```

---

## 🔄 Como funciona

1. O usuário digita uma cidade e clica em buscar.
2. O `script.js` consulta a API do OpenWeatherMap e exibe os dados na tela.
3. Em seguida, envia os dados (cidade, temperatura, descrição) via `POST` para `salvar_consulta.php`.
4. O PHP adiciona a consulta — com data/hora — ao arquivo `consultas.json`.
5. A página `historico.php` lê esse arquivo e lista todas as consultas.

---

## 🚀 Como executar

### Pré-requisitos
- **PHP** instalado (para o servidor local e a gravação do histórico)
- Uma **API key gratuita** do [OpenWeatherMap](https://openweathermap.org/api)

### 1. Configurar a API key
No arquivo `CLIMA/script.js`, informe sua chave:

```js
const key = "SUA_API_KEY_AQUI"; // <- coloque aqui sua key
```

### 2. Subir um servidor PHP
Como o projeto salva o histórico via PHP, é preciso servi-lo por um servidor (não abra o `index.html` direto pelo `file://`):

```bash
cd CLIMA
php -S localhost:8000
```

### 3. Acessar
Abra `http://localhost:8000/index.html` no navegador.

---

## 📝 Observações

- Este é um projeto **de estudo**. O histórico é armazenado em um arquivo JSON simples (`consultas.json`), sem banco de dados.
- A API key **não** deve ser versionada em repositórios públicos — mantenha-a apenas no seu ambiente local.
