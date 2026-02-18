<?php

declare(strict_types=1);

namespace App\Adapter;

use App\Connection\DatabaseConnection;

class DatabaseAdapter
{
    public function execute(string $sql, array $params = []): void
    {
        DatabaseConnection::getInstance()
            ->prepare($sql)
            ->execute($params);
    }
}
