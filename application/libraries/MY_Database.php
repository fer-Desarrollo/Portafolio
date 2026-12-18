<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class MY_Database extends CI_Database {

    public function __construct($params)
    {
        // Si estamos en producción (Render) y conectamos a Aiven, activamos SSL
        if (getenv('DB_HOST')) {
            $params['encrypt'] = TRUE;
        }
        parent::__construct($params);
    }
}