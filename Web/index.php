<?php 
require_once '../vendor/autoload.php';

use Controllers\GuestBookController;

$controller = new GuestBookController();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // пользователь отправил данные из файла GuestBookEdit.php, обновляем данные с переходом на index.php.
    if (isset($_POST['idEdit'])) {
        $controller->updateMessage($_POST['idEdit'], $_POST['nameEdit'], $_POST['messageEdit']);
    }

    // пользователь отправил данные из файла GuestBookView.php, обновляем данные с переходом на index.php.
    $controller->add();

} else {

    // пользователь перешел по ссылке "изменить", показываем форму с записью нужного id.
    if (isset($_GET['editId'])) {
        $controller->showId();
        exit;
    }

    // пользователь перешел по ссылке "удалить", показываем форму с записью нужного id.
    if (isset($_GET['deleteId'])) {
        $controller->deleteId();
    }

    // просто открыли страницу, показали список записей
    $controller->index();
}
