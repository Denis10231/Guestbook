<?php
namespace Controllers;

use Models\GuestBookModel;

class GuestBookController {
    private GuestBookModel $model;

    public function __construct() {
       $this->model = new GuestBookModel();
    }

    // главный взод на страницу
    public function index() { 
        $messages = $this->model->getAll();

        require_once (__DIR__ ."/../GuestBookView/GuestBookView.php");
    }

    // показывает запись в форме
    public function showId() {
        $message = $this->model->getId($_GET['editId']);

        require_once (__DIR__ ."/../GuestBookView/GuestBookEdit.php");
    }

    // удаляет запись с переходом на главную страницу
    public function deleteId() {
        $this->model->delete($_GET['deleteId']);

        header('Location: index.php');
        exit;
    }

    // добавляет запись после валидации с переходом на главную страницу
    public function add() {
        $name = trim($_POST['name'] ?? '');
        $message = trim($_POST['message'] ?? '');

        if ($name !== '' && $message !== '') {
            date_default_timezone_set("Europe/Moscow");
            $this->model->add($name, $message, date('Y-m-d H:i:s'));
        }

        header('Location: index.php');
        exit;
    }

    // обновляет запись с переходом на главную страницу
    public function updateMessage($id, $name, $message) {

        $this->model->update($id, $name, $message);

        header('Location: index.php');
        exit;
    }
}