<?php

require "banco.php";
require "conif.php";

remover_tarefa($conexao, $_GET['id']);

header('Location: tarefas.php');


?>