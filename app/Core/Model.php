<?php
namespace App\Core;

use PDO;

/**
 * Base Model Class
 */
abstract class Model {
    protected static string $table = '';
    protected static string $primaryKey = 'id';

    protected static function db(): ?PDO {
        return Database::getConnection();
    }

    public static function connection(): ?PDO {
        return static::db();
    }

    public static function all(string $orderBy = 'id DESC'): array {
        $db = static::db();
        if (!$db) return [];
        try {
            $stmt = $db->query("SELECT * FROM " . static::$table . " ORDER BY " . $orderBy);
            return $stmt->fetchAll();
        } catch (\Exception $e) {
            return [];
        }
    }

    public static function find($id): ?array {
        $db = static::db();
        if (!$db) return null;
        try {
            $stmt = $db->prepare("SELECT * FROM " . static::$table . " WHERE " . static::$primaryKey . " = ? LIMIT 1");
            $stmt->execute([$id]);
            $res = $stmt->fetch();
            return $res ?: null;
        } catch (\Exception $e) {
            return null;
        }
    }

    public static function where(string $column, $value, string $operator = '='): array {
        $db = static::db();
        if (!$db) return [];
        try {
            $sanitizedCol = preg_replace('/[^a-zA-Z0-9_]/', '', $column);
            $validOperators = ['=', '!=', '<>', '<', '>', '<=', '>=', 'LIKE', 'NOT LIKE'];
            $op = strtoupper(trim($operator));
            if (!in_array($op, $validOperators)) {
                $op = '=';
            }
            $stmt = $db->prepare("SELECT * FROM " . static::$table . " WHERE `{$sanitizedCol}` {$op} ?");
            $stmt->execute([$value]);
            return $stmt->fetchAll();
        } catch (\Exception $e) {
            return [];
        }
    }

    public static function firstWhere(string $column, $value) {
        $results = static::where($column, $value);
        return $results[0] ?? null;
    }

    public static function create(array $data): ?int {
        $db = static::db();
        if (!$db) return null;
        try {
            $columns = implode(', ', array_map(fn($col) => "`$col`", array_keys($data)));
            $placeholders = implode(', ', array_fill(0, count($data), '?'));
            $sql = "INSERT INTO " . static::$table . " ({$columns}) VALUES ({$placeholders})";
            $stmt = $db->prepare($sql);
            $stmt->execute(array_values($data));
            return (int) $db->lastInsertId();
        } catch (\Exception $e) {
            error_log("Model create error: " . $e->getMessage());
            return null;
        }
    }

    public static function update($id, array $data): bool {
        $db = static::db();
        if (!$db) return false;
        try {
            $setClauses = [];
            foreach (array_keys($data) as $col) {
                $setClauses[] = "`{$col}` = ?";
            }
            $sql = "UPDATE " . static::$table . " SET " . implode(', ', $setClauses) . " WHERE " . static::$primaryKey . " = ?";
            $values = array_values($data);
            $values[] = $id;
            $stmt = $db->prepare($sql);
            return $stmt->execute($values);
        } catch (\Exception $e) {
            error_log("Model update error: " . $e->getMessage());
            return false;
        }
    }

    public static function delete($id): bool {
        $db = static::db();
        if (!$db) return false;
        try {
            $stmt = $db->prepare("DELETE FROM " . static::$table . " WHERE " . static::$primaryKey . " = ?");
            return $stmt->execute([$id]);
        } catch (\Exception $e) {
            error_log("Model delete error: " . $e->getMessage());
            return false;
        }
    }

    public static function count(string $where = '', array $params = []): int {
        $db = static::db();
        if (!$db) return 0;
        try {
            $sql = "SELECT COUNT(*) FROM " . static::$table . ($where ? " WHERE " . $where : "");
            $stmt = $db->prepare($sql);
            $stmt->execute($params);
            return (int) $stmt->fetchColumn();
        } catch (\Exception $e) {
            return 0;
        }
    }
}
