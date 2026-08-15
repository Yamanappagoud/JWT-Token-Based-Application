<?php
// sql.php - PDO wrapper functions

function get_pdo() {
    $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ];
    return new PDO(DB_DSN, DB_USER, DB_PASS, $options);
}

/**
 * Prepare and execute a statement, returns PDOStatement
 *
 * @param PDO $pdo
 * @param string $query
 * @param array $params
 * @return PDOStatement
 */
function prepareAndExecute(PDO $pdo, string $query, array $params = []): PDOStatement {
    $stmt = $pdo->prepare($query);
    $stmt->execute($params);
    return $stmt;
}
