<?php

declare(strict_types=1);

namespace JulienLinard\Doctrine\Tests\Doctrine;

use JulienLinard\Doctrine\Migration\SqlHelper;
use PHPUnit\Framework\TestCase;

final class SqlHelperTest extends TestCase
{
    public function testDetectsDdlWithoutComments(): void
    {
        self::assertTrue(SqlHelper::isDdlStatement('CREATE TABLE users (id INT);'));
        self::assertTrue(SqlHelper::isDdlStatement('ALTER TABLE users ADD COLUMN name VARCHAR(255);'));
        self::assertFalse(SqlHelper::isDdlStatement('INSERT INTO users (id) VALUES (1);'));
        self::assertFalse(SqlHelper::isDdlStatement('SELECT * FROM users;'));
    }

    public function testDetectsDdlAfterLineComments(): void
    {
        $sql = <<<'SQL'
-- Migration nécessaire à la fonctionnalité "Remember Me".
CREATE TABLE IF NOT EXISTS `remember_tokens` (
    `id` INT AUTO_INCREMENT PRIMARY KEY
) ENGINE=InnoDB;
SQL;

        self::assertTrue(SqlHelper::isDdlStatement($sql));
    }

    public function testDetectsDdlAfterBlockComments(): void
    {
        $sql = "/* initial schema */\nCREATE TABLE projects (id INT);";
        self::assertTrue(SqlHelper::isDdlStatement($sql));
    }

    public function testDetectsDdlAfterMultipleLeadingComments(): void
    {
        $sql = <<<'SQL'
-- Auth profile
# generated
/* keep */
CREATE TABLE users (id INT);
SQL;

        self::assertTrue(SqlHelper::isDdlStatement($sql));
    }

    public function testStripLeadingComments(): void
    {
        $sql = "-- note\nCREATE TABLE t (id INT);";
        self::assertSame(
            'CREATE TABLE t (id INT);',
            SqlHelper::stripLeadingComments($sql)
        );
    }
}
