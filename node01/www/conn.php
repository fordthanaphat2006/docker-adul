<?php
class Database
{
 private $host = 'db';
 private $db = 'pro_db';
 private $user = 'root';
 private $passwd = '1234';

  private $connection;
  private static $_instance;

  public static function getInstance()
  {
    if (!self::$_instance) {
      self::$_instance = new self();
    }
    return self::$_instance;
  }

  private function __construct()
  {
    try {
      $this->connection =  new PDO("mysql:host={$this->host};dbname={$this->db};charset=utf8mb4", $this->user, $this->passwd);
      $this->connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    } catch (PDOException $e) {
      die("Failed to connect to DBconn: ล้มเหลว " . $e->getMessage());
    }
    date_default_timezone_set('Asia/Bangkok');
  }
  public function getConnection()
  {
    return $this->connection;
  }
}
$database = Database::getInstance();
$dbh = $database->getConnection();
?>