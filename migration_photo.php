<?php
define('BASE_PATH', __DIR__);
// config is in current_dir/config/config.php or similar.
// check if config/config.php exists, else try app/config/config.php
if (file_exists(BASE_PATH . '/app/config/config.php')) {
    require_once BASE_PATH . '/app/config/config.php';
} elseif (file_exists(BASE_PATH . '/config/config.php')) {
    require_once BASE_PATH . '/config/config.php';
} else {
    die("Config file not found!");
}

require_once BASE_PATH . '/app/core/Database.php';

class Migration
{
    private $db;

    public function __construct()
    {
        $this->db = new Database;
    }

    public function up()
    {
        try {
            // Check if column exists first to avoid error? 
            // Or just try add. 
            // ALTER TABLE ... ADD COLUMN ...
            $query = "ALTER TABLE siswa ADD COLUMN foto VARCHAR(255) DEFAULT 'default.jpg' AFTER email";
            $this->db->query($query);
            $this->db->execute();
            echo "Migration successful: Column 'foto' added.";
        } catch (PDOException $e) {
            // Error code for duplicate column is 1060 (42S21)
            // But just echoing error is fine.
            echo "Migration result: " . $e->getMessage();
        }
    }
}

$migration = new Migration();
$migration->up();
