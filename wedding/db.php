<?php
// SQLite/PDO Connection wrapper for Wedding Management System

// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

try {
    $db_path = __DIR__ . '/wedding.db';
    $con = new PDO('sqlite:' . $db_path);
    $con->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $con->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}

/**
 * Result Set Wrapper to mimic mysqli_result
 */
class SQLiteResult {
    private $rows;
    private $index = 0;
    public $num_rows = 0;

    public function __construct($stmt) {
        if ($stmt instanceof PDOStatement) {
            $this->rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
            $this->num_rows = count($this->rows);
        } else {
            $this->rows = [];
            $this->num_rows = 0;
        }
    }

    public function fetch_assoc() {
        if ($this->index < $this->num_rows) {
            return $this->rows[$this->index++];
        }
        return null;
    }
}

/**
 * Custom database functions to replace mysqli_
 */
function db_connect($host, $user, $pass, $db) {
    global $con;
    return $con;
}

function db_query($link, $query) {
    try {
        $query = trim($query);
        // Basic MySQL to SQLite translation for common issues
        $query = str_ireplace('int(11)', 'INTEGER', $query);
        $query = str_ireplace('AUTO_INCREMENT', 'AUTOINCREMENT', $query);
        
        $stmt = $link->query($query);
        
        if (stripos($query, 'SELECT') === 0 || stripos($query, 'SHOW') === 0) {
            return new SQLiteResult($stmt);
        }
        return true;
    } catch (Exception $e) {
        error_log("SQL Error: " . $e->getMessage() . " in query: " . $query);
        return false;
    }
}

function db_fetch_array($result) {
    if ($result instanceof SQLiteResult) {
        return $result->fetch_assoc();
    }
    return false;
}

function db_num_rows($result) {
    if ($result instanceof SQLiteResult) {
        return $result->num_rows;
    }
    return 0;
}

function db_insert_id($link) {
    return $link->lastInsertId();
}

function db_error($link) {
    $info = $link->errorInfo();
    return isset($info[2]) ? $info[2] : '';
}
?>
