<?php 
require_once __DIR__ . '/../config/Database.php';

require_once __DIR__ . '/../models/Cliente.php';

require_once __DIR__ . '/../interfaces/RepositoryInterface.php';

class ClienteRepository implements RepositoryInterface{
    private $conn;

    public function __construct()
    {
        $this->conn = Database::conectar();
    }

    // ------------------ CRIAR --------------------------
    #[Override]
    public function criar($objeto)
    {
        $sql = "INSERT INTO clientes (nome, email, documento) VALUES (:n, :e, :d)";
        // insira nas colunas tal os valores tal
        $stmt = $this->conn->prepare($sql);
        // utiliza a conexao, e prepare o $sql
        $stmt->execute([ // execulte
            ':n' => $objeto->getNome(),
            ':e' => $objeto->getEmail(),
            ':d' => $objeto->getDocumento()
        ]);
    }

    // ----------------------- LISTAR --------------------

    #[Override]
    public function listar()
    {
        $sql = "SELECT * FROM clientes ORDER BY id";
        $stmt = $this->conn->query($sql); // faça uma consulta
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // ----------------------BUSCAR POR ID --------------
    #[Override]
    public function buscarPorId($id)
    {
        $sql = "SELECT * FROM clientes WHERE id = :id";
        $stmt = $this->conn->prepare($sql); // conexao e prepare o $sql
        $stmt->execute([':id' => $id]); // substitui o id pelo que foi recebido
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // ----------------ATUALIZAR -------------------
    #[Override]
    public function atualizar($id, $objeto)
    {
        $sql = "UPDATE clientes SET nome=:n, email=:e, documento=:d WHERE id=:id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([
            ':n' => $objeto->getNome(),
            ':e' => $objeto->getEmail(),
            ':d' => $objeto->getDocumento(),
            ':id' => $id
        ]);
    }

    // ----------------EXCLUIR---------------------
    #[Override]
    public function excluir($id)
    {
        $sql = "DELETE FROM clientes WHERE id=:id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':id' => $id]);
    }
}

?>