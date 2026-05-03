<?php

class Database
{
    private PDO $pdo;

    public function __construct(string $dsn, string $username, string $password)
    {
        $this->pdo = new PDO($dsn, $username, $password);
        $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $this->pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    }

    public function Execute($sql)
    {
        return $this->pdo->exec($sql);
    }

    public function Fetch($sql)
    {
        $statement = $this->pdo->query($sql);
        return $statement->fetchAll();
    }

    public function Read($table, $id)
    {
        $statement = $this->pdo->prepare('SELECT * FROM ' . $this->identifier($table) . ' WHERE id = :id');
        $statement->execute(['id' => $id]);
        return $statement->fetch();
    }

    private function identifier(string $value): string
    {
        if (!preg_match('/^[A-Za-z_][A-Za-z0-9_]*$/', $value)) {
            throw new InvalidArgumentException('Invalid SQL identifier: ' . $value);
        }

        return $value;
    }
}
