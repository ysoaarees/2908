<?php

class ModelPessoa {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function createPessoa($pessoa) {
        $stmt = $this->pdo->prepare("INSERT INTO Pessoa (nome, cpf, telefone) VALUES (?, ?, ?)");
        $stmt->execute([$pessoa->getNome(), $pessoa->getCpf(), $pessoa->getTelefone()]);
    }

    public function getPessoas() {
        $stmt = $this->pdo->query("SELECT * FROM Pessoa");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function updatePessoa($pessoa) {
        $stmt = $this->pdo->prepare("UPDATE Pessoa SET nome = ?, cpf = ?, telefone = ? WHERE id = ?");
        $stmt->execute([$pessoa->getNome(), $pessoa->getCpf(), $pessoa->getTelefone(), $pessoa->getId()]);
    }


    public function deletePessoa($id) {
        $stmt = $this->pdo->prepare("DELETE FROM Pessoa WHERE id = ?");
        $stmt->execute([$id]);
    }
}
?>
