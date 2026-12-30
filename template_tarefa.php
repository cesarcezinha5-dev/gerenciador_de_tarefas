<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Gerenciamento de Tarefas</title>
    <link rel="stylesheet" href="tarefas.css"
        type = "text/css" />
</head>
<body>
    <div class="bloco_principal">
        <h1> Tarefa: <?php echo $tarefa ['nome']; ?></h1>
        <p>
            <a href="tarefas.php">
                Voltar para a lista de tarefas
            </a>
        </p>
        <p>
            <strong>Concluída:</strong>
            <?php echo traduz_concluida($tarefa['concluida']);?>
        </p>
        <p>
            <strong>Descrição:</strong>
            <?php echo nl2br($tarefa['descricao']);?>
        </p>
        <p>
            <strong>Prazo:</strong>
            <?php echo traduz_data_para_exibir($tarefa['prazo']);?>
        </p>
        <p>
            <strong>Prioridade:</strong>
            <?php echo traduz_prioridade($tarefa['prioridade']);?>
        </p>

        <h2>Anexos</h2>
        <form action="tarefa.php?id=<?php echo $tarefa['id']; ?>"
            method="post" enctype="multipart/form-data">
        <?php if (count($anexos) > 0) : ?>
            <table>
                <tr>
                    <tH>Arquivo</tH>
                    <tH>Opções</tH>
                </tr>


                <?php foreach ($anexos as $anexo) : ?>
                    <tr>
                        <td><?php echo htmlspecialchars($anexo['arquivo'], ENT_QUOTES, 'UTF-8'); ?></td>
                        <td>
                            <a href="anexos/<?php echo $anexo['arquivo']; ?>">
                                Baixar
                            </a>
                            <a href="remover_anexo.php?id=<?php echo $anexo['id'];?>"> 
                                Remover
                            </a>
                        </td>
                    </tr>       
                <?php endforeach; ?>
            </table>

        <?php else : ?>
            <p>Não há anexos para esta tarefa.</p>
        <?php endif; ?>            
            <fieldset>
                <legend>Novo anexo</legend>

                <input type="hidden"
                    name="tarefa_id"
                    value="<?php echo $tarefa['id']; ?>" />
                <label>
                    <?php if (
                        $tem_erros
                        &&
                        array_key_exists('anexo', $erros_validacao)): ?>
                        <span class="erro">
                            <?php echo $erros_validacao['anexo']; ?>
                        </span>
                    <?php endif; ?>

                    <input type="file" name="anexo" />
                </label>

                <input type="submit" value="Cadastrar" />
            </fieldset>
        </form>    
    </div>
</body>
</html>