<form method="post" action="<?php echo ($tarefa['id'] > 0) ? 'editar.php' : 'tarefas.php'; ?>">
    <input type="hidden" name="id" 
        value = <?php echo $tarefa['id']; ?> >
    <fieldset>
        <legend>
            Nova tarefa
        </legend>
        <label>
            Tarefa:
            <input type="text" name = "nome" 
                value = <?php echo $tarefa['nome']; ?> >
            <?php if (isset($erros_validacao['nome'])) : ?>
                <span class="erro"><?php echo $erros_validacao['nome']; ?></span>
            <?php endif; ?>
        </label>
        <label>
            Descrição (Opcional):
            <textarea name="descricao"><?php echo $tarefa['descricao']; ?></textarea>
        </label>
        <label>
            Prazo (Opcional):
            <?php
            if ($tem_erros
                && array_key_exists('prazo', $erros_validacao)) : ?>
                 <span class = "erro">
                    <?php echo $erros_validacao['prazo']; ?>
                </span>
            <?php endif ; ?>
            <input type="text" name="prazo" value = 
                "<?php echo isset($erros_validacao['prazo'])
                    ? $tarefa['prazo']
                    : traduz_data_para_exibir($tarefa['prazo']); ?>"
            />
        </label>
    <fieldset>
        <legend>
            Prioridade:
        </legend>
        <label>
            <input type="radio" name="prioridade" value="1"
                <?php echo ($tarefa['prioridade'] == 1) 
                ?'checked'
                : '';
                ?> /> Baixa
            <input type="radio" name="prioridade" value="2"
                <?php echo ($tarefa['prioridade'] == 2) 
                ?'checked'
                : '';
                ?> /> Média
            <input type="radio" name="prioridade" value="3"
                <?php echo ($tarefa['prioridade'] == 3) 
                ?'checked'
                : '';
                ?> /> Alta
        </label>
    </fieldset>
        <label>
            Tarefa concluída:
                <input type="checkbox" name="concluida" value="1"
                    <?php  echo ($tarefa['concluida'] == 1)
                    ? 'checked'
                    : ''; ?> 
                    />
        </label>
    <?php if ($tarefa['id'] > 0): ?>
        <label>
            Lembrete por e-mail:
            <input type="checkbox"
                name="lembrete"
                value="1"
                <?php echo (
                    isset($tarefa['lembrete'])
                    && $tarefa['lembrete'] == 1
                ) ? 'checked' : ''; ?> />
        </label>
    <?php endif; ?>
        </label>
            <input type="submit" value="<?php echo ($tarefa['id'] > 0)
                ? 'Atualizar'
                : 'Cadastrar'; ?>"
            />
    </fieldset>
</form>
