<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Contacto_model extends CI_Model {

    private $table = 'mensajes_contacto';

    public function __construct() {
        parent::__construct();
    }

    public function guardar_mensaje($data) {
        return $this->db->insert($this->table, $data);
    }

    public function obtener_mensajes() {
        return $this->db->order_by('fecha_registro', 'DESC')->get($this->table)->result();
    }
}