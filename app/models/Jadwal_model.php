<?php

class Jadwal_model
{
  private $table = 'jadwal';
  private $db;

  public function __construct()
  {
    $this->db = new Database;
  }

  public function getAllJadwal()
  {
    $query = "SELECT u.nama AS ustadz, w.waktu AS waktu, m.materi AS materi, j.* 
              FROM $this->table j
              INNER JOIN ustadz u ON u.id = j.id_ustadz
              INNER JOIN waktu w ON w.id = j.id_waktu
              INNER JOIN materi m ON m.id = j.id_materi";

    $this->db->query($query);
    return $this->db->fetchSet();
  }

  public function getJadwalByKelas($kelas)
  {
    $query = "SELECT u.nama AS ustadz, w.waktu AS waktu, m.materi AS materi, j.* 
            FROM $this->table j
            INNER JOIN ustadz u ON u.id = j.id_ustadz
            INNER JOIN waktu w ON w.id = j.id_waktu
            INNER JOIN materi m ON m.id = j.id_materi
            WHERE j.kelas = :kelas";

    $this->db->query($query);

    $this->db->bind(':kelas', $kelas);
    return $this->db->fetchSet();
  }

  public function getJadwalByIdUstadz($id)
  {
    $query = "SELECT u.nama AS ustadz, u.id, w.waktu AS waktu, m.materi AS materi,  j.* 
              FROM $this->table j
              INNER JOIN ustadz u ON u.id = j.id_ustadz
              INNER JOIN waktu w ON w.id = j.id_waktu
              INNER JOIN materi m ON m.id = j.id_materi
              WHERE u.id = :id_ustadz";

    $this->db->query($query);

    $this->db->bind(':id_ustadz', $id);
    return $this->db->fetchSet();
  }

  public function getTodaysJadwalByIdUstadz($id)
  {
    $day = date('l');
    $mapHari = [
      'Sunday' => 'Minggu',
      'Monday' => 'Senin',
      'Tuesday' => 'Selasa',
      'Wednesday' => 'Rabu',
      'Thursday' => 'Kamis',
      'Friday' => 'Jumat',
      'Saturday' => 'Sabtu'
    ];
    $hari = $mapHari[$day];

    $query = "SELECT u.nama AS ustadz, u.id, w.waktu AS waktu, m.materi AS materi,  j.* 
              FROM $this->table j
              INNER JOIN ustadz u ON u.id = j.id_ustadz
              INNER JOIN waktu w ON w.id = j.id_waktu
              INNER JOIN materi m ON m.id = j.id_materi
              WHERE u.id = :id_ustadz
              AND hari = :hari";

    $this->db->query($query);

    $this->db->bind(':id_ustadz', $id);
    $this->db->bind(':hari', $hari);
    return $this->db->fetchSet();
  }

  public function getJadwalById($id)
  {
    $query = "SELECT u.nama AS ustadz, w.waktu AS waktu, m.materi AS materi, j.* 
              FROM $this->table j
              INNER JOIN ustadz u ON u.id = j.id_ustadz
              INNER JOIN waktu w ON w.id = j.id_waktu
              INNER JOIN materi m ON m.id = j.id_materi
              WHERE id_jadwal = :id_jadwal";

    $this->db->query($query);

    $this->db->bind(':id_jadwal', $id);
    return $this->db->fetchSingle();
  }

  public function addJadwal($data)
  {
    $query = "INSERT INTO $this->table 
                VALUES 
              (null,:materi, :hari, :waktu, :id_ustadz, :kelas )";

    $this->db->query($query);
    $this->db->bind(':hari', $data['hari']);
    $this->db->bind(':materi', ucwords($data['materi']));
    $this->db->bind(':waktu', $data['waktu']);
    $this->db->bind(':id_ustadz', ucwords($data['ustadz']));
    $this->db->bind(':kelas', strtoupper($data['kelas']));

    $this->db->execute();

    return $this->db->rowAffected();
  }

  public function updateJadwal($data)
  {
    $query = "UPDATE $this->table SET
                id_materi = :id_materi, 
                hari = :hari, 
                id_waktu = :id_waktu, 
                id_ustadz = :id_ustadz, 
                kelas = :kelas
              WHERE id_jadwal = :id_jadwal";

    $this->db->query($query);
    $this->db->bind(':id_jadwal', $data['id_jadwal']);
    $this->db->bind(':hari', $data['hari']);
    $this->db->bind(':id_materi', ucwords($data['materi']));
    $this->db->bind(':id_waktu', $data['waktu']);
    $this->db->bind(':id_ustadz', ucwords($data['ustadz']));
    $this->db->bind(':kelas', strtoupper($data['kelas']));

    $this->db->execute();

    return $this->db->rowAffected();
  }

  public function deleteJadwal($id)
  {
    $query = "DELETE FROM $this->table WHERE id_jadwal = :id_jadwal";

    $this->db->query($query);
    $this->db->bind(':id_jadwal', $id);

    $this->db->execute();
    return $this->db->rowAffected();
  }

  public function searchJadwal()
  {
    $keyword = $_POST['keyword'];
    $query = "SELECT u.nama AS ustadz, w.waktu AS waktu, m.materi AS materi, j.* 
              FROM $this->table j
              INNER JOIN ustadz u ON u.id = j.id_ustadz
              INNER JOIN waktu w ON w.id = j.id_waktu
              INNER JOIN materi m ON m.id = j.id_materi
                WHERE 
                  materi LIKE :keyword OR
                  hari LIKE :keyword OR  
                  u.nama LIKE :keyword OR 
                  waktu LIKE :keyword OR
                  kelas LIKE :keyword";

    $this->db->query($query);
    $this->db->bind('keyword', "%$keyword%");
    return $this->db->fetchSet();
  }

  public function getWaktu()
  {
    $query = "SELECT * FROM waktu";

    $this->db->query($query);
    return $this->db->fetchSet();
  }
  
  public function addWaktu($data)
  {
    $query = "INSERT INTO waktu VALUES (null, :waktu)";

    $this->db->query($query);
    $this->db->bind(":waktu", $data['waktu']);
    return $this->db->fetchSet();
  }
  
  public function getMateri()
  {
    $query = "SELECT * FROM materi";

    $this->db->query($query);
    return $this->db->fetchSet();
  }
  
  public function addMateri($data)
  {
    $query = "INSERT INTO materi VALUES (null, :materi)";

    $this->db->query($query);
    $this->db->bind(":materi", $data['materi']);
    return $this->db->fetchSet();
  }
}
