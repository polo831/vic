<?php 
/**
 * Conexión con la Base de Datos (Patrón Singleton)
 */
class DataBase
{
    private static $host;
    private static $dbname;
    private static $dbuser;
    private static $dbpass;

    private static $instance = null; // Instancia única de PDO
    private static $error;
    public static $numRows;

    private function __construct() {}

    public static function connection()
    {
        if (self::$instance !== null) {
            return self::$instance;
        }

        self::$host   = $_ENV['DB_HOST'] ?? 'localhost';
        self::$dbname = $_ENV['DB_NAME'] ?? 'nova2';
        self::$dbuser = $_ENV['DB_USER'] ?? 'root';
        self::$dbpass = $_ENV['DB_PASS'] ?? '';

        $dsn = "mysql:host=" . self::$host . ";dbname=" . self::$dbname . ";charset=utf8mb4";
        $opciones = [
            PDO::ATTR_PERSISTENT         => false,
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_OBJ,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];

        try {
            self::$instance = new PDO($dsn, self::$dbuser, self::$dbpass, $opciones);
            self::$instance->exec("SET time_zone = '-03:00';");
            return self::$instance;
        } catch (PDOException $e) {
            self::$error = $e->getMessage();
            throw new PDOException("Error de conexión a la base de datos: " . $e->getMessage());
        }
    }

    public static function lastInsertId()
    {
        return self::connection()->lastInsertId();
    }

    public static function beginTransaction()
    {
        return self::connection()->beginTransaction();
    }

    public static function commit()
    {
        return self::connection()->commit();
    }

    public static function rollBack()
    {
        if (self::connection()->inTransaction()) {
            return self::connection()->rollBack();
        }
        return false;
    }

    public static function query($sql, $params = [])
    {
        $statement = static::connection()->prepare($sql);
        $statement->execute($params);
        return $statement->fetchAll(PDO::FETCH_OBJ);
    }

    public static function execute($sql, $params = [])
    {
        $statement = static::connection()->prepare($sql);
        return $statement->execute($params);
    }

    public static function getRecords($sql, $params = [])
    {
        $result = ['status' => true, 'resultado' => []];
        try {
            $statement = static::connection()->prepare($sql);
            $statement->execute($params);
            $result['resultado'] = $statement->fetchAll(PDO::FETCH_OBJ);
        } catch (Exception $e) {
            $result['status'] = false;
            $result['resultado'] = $e->getMessage();
        }
        return $result;
    }

    public static function getRecord($sql, $params = [])
    {
        $statement = static::connection()->prepare($sql);
        $statement->execute($params);
        return $statement->fetch(PDO::FETCH_OBJ);
    }

    public static function rowCount($sql, $params = [])
    {
        try {
            $statement = static::connection()->prepare($sql);
            $statement->execute($params);
            return $statement->rowCount();
        } catch (Exception $e) {
            return false;
        }
    }

    public static function getColumnsNames($table)
    {
        $sql = "SELECT column_name
                FROM information_schema.columns
                WHERE table_schema = DATABASE()
                  AND table_name = :table";
        $statement = static::connection()->prepare($sql);
        $statement->execute([':table' => $table]);
        return $statement->fetchAll(PDO::FETCH_OBJ);
    }
}