<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TreinaDev | Init vs Clone</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;700&display=swap');
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-slate-900 text-white p-8">

    <main class="max-w-4xl mx-auto space-y-10">
        <header class="text-center">
            <h1 class="text-3xl font-bold text-violet-500 uppercase tracking-widest">O Grande Dilema: Init ou Clone?</h1>
            <p class="text-slate-400 mt-2">Evite o erro de criar repositórios dentro de repositórios.</p>
        </header>

        <section class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <div class="bg-slate-800 p-8 rounded-3xl border border-red-500/30">
                <h3 class="text-xl font-bold mb-4 text-red-400">git init</h3>
                <p class="text-sm text-slate-400 leading-relaxed mb-6">
                    <b>Quando usar:</b> Você começou um código na mão, na VPS, e quer que ele vire um projeto Git. <br><br>
                    <b>O erro:</b> Usar na pasta raiz de projetos. Isso "trava" a pasta inteira.
                </p>
                <div class="bg-slate-950 p-4 rounded-xl font-mono text-xs text-red-300">
                    # Use apenas dentro da pasta final do código!
                </div>
            </div>

            <div class="bg-slate-800 p-8 rounded-3xl border border-green-500/30 shadow-lg shadow-green-500/5">
                <h3 class="text-xl font-bold mb-4 text-green-400">git clone</h3>
                <p class="text-sm text-slate-400 leading-relaxed mb-6">
                    <b>Quando usar:</b> O código já está no GitHub (Ex: Juridico-PHP). Você só quer trazer ele para a VPS.<br><br>
                    <b>A vantagem:</b> Já vem configurado, conectado e pronto para uso.
                </p>
                <div class="bg-slate-950 p-4 rounded-xl font-mono text-xs text-green-300">
                    # O padrão para Deploys Profissionais.
                </div>
            </div>
        </section>

        <article class="bg-violet-600/10 border border-violet-500/50 p-6 rounded-2xl">
            <h4 class="font-bold text-violet-400 flex items-center gap-2 mb-2 italic">
                <i class="fa-solid fa-triangle-exclamation"></i> Regra de Ouro da Precifex
            </h4>
            <p class="text-xs text-slate-300">
                Se o projeto já existe no GitHub da empresa, <b>NUNCA</b> use <code>git init</code> na VPS. Vá direto para o <b>clone</b>.
            </p>
        </article>
    </main>

</body>
</html>
