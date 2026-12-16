<?php

declare(strict_types=1);

namespace JulienLinard\Doctrine\Migration;

/**
 * Utilitaires SQL pour les migrations (détection DDL, nettoyage des commentaires).
 */
final class SqlHelper
{
    private const DDL_KEYWORDS = ['CREATE', 'DROP', 'ALTER', 'TRUNCATE', 'RENAME'];

    /**
     * Indique si le SQL contient au moins une instruction DDL.
     * Les commentaires en tête (--, #, blocs C-style) sont ignorés.
     */
    public static function isDdlStatement(string $sql): bool
    {
        $normalized = self::stripLeadingComments($sql);
        if ($normalized === '') {
            return false;
        }

        // Première instruction après commentaires
        if (self::startsWithDdlKeyword($normalized)) {
            return true;
        }

        // Fichiers multi-statements : au moins une requête DDL
        foreach (preg_split('/;\s*/', $normalized) ?: [] as $statement) {
            $statement = self::stripLeadingComments($statement);
            if ($statement !== '' && self::startsWithDdlKeyword($statement)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Retire les commentaires SQL en tête (répété jusqu'au code exécutable).
     */
    public static function stripLeadingComments(string $sql): string
    {
        $sql = ltrim($sql);

        while ($sql !== '') {
            if (str_starts_with($sql, '--') || str_starts_with($sql, '#')) {
                $newline = strpos($sql, "\n");
                $sql = $newline === false ? '' : ltrim(substr($sql, $newline + 1));
                continue;
            }

            if (str_starts_with($sql, '/*')) {
                $end = strpos($sql, '*/');
                if ($end === false) {
                    return '';
                }
                $sql = ltrim(substr($sql, $end + 2));
                continue;
            }

            break;
        }

        return $sql;
    }

    private static function startsWithDdlKeyword(string $sql): bool
    {
        foreach (self::DDL_KEYWORDS as $keyword) {
            if (preg_match('/^' . $keyword . '\b/i', $sql) === 1) {
                return true;
            }
        }

        return false;
    }
}
