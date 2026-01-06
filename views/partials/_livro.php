<div class="p-2 rounded border-stone-800 border-2 bg-stone-900">

    <div class="flex gap-2">

        <div class="w-1/3">
            <img src="<?= $livro->imagem ?>" class="w-25 rounded"></img>
        </div>

        <div class="flex flex-col gap-1">

            <a href="/livro?id=<?= $livro->id ?>" class="font-semibold hover:underline"><?= $livro->titulo ?></a>
            <div class="text-xs italic">Autor: <?= $livro->autor ?></div>
            <div class="text-xs italic"><?= str_repeat("⭐", $livro->nota_avaliacao) ?>(<?= $livro->count_avaliacoes ?> Avaliacoes )</div>

        </div>

    </div>

    <div class="text-sm"><?= $livro->descricao ?></div>

</div>