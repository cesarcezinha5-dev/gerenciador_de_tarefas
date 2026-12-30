<form method="POST" >
    <input type="hidden" name="id" 
        value =" <?php echo $tarefa->getId(); ?>" />
    <fieldset>
        <label>
            Tarefa:
            <input type="text" name = "nome" 
                value = "<?php echo $tarefa-> getNome(); ?>" />
        </label>
        <label>
            Descrição (Opcional):
            <textarea name="descricao">
                <?php echo $tarefa-> getDescricao(); ?></textarea>
        </label>
        <label>
            Prazo (Opcional):
            <input type = "text" name="prazo"
                value ="<?php echo traduz_data_para_exibir(
                    $tarefa->getPrazo()
                );?>"
            />
        </label>
    <fieldset>
        <legend>
            Prioridade:
        </legend>
        <label>
            <input type="radio" name="prioridade" value="1"
                <?php echo ($tarefa->getPrioridade() == 1) 
                ?'checked'
                : '';
                ?> /> Baixa
            <input type="radio" name="prioridade" value="2"
                <?php echo ($tarefa->getPrioridade() == 2) 
                ?'checked'
                : '';
                ?> /> Média
            <input type="radio" name="prioridade" value="3"
                <?php echo ($tarefa->getPrioridade() == 3) 
                ?'checked'
                : '';
                ?> /> Alta
        </label>
    </fieldset>
        <label>
            Tarefa concluída:
                <input type="checkbox" name="concluida" value="1"
                    <?php  echo ($tarefa-> getConcluida())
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
            <input type="submit" value="<?php echo ($tarefa->getId() > 0)
                ? 'Atualizar'
                : 'Cadastrar'; ?>" class="botao"
            />
    </fieldset>
</form>
