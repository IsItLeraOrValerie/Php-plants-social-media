<?php

declare(strict_types=1);

use Phinx\Migration\AbstractMigration;

final class CreatePostImages extends AbstractMigration
{
    /**
     * Change Method.
     *
     * Write your reversible migrations using this method.
     *
     * More information on writing migrations is available here:
     * https://book.cakephp.org/phinx/0/en/migrations.html#the-change-method
     *
     * Remember to call "create()" or "update()" and NOT "save()" when working
     * with the Table class.
     */
    public function change(): void
    {
        $table = $this->table('post_images');
        $table
            ->addColumn('image_path', 'string', ['null' => false])
            ->addColumn('post_id', 'integer', ['signed' => false, 'null' => false])
            ->addForeignKey('post_id', 'posts', 'id')
            ->addColumn('created_at', 'datetime', ['null' => false, 'default' => 'CURRENT_TIMESTAMP'])
            ->addColumn('deleted_at', 'datetime', ['null' => true])
            ->create();
    }
}
