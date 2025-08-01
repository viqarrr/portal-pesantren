<?php

class Jadwal extends Controller {
  public function index()
  {
    $data['judul'] = 'Daftar Jadwal Pelajaran';
    if (Role::checkRole('admin')) {
      $data['jadwal'] = $this->model('Jadwal_model')->getAllJadwal();
    } else if (Role::checkRole('santri')) {
      $santri = $this->model('Santri_Model')->getSantriById($_SESSION['id']);
      $kelas = $santri['kelas'];
      $data['jadwal'] = $this->model('Jadwal_model')->getJadwalByKelas($kelas);
    } else if (Role::checkRole('ustadz')) {
      $data['jadwal'] = $this->model('Jadwal_model')->getJadwalByIdUstadz($_SESSION['id']);
    }

    $this->view('templates/header', $data);
    $this->view('templates/sidebar');
    $this->view('jadwal/index', $data);
    $this->view('modals/modal_jadwal');
    $this->view('templates/footer');
  }
  
  public function getById($id)
  {
    echo json_encode( $this->model('Jadwal_model')->getJadwalById($id) );
  }
  
  public function add()
  {
    if( $this->model('Jadwal_model')->addJadwal($_POST) > 0 ){
      Flasher::setFlash('jadwal', 'berhasil', 'ditambahkan', 'success');
      header('Location: ' . BASEURL . '/jadwal');
      exit;
    } else {
      Flasher::setFlash('jadwal', 'gagal', 'ditambahkan', 'danger');
      header('Location: ' . BASEURL . '/jadwal');
      exit;
    }
  }
  
  public function update()
  {
    if( $this->model('Jadwal_model')->updateJadwal($_POST) > 0 ){
      Flasher::setFlash('jadwal', 'berhasil', 'diubah', 'success');
      header('Location: ' . BASEURL . '/jadwal');
      exit;
    } else {
      Flasher::setFlash('jadwal', 'gagal', 'diubah', 'danger');
      header('Location: ' . BASEURL . '/jadwal');
      exit;
    }
  }
  
  public function delete($id)
  {
    if( $this->model('Jadwal_model')->deleteJadwal($id) > 0 ){
      Flasher::setFlash('jadwal', 'berhasil', 'dihapus', 'success');
      header('Location: ' . BASEURL . '/jadwal');
      exit;
    } else {
      Flasher::setFlash('jadwal', 'gagal', 'dihapus', 'danger');
      header('Location: ' . BASEURL . '/jadwal');
      exit;
    }
  }

  public function search()
  {
    $data['judul'] = 'Hasil Pencarian' . ucfirst($_POST['keyword']);
    $data['jadwal'] = $this->model('Jadwal_model')->searchJadwal();
    
    $this->view('templates/header', $data);
    $this->view('templates/sidebar');
    $this->view('jadwal/index', $data);
    $this->view('modals/modal_santri');
    $this->view('templates/footer');
  }
  
  public function getMateri()
  {
    echo json_encode( $this->model('Jadwal_model')->getMateri() );
  }
  
  public function addMateri()
  {
    if( $this->model('Jadwal_model')->addMateri($_POST) > 0 ){
      Flasher::setFlash('materi', 'berhasil', 'ditambahkan', 'success');
      header('Location: ' . BASEURL . '/jadwal');
      exit;
    } else {
      Flasher::setFlash('materi', 'gagal', 'ditambahkan', 'danger');
      header('Location: ' . BASEURL . '/jadwal');
      exit;
    }
  }
  
  public function getWaktu()
  {
    echo json_encode( $this->model('Jadwal_model')->getWaktu() );
  }
  
  public function addWaktu()
  {
    if( $this->model('Jadwal_model')->addWaktu($_POST) > 0 ){
      Flasher::setFlash('waktu', 'berhasil', 'ditambahkan', 'success');
      header('Location: ' . BASEURL . '/jadwal');
      exit;
    } else {
      Flasher::setFlash('waktu', 'gagal', 'ditambahkan', 'danger');
      header('Location: ' . BASEURL . '/jadwal');
      exit;
    }
  }
}