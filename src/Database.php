<?php

declare(strict_types=1);

namespace App;

use PDO;
use PDOException;
use RuntimeException;

/**
 * Conexión única (singleton) a SQLite mediante PDO.
 */
final class Database
{
    private static ?PDO $pdo = null;

    public static function connection(): PDO
    {
        if (self::$pdo instanceof PDO) {
            return self::$pdo;
        }

        $path = (string) config('database.path');
        $dir = dirname($path);
        if (!is_dir($dir)) {
            mkdir($dir, 0775, true);
        }

        try {
            $pdo = new PDO('sqlite:' . $path);
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
            $pdo->exec('PRAGMA foreign_keys = ON');
            $pdo->exec('PRAGMA journal_mode = WAL');
        } catch (PDOException $e) {
            throw new RuntimeException('No se pudo abrir la base de datos: ' . $e->getMessage(), 0, $e);
        }

        self::$pdo = $pdo;
        return self::$pdo;
    }

    public static function query(string $sql, array $params = []): \PDOStatement
    {
        $stmt = self::connection()->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    }

    public static function all(string $sql, array $params = []): array
    {
        return self::query($sql, $params)->fetchAll();
    }

    public static function first(string $sql, array $params = []): ?array
    {
        $row = self::query($sql, $params)->fetch();
        return $row === false ? null : $row;
    }

    public static function execute(string $sql, array $params = []): bool
    {
        return self::query($sql, $params)->rowCount() >= 0;
    }

    public static function lastId(): int
    {
        return (int) self::connection()->lastInsertId();
    }

    /**
     * Garantiza columnas recientes en la tabla products para bases SQLite ya existentes.
     */
    public static function ensureProductColumns(): void
    {
        self::ensureSchema();
    }

    /**
     * Garantiza columnas y ajustes recientes en bases SQLite ya existentes sin perder datos.
     */
    public static function ensureSchema(): void
    {
        static $checked = false;
        if ($checked) {
            return;
        }
        $checked = true;

        $productCols = array_column(self::all('PRAGMA table_info(products)'), 'name');
        if (!in_array('category', $productCols, true)) {
            self::connection()->exec("ALTER TABLE products ADD COLUMN category TEXT DEFAULT ''");
        }
        if (!in_array('in_stock', $productCols, true)) {
            self::connection()->exec('ALTER TABLE products ADD COLUMN in_stock INTEGER NOT NULL DEFAULT 1');
        }

        $benefitCols = array_column(self::all('PRAGMA table_info(benefits)'), 'name');
        if (!in_array('image', $benefitCols, true)) {
            self::connection()->exec('ALTER TABLE benefits ADD COLUMN image TEXT');
        }
        if (!in_array('link', $benefitCols, true)) {
            self::connection()->exec("ALTER TABLE benefits ADD COLUMN link TEXT DEFAULT ''");
        }
        if (!in_array('active', $benefitCols, true)) {
            self::connection()->exec('ALTER TABLE benefits ADD COLUMN active INTEGER NOT NULL DEFAULT 1');
        }
    }
}
