<?php

declare(strict_types=1);

use Phinx\Migration\AbstractMigration;

final class CreateFollowersTable extends AbstractMigration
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
        $table = $this->table('followers', ['id' => false, 'primary_key' =>['follower_id', 'following_id']]);
        $table
            ->addColumn('follower_id', 'integer', ['signed' => false, 'null' => false])
            ->addForeignKey('follower_id', 'users', 'id')
            ->addColumn('following_id', 'integer', ['signed' => false, 'null' => false])
            ->addForeignKey('following_id', 'users', 'id')
            ->create();

    }
}
