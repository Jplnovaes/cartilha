<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>CARtilha</title>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/marked/9.1.6/marked.min.js"></script>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Segoe UI', sans-serif;
            background: #f0f4f0;
            height: 100dvh;
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }

        header {
            background: #2d6a4f;
            color: white;
            padding: 12px 16px;
            display: flex;
            align-items: center;
            gap: 10px;
            flex-shrink: 0;
        }

        header h1 { font-size: 1.2rem; }
        header span { font-size: 0.78rem; opacity: 0.85; }

        .main {
            flex: 1;
            display: flex;
            flex-direction: column;
            overflow: hidden;
            padding: 10px 12px;
            gap: 8px;
            max-width: 800px;
            width: 100%;
            margin: 0 auto;
        }

        .perfil-selector {
            display: flex;
            gap: 8px;
            flex-shrink: 0;
        }

        .perfil-btn {
            flex: 1;
            padding: 10px 6px;
            border: 2px solid #2d6a4f;
            border-radius: 10px;
            background: white;
            cursor: pointer;
            font-size: 0.85rem;
            transition: all 0.2s;
            text-align: center;
        }

        .perfil-btn.ativo {
            background: #2d6a4f;
            color: white;
        }

        .car-input input {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 0.9rem;
        }

        .chat-box {
            flex: 1;
            background: white;
            border-radius: 12px;
            padding: 14px;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
            gap: 10px;
            -webkit-overflow-scrolling: touch;
        }

        .msg {
            padding: 10px 14px;
            border-radius: 10px;
            max-width: 88%;
            line-height: 1.55;
            font-size: 0.92rem;
            word-break: break-word;
        }

        .msg.user {
            background: #2d6a4f;
            color: white;
            align-self: flex-end;
            border-bottom-right-radius: 3px;
        }

        .msg.bot {
            background: #f0f4f0;
            color: #1a1a1a;
            align-self: flex-start;
            border-bottom-left-radius: 3px;
        }

        .msg.bot.loading {
            opacity: 0.6;
            font-style: italic;
        }

        /* Markdown */
        .msg.bot h1, .msg.bot h2, .msg.bot h3 { margin: 8px 0 4px; color: #2d6a4f; }
        .msg.bot h1 { font-size: 1rem; }
        .msg.bot h2 { font-size: 0.95rem; }
        .msg.bot h3 { font-size: 0.9rem; }
        .msg.bot p { margin-bottom: 6px; }
        .msg.bot ul, .msg.bot ol { padding-left: 18px; margin-bottom: 6px; }
        .msg.bot li { margin-bottom: 3px; }
        .msg.bot strong { color: #1b4332; }
        .msg.bot hr { border: none; border-top: 1px solid #ccc; margin: 8px 0; }
        .msg.bot table { width: 100%; border-collapse: collapse; margin-bottom: 8px; font-size: 0.82rem; display: block; overflow-x: auto; }
        .msg.bot th { background: #2d6a4f; color: white; padding: 6px 8px; text-align: left; }
        .msg.bot td { padding: 5px 8px; border-bottom: 1px solid #ddd; }
        .msg.bot tr:nth-child(even) td { background: #f9f9f9; }
        .msg.bot code { background: #e8f5e9; padding: 1px 5px; border-radius: 4px; font-size: 0.82rem; }
        .msg.bot blockquote { border-left: 3px solid #2d6a4f; padding-left: 8px; color: #555; margin: 6px 0; }

        .input-area {
            display: flex;
            gap: 8px;
            flex-shrink: 0;
            padding-bottom: env(safe-area-inset-bottom);
        }

        .input-area input {
            flex: 1;
            padding: 12px 14px;
            border: 1px solid #ccc;
            border-radius: 10px;
            font-size: 0.95rem;
            -webkit-appearance: none;
        }

        .input-area input:focus {
            outline: none;
            border-color: #2d6a4f;
        }

        .input-area button {
            padding: 12px 16px;
            background: #2d6a4f;
            color: white;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            font-size: 1.1rem;
            flex-shrink: 0;
        }

        .input-area button:active {
            background: #1b4332;
        }

        /* Teclado virtual no mobile */
        @media (max-height: 500px) {
            header span { display: none; }
            .perfil-selector { gap: 6px; }
            .perfil-btn { padding: 7px 4px; font-size: 0.78rem; }
        }
    </style>
</head>
<body>
    <header>
        <div>
            <h1>🌿 CARtilha</h1>
            <span>Assistente do Cadastro Ambiental Rural</span>
        </div>
    </header>

    <div class="main">
        <div class="perfil-selector">
            <button class="perfil-btn ativo" id="btn-produtor" onclick="setPerfil('produtor')">
                🌾 Produtor Rural
            </button>
            <button class="perfil-btn" id="btn-analista" onclick="setPerfil('analista')">
                📋 Analista Ambiental
            </button>
        </div>

        <div class="car-input">
            <input type="text" id="car-number" placeholder="Código CAR do imóvel (opcional)" autocomplete="off" />
        </div>

        <div class="chat-box" id="chat-box">
            <div class="msg bot">
                Olá! Sou o CARtilha. Posso te ajudar a entender o Cadastro Ambiental Rural e o Código Florestal. Se quiser informações sobre um imóvel específico, informe o código CAR acima. Como posso ajudar?
            </div>
        </div>

        <div class="input-area">
            <input
                type="text"
                id="user-input"
                placeholder="Digite sua dúvida..."
                onkeydown="if(event.key==='Enter') enviar()"
                autocomplete="off"
                enterkeyhint="send"
            />
            <button onclick="enviar()">➤</button>
        </div>
    </div>

    <script>
        let perfil = 'produtor';
        let historico = [];

        marked.setOptions({ breaks: true, gfm: true });

        function setPerfil(p) {
            perfil = p;
            document.getElementById('btn-produtor').classList.toggle('ativo', p === 'produtor');
            document.getElementById('btn-analista').classList.toggle('ativo', p === 'analista');
            historico = [];
            const chatBox = document.getElementById('chat-box');
            chatBox.innerHTML = `<div class="msg bot">Perfil alterado para <strong>${p === 'produtor' ? 'Produtor Rural' : 'Analista Ambiental'}</strong>. Como posso ajudar?</div>`;
        }

        async function enviar() {
            const input = document.getElementById('user-input');
            const msg = input.value.trim();
            if (!msg) return;

            const car = document.getElementById('car-number').value.trim();
            const chatBox = document.getElementById('chat-box');

            const userMsg = document.createElement('div');
            userMsg.className = 'msg user';
            userMsg.textContent = msg;
            chatBox.appendChild(userMsg);

            const loadingMsg = document.createElement('div');
            loadingMsg.className = 'msg bot loading';
            loadingMsg.id = 'loading';
            loadingMsg.textContent = 'Analisando...';
            chatBox.appendChild(loadingMsg);

            userMsg.scrollIntoView({ behavior: 'smooth', block: 'start' });
            input.value = '';
            input.blur(); // fecha teclado no mobile após enviar

            try {
                const res = await fetch('/chat', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({ message: msg, perfil, car, historico })
                });

                const data = await res.json();
                document.getElementById('loading').remove();

                const botMsg = document.createElement('div');
                botMsg.className = 'msg bot';
                botMsg.innerHTML = marked.parse(data.resposta);
                chatBox.appendChild(botMsg);

                botMsg.scrollIntoView({ behavior: 'smooth', block: 'start' });

                historico.push({ role: 'user', content: msg });
                historico.push({ role: 'assistant', content: data.resposta });
                if (historico.length > 20) historico = historico.slice(-20);

            } catch (e) {
                document.getElementById('loading').remove();
                const errMsg = document.createElement('div');
                errMsg.className = 'msg bot';
                errMsg.textContent = 'Erro ao conectar. Tente novamente.';
                chatBox.appendChild(errMsg);
            }
        }
    </script>
</body>
</html>
