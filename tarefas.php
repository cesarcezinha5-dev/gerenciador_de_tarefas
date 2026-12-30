<?php session_start(); 
require "config.php";
require "banco.php";
require "ajudantes.php";

$exibir_tabela = true;  

$tem_erros = false;
$erros_validacao = [];
$tarefa = [
    'id' => 0,
    'nome' => '',
    'descricao' => '',
    'prazo' => '',
    'prioridade' => 1,
    'concluida' => ''
];   

    global $tem_erros, $erros_validacao, $tarefa;

    $tem_erros = false;
    $erros_validacao = [];
    if (tem_post()) {
        $tarefa = [
            'id'=> 0,
            'nome'=> $_POST['nome']?? '',
            'descricao' => $_POST['descricao'] ?? '',
            'prazo'=>  $_POST['prazo'] ?? '',
            'prioridade' => $_POST['prioridade'] ?? 1,
            'concluida' => isset($_POST['concluida']) ? 1 : 0
        ];

        if (strlen($tarefa['nome']) == 0) {
            $tem_erros = true;
            $erros_validacao['nome'] = 'O nome da tarefa é obrigatório';
        } 
        
        if (array_key_exists('descricao', $_POST)){
            $tarefa['descricao'] = $_POST['descricao'];
        }

        if (array_key_exists('prazo', $_POST) 
            && strlen($_POST['prazo']) > 0) {
            if (validar_data($_POST['prazo'])){
                $tarefa['prazo'] =
                traduz_data_para_banco($_POST['prazo']);
            }else{
                $tem_erros = true;
                $erros_validacao['prazo'] =
                'O prazo não é uma data válida';
            }
        }
        
        if (array_key_exists('concluida', $_POST)) {
            $tarefa['concluida'] = 1;
        }
        
        if (! $tem_erros) {
        gravar_tarefa($conexao, $tarefa);
            header('Location: tarefas.php');
            die();
        }
            
            
        $_SESSION['lista_tarefas'][] = $tarefa;
    }


$lista_tarefas = buscar_tarefas($conexao);

require "template.php";
?>


    

