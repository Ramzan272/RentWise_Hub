<?php
/**
 * Base Controller Class
 * Loads the models and views
 */
class Controller {
    /**
     * Load model class file
     */
    public function model($model) {
        if (file_exists('../app/models/' . $model . '.php')) {
            require_once '../app/models/' . $model . '.php';
            return new $model();
        } else {
            die("Model {$model} does not exist.");
        }
    }

    /**
     * Load view layout file and bind optional template array data
     */
    public function view($view, $data = []) {
        if (file_exists('../app/views/' . $view . '.php')) {
            require_once '../app/views/' . $view . '.php';
        } else {
            die("View {$view} does not exist.");
        }
    }
}
