<?php

declare(strict_types=1);

use Phinx\Seed\AbstractSeed;

class RoleSeeder extends AbstractSeed
{

    public function run(): void
    {
        $this->execute('SET FOREIGN_KEY_CHECKS=0');

        $roles = $this->table('roles');
        $roles->truncate();
        $data = [
            [
                'id' => 1,
                'nombre_rol' => 'Administrador'
            ],
            [
                'id' => 2,
                'nombre_rol' => 'Cliente'
            ]
        ];
        $roles->insert($data)->saveData();
        $this->execute('SET FOREIGN_KEY_CHECKS=1');
    }
}
