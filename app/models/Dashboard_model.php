<?php

class Dashboard_model {
  private $table = 'santri';
  private $db;

  public function __construct()
  {
    $this->db = new Database;
  }

  public function getAllSantri() 
  {
    $this->db->query('SELECT * FROM ' . $this->table);
    return $this->db->fetchSet();
  }
}