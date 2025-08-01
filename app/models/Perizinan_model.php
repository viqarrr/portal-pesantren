<?php

class Perizinan_model
{
  private $table = 'perizinan';
  private $db;

  public function __construct()
  {
    $this->db = new Database;
  }

  public function getAllPerizinan()
  {
    $query = 'SELECT s.nama, i.* 
              FROM santri s 
              INNER JOIN ' . $this->table .  ' i ON s.id = i.id_santri';

    $this->db->query($query);
    $data = $this->db->fetchSet();

    foreach ($data as &$perizinan) {
      $perizinan['tanggal_izin'] = Model::dateStrID($perizinan['tanggal_izin']);
      $perizinan['tanggal_kembali'] = Model::dateStrID($perizinan['tanggal_kembali']);
    }

    return $data;
  }

  public function getPerizinanById($id)
  {
    $query = 'SELECT s.nama, i.* FROM santri s 
              INNER JOIN ' . $this->table .  ' i ON s.id = i.id_santri 
              WHERE i.id_perizinan = :id_perizinan';

    $this->db->query($query);
    $this->db->bind(':id_perizinan', $id);

    return $this->db->fetchSingle();
  }

  public function getPerizinanByIdSantri($id)
  {
    $query = 'SELECT s.nama, s.id, i.* FROM santri s 
              INNER JOIN ' . $this->table .  ' i ON s.id = i.id_santri 
              WHERE s.id = :id_santri';

    $this->db->query($query);
    $this->db->bind(':id_santri', $id);

    return $this->db->fetchSet();
  }

  public function getPerizinanByIdUstadz($id)
  {
    $query = 'SELECT s.nama, s.id, u.id, i.* FROM santri s
              INNER JOIN ' . $this->table .  ' i ON s.id = i.id_santri 
              INNER JOIN ustadz u ON s.id_ustadz = u.id 
              WHERE s.id_ustadz = :id_ustadz';

    $this->db->query($query);
    $this->db->bind(':id_ustadz', $id);

    return $this->db->fetchSet();
  }

  public function getTodaysPerizinan()
  {
    $date = date('Y-m-d');

    $query = 'SELECT s.nama, i.* FROM santri s 
              INNER JOIN ' . $this->table .  ' i ON s.id = i.id_santri 
              WHERE tanggal_izin <= :tanggal
              AND tanggal_kembali >= :tanggal';

    $this->db->query($query);
    $this->db->bind(':tanggal', $date);

    return $this->db->fetchSet();
  }

  public function getTodaysPerizinanByIdUstadz($id)
  {
    $date = date('Y-m-d');
    $query = 'SELECT s.nama, s.id, u.id, i.* FROM santri s
              INNER JOIN ' . $this->table .  ' i ON s.id = i.id_santri 
              INNER JOIN ustadz u ON s.id_ustadz = u.id 
              WHERE s.id_ustadz = :id_ustadz
              AND tanggal_izin <= :tanggal
              AND tanggal_kembali >= :tanggal';

    $this->db->query($query);
    $this->db->bind(':id_ustadz', $id);
    $this->db->bind(':tanggal', $date);

    return $this->db->fetchSet();
  }

  public function addPerizinan($data)
  {
    $query = "INSERT INTO perizinan 
                VALUES 
              (null, :id_santri, :tanggal_izin, :tanggal_kembali, :alasan, 'diajukan', null)";

    $this->db->query($query);
    $this->db->bind(':id_santri', $data['id_santri']);
    $this->db->bind(':tanggal_izin', $data['tanggal_izin']);
    $this->db->bind(':tanggal_kembali', $data['tanggal_kembali']);
    $this->db->bind(':alasan', ucfirst($data['alasan']));

    $this->db->execute();

    return $this->db->rowAffected();
  }

  public function updatePerizinan($data)
  {
    $query = "UPDATE perizinan SET  
                tanggal_izin = :tanggal_izin,
                tanggal_kembali = :tanggal_kembali, 
                alasan = :alasan, 
                status = :status
              WHERE id_perizinan = :id_perizinan";

    $this->db->query($query);
    $this->db->bind(':id_perizinan', $data['id_perizinan']);
    $this->db->bind(':tanggal_izin', $data['tanggal_izin']);
    $this->db->bind(':tanggal_kembali', $data['tanggal_kembali']);
    $this->db->bind(':alasan', ucfirst($data['alasan']));
    $this->db->bind(':status', $data['status']);

    $this->db->execute();
    return $this->db->rowAffected();
  }

  public function approvePerizinan($id)
  {
    $query = "UPDATE perizinan SET  
                status = :status
              WHERE id_perizinan = :id_perizinan";

    $this->db->query($query);
    $this->db->bind(':id_perizinan', $id);
    $this->db->bind(':status', 'disetujui');

    $this->db->execute();
    return $this->db->rowAffected();
  }

  public function declinePerizinan($data)
  {
    $query = "UPDATE perizinan SET  
                status = :status,
                alasan_penolakan = :alasan_penolakan
              WHERE id_perizinan = :id_perizinan";

    $this->db->query($query);
    $this->db->bind(':id_perizinan', $data['id_perizinan']);
    $this->db->bind(':alasan_penolakan', $data['alasan_penolakan']);
    $this->db->bind(':status', 'ditolak');

    $this->db->execute();
    return $this->db->rowAffected();
  }

  public function deletePerizinan($id)
  {
    $query = 'DELETE FROM ' . $this->table . ' WHERE id_perizinan = :id_perizinan';

    $this->db->query($query);
    $this->db->bind(':id_perizinan', $id);

    $this->db->execute();
    return $this->db->rowAffected();
  }

  public function searchPerizinan()
  {
    $keyword = $_POST['keyword'];
    if (Role::checkRole('admin')) {
      $query = "SELECT s.nama, i.* 
                FROM santri s 
                INNER JOIN $this->table i ON s.id = i.id_santri 
                WHERE 
                  s.nama LIKE :keyword OR
                  i.tanggal_izin LIKE :keyword OR
                  i.tanggal_kembali LIKE :keyword OR 
                  i.alasan LIKE :keyword";
    } else if (Role::checkRole('santri')) {
      $query = "SELECT s.nama, s.id, i.* 
                FROM santri s 
                INNER JOIN $this->table i ON s.id = i.id_santri 
                WHERE 
                (
                  i.tanggal_izin LIKE :keyword OR
                  i.tanggal_kembali LIKE :keyword OR 
                  i.alasan LIKE :keyword
                )
                AND
                  s.id = :id_santri";
    } else if (Role::checkRole('ustadz')) {
      $query = "SELECT s.nama, s.id, u.id i.* 
                FROM santri s 
                INNER JOIN $this->table i ON s.id = i.id_santri 
                INNER JOIN ustadz u ON s.id_ustadz = u.id
                WHERE 
                (
                  s.nama LIKE :keyword OR
                  i.tanggal_izin LIKE :keyword OR
                  i.tanggal_kembali LIKE :keyword OR 
                  i.alasan LIKE :keyword
                )
                AND
                  s.id_ustadz = :id_ustadz";
    }

    $this->db->query($query);
    $this->db->bind(':keyword', "%$keyword%");
    if(Role::checkRole("santri")) $this->db->bind(':id_santri', $_SESSION['id']);
    if(Role::checkRole("ustadz")) $this->db->bind(':id_ustadz', $_SESSION['id']);
    return $this->db->fetchSet();
  }
}
