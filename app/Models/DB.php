<?php

class DB {
  private static ?PDO $pdo = null;

  public static function connect(): PDO {
    if (!self::$pdo) {
      $cfg = require __DIR__.'/../../config/config.php';
      self::$pdo = new PDO(
        "mysql:host={$cfg['db']['host']};dbname={$cfg['db']['name']};charset=utf8mb4",
        $cfg['db']['user'],
        $cfg['db']['pass'],
        [
          PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
          PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
          PDO::ATTR_EMULATE_PREPARES => false
        ]
      );
    }
    return self::$pdo;
  }
}
