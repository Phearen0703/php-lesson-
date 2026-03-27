<?php
include_once dirname(__DIR__) . "/config/database.php";

class Migration {
    public $conn;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }
}


const CREATE_TABLE_USERS = "CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    username VARCHAR(255) NOT NULL UNIQUE, 
    password VARCHAR(255) NOT NULL,
    avatar VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";


$admin_pass = password_hash('admin123', PASSWORD_BCRYPT);
$insert_admin = "INSERT IGNORE INTO users (name, username, password) 
                 VALUES ('Admin User', 'admin', '$admin_pass')";


const CREATE_TABLE_DEPARTEMENTS = "CREATE TABLE IF NOT EXISTS departements(
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL UNIQUE,
    description TEXT
)";

const CREATE_TABLE_COURSES = "CREATE TABLE IF NOT EXISTS courses(
id INT AUTO_INCREMENT PRIMARY KEY,
course_code VARCHAR(50) NOT NULL UNIQUE,
name VARCHAR(255) NOT NULL,
credits INT NOT NULL,
departement_id INT,
created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
FOREIGN KEY (departement_id) REFERENCES departements(id) ON DELETE SET NULL

)";

$migration = new Migration();

try {

    $migration->conn->exec(CREATE_TABLE_USERS);
    echo "Table 'users' created or already exists.<br>";

    $migration->conn->exec(CREATE_TABLE_DEPARTEMENTS);
    echo "Table 'departements' created or already exists.<br>";
    $migration->conn->exec(CREATE_TABLE_COURSES);
    echo "Table 'courses' created or already exists.<br>";



    $migration->conn->exec($insert_admin);
    echo "Default admin user checked/inserted.<br>";

    echo "<strong>Migration completed successfully.</strong>";
} catch (PDOException $e) {
    echo "Migration failed: " . $e->getMessage();
}
?>