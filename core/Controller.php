<?php
class Controller {
    // Fungsi untuk memanggil View
    public function view($view, $data = []) {
        require_once '../app/Views/' . $view . '.php';
    }

    // Fungsi untuk memanggil Model
    public function model($model) {
        require_once '../app/Models/' . $model . '.php';
        return new $model;
    }
}