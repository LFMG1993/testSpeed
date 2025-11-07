<?php

declare(strict_types=1);

use Phinx\Migration\AbstractMigration;

final class CreateTestResultsTable extends AbstractMigration
{
    public function change(): void
    {
        $this->table('test_results')
            ->addColumn('anonymous_user_id', 'string', ['limit' => 32])
            ->addColumn('ping_ms', 'integer', ['null' => true])
            ->addColumn('download_mbps', 'decimal', ['precision' => 10, 'scale' => 2, 'null' => true])
            ->addColumn('upload_mbps', 'decimal', ['precision' => 10, 'scale' => 2, 'null' => true])
            ->addColumn('ip_address', 'string', ['limit' => 45, 'null' => true])
            ->addColumn('user_agent', 'text', ['null' => true])
            ->addColumn('created_at', 'timestamp', ['default' => 'CURRENT_TIMESTAMP'])
            ->addIndex(['anonymous_user_id'])
            ->create();
    }
}
