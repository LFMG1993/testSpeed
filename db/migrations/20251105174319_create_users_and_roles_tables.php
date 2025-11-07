<?php
declare(strict_types=1);

use Phinx\Migration\AbstractMigration;

final class CreateUsersAndRolesTables extends AbstractMigration
{
    /**
     * Phinx es lo suficientemente inteligente para saber cómo revertir estas acciones.
     */
    public function change(): void
    {
        // --- Tabla de Roles ---
        // Esta tabla almacenará los tipos de usuario (ej: Administrador, Cliente)
        $roles = $this->table('roles');
        $roles->addColumn('nombre_rol', 'string', ['limit' => 50])
            // Un índice único asegura que no haya dos roles con el mismo nombre.
            ->addIndex(['nombre_rol'], ['unique' => true])
            ->create();

        // --- Tabla de Usuarios ---
        // Usamos 'id' => false para poder definir nuestra propia clave primaria.
        $usuarios = $this->table('usuarios', ['id' => false, 'primary_key' => ['id_usuario']]);
        $usuarios
            // `identity` => true crea una columna autoincremental.
            ->addColumn('id_usuario', 'integer', ['identity' => true, 'signed' => false])
            ->addColumn('identificacion', 'string', ['limit' => 20])
            ->addColumn('nombres', 'string', ['limit' => 100])
            ->addColumn('usuario', 'string', ['limit' => 50])
            // La longitud 255 es estándar para almacenar contraseñas hasheadas.
            ->addColumn('contrasena', 'string', ['limit' => 255])
            ->addColumn('email', 'string', ['limit' => 100])
            ->addColumn('telefono', 'string', ['limit' => 20, 'null' => true])
            ->addColumn('rol_id', 'integer', ['signed' => false])
            // Timestamps para auditoría.
            ->addColumn('creado_en', 'timestamp', ['default' => 'CURRENT_TIMESTAMP'])
            ->addColumn('actualizado_en', 'timestamp', ['default' => 'CURRENT_TIMESTAMP', 'update' => 'CURRENT_TIMESTAMP'])
            // Índices para búsquedas rápidas y garantizar unicidad.
            ->addIndex(['identificacion'], ['unique' => true])
            ->addIndex(['usuario'], ['unique' => true])
            ->addIndex(['email'], ['unique' => true])
            // Llave foránea que conecta `usuarios.rol_id` con `roles.id`.
            // 'delete' => 'RESTRICT' previene que se borre un rol si hay usuarios asignados a él.
            ->addForeignKey('rol_id', 'roles', 'id', ['delete'=> 'RESTRICT', 'update'=> 'CASCADE'])
            ->create();
    }
}