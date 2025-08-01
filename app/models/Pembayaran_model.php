<?php

class Pembayaran_model extends Model
{
  private $table = 'pembayaran';
  private $db;

  public function __construct()
  {
    $this->db = new Database;
  }

  public function getAllPembayaran()
  {
    $query = "SELECT s.nama, p.* 
              FROM santri s 
              INNER JOIN $this->table p ON s.id = p.id_santri
              ORDER BY p.status DESC";

    $this->db->query($query);
    $data = $this->db->fetchSet();

    foreach ($data as &$pembayaran) {
      $pembayaran['tanggal_bayar'] = $pembayaran['tanggal_bayar']
        ? Model::dateStrID($pembayaran['tanggal_bayar'])
        : null;
    }

    return $data;
  }

  public function getPembayaranById($id)
  {
    $query = "SELECT s.nama, s.kelas, p.* 
              FROM santri s 
              INNER JOIN $this->table p ON s.id = p.id_santri 
              WHERE p.id_pembayaran = :id";

    $this->db->query($query);
    $this->db->bind(':id', $id);
    $data = $this->db->fetchSingle();
    $data['tanggal_bayar'] = $data['tanggal_bayar']
      ? Model::dateStrID($data['tanggal_bayar'])
      : '-';
    $data['jumlah'] = $data['jumlah']
      ? number_format($data['jumlah'], 0, ',', '.')
      : '-';

    return $data;
  }

  public function getPembayaranByIdSantri($id)
  {
    $query = "SELECT s.nama, p.* 
              FROM santri s 
              INNER JOIN $this->table p ON s.id = p.id_santri 
              WHERE s.id = :id
              ORDER BY p.status DESC";

    $this->db->query($query);
    $this->db->bind(':id', $id);
    return $this->db->fetchSet();
  }

  public function getActivePembayaran()
  {
    $query = "SELECT s.nama, p.* 
              FROM santri s 
              INNER JOIN $this->table p ON s.id = p.id_santri 
              WHERE p.status = 'belum lunas'";

    $this->db->query($query);
    return $this->db->fetchSet();
  }

  public function addPembayaran($data)
  {
    $query = "INSERT INTO $this->table 
              (id_santri, bulan, tahun, jumlah, tanggal_bayar, metode_pembayaran, bukti_pembayaran, status) 
              VALUES 
              (:id_santri, :bulan, :tahun, :jumlah, NULL, NULL, NULL, :status)";

    $this->db->query($query);
    $this->db->bind(':id_santri', $data['id_santri']);
    $this->db->bind(':bulan', $data['bulan']);
    $this->db->bind(':tahun', $data['tahun']);
    $this->db->bind(':jumlah', $data['jumlah']);
    $this->db->bind(':status', 'belum lunas');

    $this->db->execute();
    return $this->db->rowAffected();
  }

  public function updatePembayaran($data, $file)
  {
    $query = "UPDATE $this->table SET
                tanggal_bayar = :tanggal_bayar,
                metode_pembayaran = :metode_pembayaran,
                bukti_pembayaran = :bukti_pembayaran,
                status = :status
              WHERE id_pembayaran = :id_pembayaran";

    $this->db->query($query);
    $this->db->bind(':id_pembayaran', $data['id_pembayaran']);
    $this->db->bind(':tanggal_bayar', date("Y-m-d"));
    $this->db->bind(':metode_pembayaran', $data['metode_pembayaran']);
    $this->db->bind(':bukti_pembayaran', Model::upload('bukti_pembayaran'));
    $this->db->bind(':status', 'lunas');

    $this->db->execute();
    return $this->db->rowAffected();
  }

  public function deletePembayaran($id)
  {
    $query = "DELETE FROM $this->table WHERE id_pembayaran = :id";
    $this->db->query($query);
    $this->db->bind(':id', $id);

    $this->db->execute();
    return $this->db->rowAffected();
  }

  public function searchPembayaran()
  {
    $keyword = $_POST['keyword'];
    if (Role::checkRole('admin')) {
      $query = "SELECT s.nama, p.* 
                FROM santri s 
                INNER JOIN $this->table p ON s.id = p.id_santri
                WHERE 
                  p.bulan LIKE :keyword OR
                  p.tahun LIKE :keyword OR
                  p.jumlah LIKE :keyword OR
                  p.metode_pembayaran LIKE :keyword OR
                  p.status LIKE :keyword OR
                  p.tanggal_bayar LIKE :keyword";
    } else if (Role::checkRole('santri')) {
      $query = "SELECT s.nama, s.id, p.* 
                FROM santri s 
                INNER JOIN $this->table p ON s.id = p.id_santri
                WHERE 
                (
                  p.bulan LIKE :keyword OR
                  p.tahun LIKE :keyword OR
                  p.jumlah LIKE :keyword OR
                  p.metode_pembayaran LIKE :keyword OR
                  p.status LIKE :keyword OR
                  p.tanggal_bayar LIKE :keyword
                )
                AND s.id = :id_santri
                ORDER BY p.status DESC";
    }

    $this->db->query($query);
    $this->db->bind(':keyword', "%$keyword%");
    if (Role::checkRole("santri")) $this->db->bind(':id_santri', $_SESSION['id']);
    return $this->db->fetchSet();
  }
}
