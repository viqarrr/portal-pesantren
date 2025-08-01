<?php

class Santri_model extends Model
{
  private $table = 'santri';
  private $db;

  public function __construct()
  {
    $this->db = new Database;
  }

  public function getAllSantri()
  {
    $this->db->query('SELECT * FROM ' . $this->table);
    $data = $this->db->fetchSet();

    foreach ($data as &$santri) {
      $santri['tanggal_lahir'] = Model::dateStrID($santri['tanggal_lahir']);
      $santri['tanggal_masuk'] = Model::dateStrID($santri['tanggal_masuk']);
    }

    return $data;
  }

  public function getSantriByIdUstadz($ustadz)
  {
    $this->db->query('SELECT * FROM ' . $this->table . ' WHERE id_ustadz = :id_ustadz');
    $this->db->bind(':id_ustadz', $ustadz);
    $data = $this->db->fetchSet();

    foreach ($data as &$santri) {
      $santri['tanggal_lahir'] = Model::dateStrID($santri['tanggal_lahir']);
      $santri['tanggal_masuk'] = Model::dateStrID($santri['tanggal_masuk']);
    }

    return $data;
  }

  public function getSantriById($id)
  {
    $this->db->query('SELECT * FROM ' . $this->table . ' WHERE id = :id');
    $this->db->bind(':id', $id);
    return $this->db->fetchSingle();
  }

  public function addSantri($data)
  {
    $nama = $data["nama"];

    $this->db->query('INSERT INTO santri
      VALUES 
      (null, :nama, :kelas, :jenis_kelamin, :tempat_lahir, :tanggal_lahir, :tanggal_masuk, :nama_ortu, :alamat, :foto, :status, :id_ustadz)');

    $this->db->bind(':nama', htmlspecialchars(ucwords($nama)));
    $this->db->bind(':kelas', htmlspecialchars(ucwords($data['kelas'])));
    $this->db->bind(':jenis_kelamin', $data['jenis_kelamin']);
    $this->db->bind(':tanggal_masuk', $data['tanggal_masuk']);
    $this->db->bind(':tempat_lahir', $data['tempat_lahir']);
    $this->db->bind(':tanggal_lahir', $data['tanggal_lahir']);
    $this->db->bind(':nama_ortu', htmlspecialchars(ucwords($data['nama_ortu'])));
    $this->db->bind(':alamat', htmlspecialchars(ucwords($data['alamat'])));
    $this->db->bind(':foto', Model::upload('foto'));
    $this->db->bind(':status', 'aktif');
    $this->db->bind(':id_ustadz', $data['id_ustadz'] ?? null);

    $this->db->execute();

    return $this->db->rowAffected();
  }

  public function addUser($data)
  {
    $nama = $data["nama"];
    $role = $this->table;
    $username = stripslashes($data["username"]);
    $password = $data["password"];
    $confirmPassword = $data["confirm-password"];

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

      $this->db->query("SELECT id FROM santri WHERE nama = :nama AND tanggal_lahir = :tanggal_lahir AND nama_ortu = :nama_ortu");
      $this->db->bind(':nama', htmlspecialchars(ucwords($nama)));
      $this->db->bind(':tanggal_lahir', $data['tanggal_lahir']);
      $this->db->bind(':nama_ortu', htmlspecialchars(ucwords($data['nama_ortu'])));
      $santriExists = $this->db->fetchSingle();

      if ($santriExists) {
        $idSantri = $santriExists['id'];
      } else {
        $querySantri = 'INSERT INTO ' . $this->table . ' 
          VALUES (null, :nama, :kelas, :jenis_kelamin, :tempat_lahir, :tanggal_lahir, :tanggal_masuk, :nama_ortu, :alamat, :foto, :status, null)';

        $this->db->query($querySantri);
        $this->db->bind(':nama', htmlspecialchars(ucwords($nama)));
        $this->db->bind(':kelas', htmlspecialchars(ucwords($data['kelas'])));
        $this->db->bind(':jenis_kelamin', $data['jenis_kelamin']);
        $this->db->bind(':tanggal_masuk', $data['tanggal_masuk']);
        $this->db->bind(':tempat_lahir', $data['tempat_lahir']);
        $this->db->bind(':tanggal_lahir', $data['tanggal_lahir']);
        $this->db->bind(':nama_ortu', htmlspecialchars(ucwords($data['nama_ortu'])));
        $this->db->bind(':alamat', htmlspecialchars(ucwords($data['alamat'])));
        $this->db->bind(':foto', Model::upload('foto'));
        $this->db->bind(':status', 'aktif');

        $this->db->execute();
        $idSantri = $this->db->lastInsertId();
      }

      $queryUser = "INSERT INTO user VALUES (null, :nama, :username, :password, :role, :id_santri, null)";
      $this->db->query($queryUser);
      $this->db->bind(':nama', htmlspecialchars(ucwords($nama)));
      $this->db->bind(':username', $username);
      $this->db->bind(':password', $password);
      $this->db->bind(':role', $role);
      $this->db->bind(':id_santri', $idSantri);

      $this->db->execute();

      $this->db->commit();
      return $this->db->rowAffected();
    } catch (Exception $e) {
      $this->db->rollback();
      Flasher::setFlash('Registrasi', 'gagal: ' . $e->getMessage(), '', 'danger');
      return false;
    }
  }

  public function updateSantri($data)
  {
    $foto = $_FILES['foto']['error'] === 4 ? $data['previousImage'] : Model::upload('foto');

    $query = "UPDATE santri SET
      nama = :nama,
      jenis_kelamin = :jenis_kelamin,
      tempat_lahir = :tempat_lahir,
      tanggal_lahir = :tanggal_lahir,
      tanggal_masuk = :tanggal_masuk,
      kelas = :kelas,
      nama_ortu = :nama_ortu,
      alamat = :alamat,
      foto = :foto,
      status = :status,
      id_ustadz = :id_ustadz
      WHERE id = :id";

    $this->db->query($query);
    $this->db->bind(':id', $data['id_santri']);
    $this->db->bind(':nama', $data['nama']);
    $this->db->bind(':jenis_kelamin', $data['jenis_kelamin']);
    $this->db->bind(':tempat_lahir', $data['tempat_lahir']);
    $this->db->bind(':tanggal_lahir', $data['tanggal_lahir']);
    $this->db->bind(':tanggal_masuk', $data['tanggal_masuk']);
    $this->db->bind(':kelas', $data['kelas']);
    $this->db->bind(':nama_ortu', $data['nama_ortu']);
    $this->db->bind(':alamat', $data['alamat']);
    $this->db->bind(':foto', $foto);
    $this->db->bind(':status', $data['status']);
    $this->db->bind(':id_ustadz', $data['id_ustadz'] ?? null);

    $this->db->execute();

    return $this->db->rowAffected();
  }

  public function deleteSantri($id)
  {
    $santri = $this->getSantriById($id);
    $fotoPath = '../public/img/' . $santri['foto'];

    try {
      $this->db->beginTransaction();

      // Hapus user terkait
      $this->db->query("DELETE FROM user WHERE id_santri = :id_santri");
      $this->db->bind(':id_santri', $id);
      $this->db->execute();

      // Hapus foto jika ada
      if (file_exists($fotoPath)) {
        unlink($fotoPath);
      }

      // Hapus data santri
      $this->db->query("DELETE FROM " . $this->table . " WHERE id = :id");
      $this->db->bind(':id', $id);
      $this->db->execute();

      $this->db->commit();
      return $this->db->rowAffected();
    } catch (Exception $e) {
      $this->db->rollback();
      Flasher::setFlash('Hapus santri', 'gagal: ' . $e->getMessage(), '', 'danger');
      return false;
    }
  }

  public function searchSantri()
  {
    $keyword = $_POST['keyword'];
    if (Role::checkRole('admin')) {
      $query = "SELECT * FROM $this->table
        WHERE 
          nama LIKE :keyword OR
          jenis_kelamin LIKE :keyword OR
          tempat_lahir LIKE :keyword OR
          tanggal_lahir LIKE :keyword OR
          tanggal_masuk LIKE :keyword OR
          nama_ortu LIKE :keyword OR 
          alamat LIKE :keyword OR
          status LIKE :keyword";
    } else if (Role::checkRole('ustadz')) {
      $query = "SELECT * FROM $this->table
        WHERE 
        (
          nama LIKE :keyword OR
          jenis_kelamin LIKE :keyword OR
          tempat_lahir LIKE :keyword OR
          tanggal_lahir LIKE :keyword OR
          tanggal_masuk LIKE :keyword OR
          nama_ortu LIKE :keyword OR 
          alamat LIKE :keyword OR
          status LIKE :keyword
        )
        AND id_ustadz = :id_ustadz";
    }

    $this->db->query($query);
    $this->db->bind(':keyword', "%$keyword%");
    $this->db->bind(':id_ustadz', $_SESSION['id']);
    return $this->db->fetchSet();
  }
}