<?php
// ============================================================
// TRY ERP - Database (PDO Wrapper)
// ============================================================

namespace App\Core;

class Database
{
    private $pdo;
    private $statement;
    private $config;

    public function __construct()
    {
        $this->config = require CONFIG_PATH . DS . 'database.php';
        $this->connect();
    }

    private function connect()
    {
        $dsn = "mysql:host={$this->config['host']};port={$this->config['port']};dbname={$this->config['database']};charset={$this->config['charset']}";

        try {
            $this->pdo = new \PDO($dsn, $this->config['username'], $this->config['password'], $this->config['options']);
        } catch (\PDOException $e) {
            $this->handleError($e);
        }
    }

    public function query($sql, $params = [])
    {
        try {
            $this->statement = $this->pdo->prepare($sql);
            $this->statement->execute($params);
            return $this;
        } catch (\PDOException $e) {
            $this->handleError($e, $sql, $params);
        }
    }

    public function fetch()
    {
        return $this->statement->fetch(\PDO::FETCH_OBJ);
    }

    public function fetchAll()
    {
        return $this->statement->fetchAll(\PDO::FETCH_OBJ);
    }

    public function fetchColumn($column = 0)
    {
        return $this->statement->fetchColumn($column);
    }

    public function rowCount()
    {
        return $this->statement->rowCount();
    }

    public function lastInsertId()
    {
        return $this->pdo->lastInsertId();
    }

    public function beginTransaction()
    {
        return $this->pdo->beginTransaction();
    }

    public function commit()
    {
        return $this->pdo->commit();
    }

    public function rollback()
    {
        return $this->pdo->rollBack();
    }

    public function inTransaction()
    {
        return $this->pdo->inTransaction();
    }

    public function getPdo()
    {
        return $this->pdo;
    }

    private function handleError(\PDOException $e, $sql = null, $params = [])
    {
        $message = $e->getMessage() . "\n";
        if ($sql) {
            $message .= "SQL: {$sql}\n";
            if (!empty($params)) {
                $message .= "Params: " . json_encode($params) . "\n";
            }
        }

        error_log($message, 3, LOG_PATH . DS . 'sql.log');

        if (config('app.debug')) {
            throw $e;
        } else {
            die('A database error occurred. Please try again later.');
        }
    }
}
