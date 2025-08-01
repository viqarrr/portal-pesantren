<?php

class Authentication_model {
  private $table = 'user';
  private $db;

  public function __construct()
  {
    $this->db = new Database;
  }

  public function getUser($data) 
  {
    $this->db->query('SELECT * FROM ' . $this->table . ' WHERE username = :username'); 
    
    $this->db->bind(':username', $data['username']);
    return $this->db->fetchSingle();
  }
  
  public function addAdmin($data)
  {
    $nama = $data["nama"];
    $role = 'admin';
    $username = stripslashes($data["username"]);
	  $password = $data["password"];
	  $confirmPassword = $data["confirmPassword"];
    
    $this->db->query('SELECT * FROM ' . $this->table . ' WHERE username = :username'); 
    
    $this->db->bind(':username', $data['username']);
    $result = $this->db->fetchSingle();
    
    
    if( $result ) {
      Flasher::setFlash('Registrasi', 'gagal, username sudah digunakan', '', 'danger');
      return false;
    }
    
    if( $password !== $confirmPassword ) {
      Flasher::setFlash('Registrasi', 'gagal, konfirmasi password tidak sesuai', '', 'danger');
      return false;
    }

    $password = password_hash($password, PASSWORD_DEFAULT);

    $query = "INSERT INTO user VALUES(null, :nama, :username, :password, :role, null, null)";
    
    $this->db->query($query);
    $this->db->bind(':nama', $nama);
    $this->db->bind(':role', $role);
    $this->db->bind(':username', $username);
    $this->db->bind(':password', $password);

    $this->db->execute();
    
    return $this->db->rowAffected();
  }
}