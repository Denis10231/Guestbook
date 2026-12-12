<?php
namespace Models;

//подключаем бд
use Core\Database;

class GuestBookModel
{
    private $dbh;
    private $table = 'messages'; 

    public function __construct() //подключение к бд
    {
        $this->dbh = Database::getConnection();
    }

    public function getAll() //получение записей
    {
        $stmt = $this->dbh->query("SELECT * FROM {$this->table} ORDER BY id");
        return $stmt->fetchAll();

    }

    public function getId($id) //получение записи по id
    {
        $stmt = $this->dbh->prepare("SELECT * FROM {$this->table} WHERE id = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    public function add($name, $message, $time) //добавление записи в бд
    {
        $stmt = $this->dbh->prepare("INSERT INTO {$this->table} (name, message, time) VALUES (:name, :message, :time)");
        $stmt->execute([
            ':name' => $name,
            ':message' => $message,
            ':time' => $time,
        ]);
    }

    public function update($id, $name, $message) //обновление записи в бд
    {
        $stmt = $this->dbh->prepare("UPDATE {$this->table} SET name = :name, message = :message WHERE id = :id");
        $stmt->execute([
            ':id' => $id,
            ':name' => $name,
            ':message' => $message,
        ]);
    }
    public function delete($id) //удаление записи из бд
    {
        $stmt = $this->dbh->prepare("DELETE FROM {$this->table} WHERE id = :id");
        $stmt->execute([':id' => $id]);
    }

}
