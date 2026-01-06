<div class="mt-6 grid grid-cols-2 gap-2">

    <div class="border border-stone-700 rounded">

        <h1 class="border-b border-stone-700 text-stone-400 font-bold px-4 py-2">Login</h1>

        <form class="p-4 space-y-4" method="post">

            <?php if ($validacoes = flash()->get('validacoes_login')): ?>
                <div class="border-stone-800 bg-red-900 text-white-400 px-4 py-1 rounded-md border-2 text-sm font-bold">
                    <ul>
                        <li>Atencao nos seguintes erros:</li>
                        <?php foreach ($validacoes as $validacao): ?>
                            <li><?= $validacao ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <div class="flex flex-col">

                <label class="text-stone-400 mb-1">Email</label>

                <input

                    type="email"

                    name="email"

                    class="border-stone-800 border-2 rounded-md bg-stone-900 text-sm focus:outline-none px-2 py-1">

            </div>

            <div class="flex flex-col">

                <label class="text-stone-400 mb-1">Senha</label>

                <input

                    type="password"

                    name="senha"

                    class="border-stone-800 border-2 rounded-md bg-stone-900 text-sm focus:outline-none px-2 py-1">

            </div>

            <button type="submit" class="border-stone-800 bg-stone-900 text-stone-400 px-4 py-1 rounded-md border-2 hover:bg-stone-700">Logar</button>

        </form>

    </div>

    <div class="border border-stone-700 rounded">

        <h1 class="border-b border-stone-700 text-stone-400 font-bold px-4 py-2">Crie sua Conta</h1>

        <form class="p-4 space-y-4" method="POST" action="registro">

            <?php if ($validacoes = flash()->get('validacoes_registro')): ?>
                <div class="border-stone-800 bg-red-900 text-white-400 px-4 py-1 rounded-md border-2 text-sm font-bold">
                    <ul>
                        <li>Atencao nos seguintes erros:</li>
                        <?php foreach ($validacoes as $validacao): ?>
                            <li><?= $validacao ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <div class="flex flex-col">

                <label class="text-stone-400 mb-1">Nome</label>

                <input

                    type="text"

                    name="nome"

                    class="border-stone-800 border-2 rounded-md bg-stone-900 text-sm focus:outline-none px-2 py-1">

            </div>

            <div class="flex flex-col">

                <label class="text-stone-400 mb-1">Email</label>

                <input

                    type="text"

                    name="email"

                    class="border-stone-800 border-2 rounded-md bg-stone-900 text-sm focus:outline-none px-2 py-1">

            </div>

            <div class="flex flex-col">

                <label class="text-stone-400 mb-1">Confirme seu Email</label>

                <input

                    type="email"

                    name="email_confirmacao"

                    class="border-stone-800 border-2 rounded-md bg-stone-900 text-sm focus:outline-none px-2 py-1">

            </div>

            <div class="flex flex-col">

                <label class="text-stone-400 mb-1">Senha</label>

                <input

                    type="password"

                    name="senha"

                    class="border-stone-800 border-2 rounded-md bg-stone-900 text-sm focus:outline-none px-2 py-1">

            </div>

            <button type="reset" class="border-stone-800 bg-stone-900 text-stone-400 px-4 py-1 rounded-md border-2 hover:bg-red-500">Cancelar</button>
            <button type="submit" class="border-stone-800 bg-stone-900 text-stone-400 px-4 py-1 rounded-md border-2 hover:bg-green-500 hover:text-white">Cadastrar</button>

        </form>

    </div>
</div>