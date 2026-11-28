
<?php

try {
    require_once __DIR__ . '/config/database.php';

    $pdo = Database::conectar();

    echo "Conexao com o banco realizada com sucesso!";

} catch (Throwable $e) {

    echo "Erro na conexao: " . $e->getMessage();

}
