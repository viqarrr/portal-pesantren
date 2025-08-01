<?php

class Ustadz_model extends Model
{
  private $table = 'ustadz';
  private $db;

  public function __construct()
  {
    $this->db = new Database;
  }

  public function getAllUstadz()
  {
    $this->db->query('SELECT * FROM ' . $this->table);
    return $this->db->fetchSet();
  }

  public function getUstadzById($id)
  {
    $this->db->query('SELECT * FROM ' . $this->table . ' WHERE id = :id');

    $this->db->bind(':id', $id);
    return $this->db->fetchSingle();
  }


  public function addUser($data)
  {
    $nama = $data["nama"];
    $username = stripslashes($data["username"]);
    $password = $data["password"];
    $confirmPassword = $data["confirm-password"];
    $role = 'ustadz';

    $this->db->query('SELECT * FROM user WHERE username = :username');
    $this->db->bind(':username', $username);
    if ($this->db->fetchSingle()) {
      Flasher::setFlash('Registrasi', 'gagal, username sudah digunakan', '', 'danger');
      return false;
    }

    if ($password !== $confirmPassword) {
      Flasher::setFlash('Registrasi', 'gagal, konfirmasi password tidak sesuai', '', 'danger');
      return false;
    }

    $password = password_hash($password, PASSWORD_DEFAULT);

    try {
      $this->db->beginTransaction();

      $this->db->query("SELECT id FROM $this->table WHERE nama = :nama AND nip = :nip");
      $this->db->bind(':nama', htmlspecialchars($nama));
      $this->db->bind(':nip', $data['nip']);
      $ustadzExists = $this->db->fetchSingle();

      if ($ustadzExists) {
        $idUstadz = $ustadzExists['id'];
      } else {
        $queryUstadz = 'INSERT INTO ustadz VALUES (null, :nama, :nip)';
        $this->db->query($queryUstadz);
        $this->db->bind(':nama', htmlspecialchars($nama));
        $this->db->bind(':nip', $data['nip']);

        $this->db->execute();

        $idUstadz = $this->db->lastInsertId();
      }

      $queryUser = "INSERT INTO user 
                      VALUES (null, :nama, :username, :password, :role, null,  :id_ustadz)";
      $this->db->query($queryUser);
      $this->db->bind(':nama', htmlspecialchars(ucwords($nama)));
      $this->db->bind(':username', $username);
      $this->db->bind(':password', $password);
      $this->db->bind(':role', $role);
      $this->db->bind(':id_ustadz', $idUstadz);

      $this->db->execute();


      $this->db->commit();
      return $this->db->rowAffected();
    } catch (Exception $e) {

      $this->db->rollBack();
      var_dump($e->getMessage());
      Flasher::setFlash('Registrasi', 'gagal: ' . $e->getMessage(), '', 'danger');
      return false;
    }
  }


  public function addUstadz($data)
  {
    $query = "INSERT INTO $this->table VALUES (null, :nama, :nip)";
    $this->db->query($query);
    $this->db->bind(':nama', htmlspecialchars($data['ustadz']));
    $this->db->bind(':nip', $data['nip']);

    $this->db->execute();

    return $this->db->rowAffected();
  }

  public function updateUstadz($data)
  {
    $query = 'UPDATE ' . $this->table . ' SET
                nama = :nama,
              WHERE id = :id';

    $this->db->query($query);
    $this->db->bind(':id', $data['id']);
    $this->db->bind(':nama', $data['nama']);

    $this->db->execute();

    return $this->db->rowAffected();
  }

  public function deleteUstadz($id)
  {
    $santri = $this->getUstadzById($id);
    $this->db->query('DELETE FROM ' . $this->table . ' WHERE id = :id');
    $this->db->bind(':id', $id);

    $this->db->execute();
    return $this->db->rowAffected();
  }
}
