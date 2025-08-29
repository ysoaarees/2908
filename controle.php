<?php
include_once '../classes/Pessoa.php';
include_once '../model/ModelPessoa.php';
include_once '../config.php';

class ControlePessoa {

    private $model;

    public function __construct($pdo) {
        $this->model = new ModelPessoa($pdo);
    }

    public function cadastrar() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nome = $_POST['nome'];
            $cpf = $_POST['cpf'];
            $telefone = $_POST['telefone'];

            if (empty($nome) || empty($cpf) || empty($telefone)) {
                echo "Por favor, preencha todos os campos.";
                return;
            }

            $pessoa = new Pessoa($nome, $cpf, $telefone);
            $this->model->createPessoa($pessoa);
            echo "Pessoa cadastrada com sucesso!";
        }
    }

    public function listar() {
        $pessoas = $this->model->getPessoas();
        include '../view/formularioCadastro.php';
    }

    public function atualizar($id) {
    }

    public function deletar($id) {
        $this->model->deletePessoa($id);
        echo "Pessoa excluída com sucesso!";
    }
}
?>
