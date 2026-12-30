<?php

require "config.php";
include "banco.php";
include "ajudantes.php";

$tem_erros = false;
$erros_validacao = [];

if (array_key_exists('id', $_GET)) {
    $tarefa_id = $_GET['id'];
} else {
    header('Location: tarefas.php');
    die();
}

$tarefa = buscar_tarefa($conexao, $tarefa_id);

if(!is_array($tarefa)) {
    http_response_code(404);
    echo "Tarefa não encontrada.";
    die();

}

$tem_erros = false;
$erros_validacao = array();

if (tem_post()){
    $tarefa_id = $_POST['tarefa_id'];

    if (! array_key_exists('anexo', $_FILES)) {
        $tem_erros = true;
        $erros_validacao['anexo'] = 'Você deve selecionar um arquivo para anexar';
    }else{
        if (tratar_anexo ($_FILES['anexo'])) {
            $nome = $_FILES['anexo']['name'];
            $anexo = [
                'tarefa_id'=> $tarefa_id,
                'nome'=> substr($nome, 0,-4),
                'arquivo'=> $nome,
            ];
        } else{
            $tem_erros = true;
            $erros_validacao['anexo'] = 'Envie anexos no formato ZIP ou PDF';
        }
}

    if (! $tem_erros) {
        gravar_anexo($conexao, $anexo);

        if(
            array_key_exists('lembrete', $_POST)&& $_POST['lembrete'] == '1'
        ){
        enviar_email($tarefa);
    }

    header ('Location: tarefas.php');
    die();
}
}

$tarefa = buscar_tarefa($conexao, $tarefa_id);

$anexos = buscar_anexos($conexao, $tarefa_id);

include "template_tarefa.php";

?>