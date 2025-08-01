<?php

class Perizinan extends Controller {
  public function index()
  {
    $data['judul'] = 'Daftar Perizinan';
    if (Role::checkRole('admin')) {
      $data['perizinan'] = $this->model('Perizinan_model')->getAllPerizinan();
      $this->view('modals/modal_tolak');
      $this->view('modals/modal_perizinan');

    } else if (Role::checkRole('santri')) {
      $data['perizinan'] = $this->model('Perizinan_model')->getPerizinanByIdSantri($_SESSION['id']);
      $this->view('modals/modal_perizinan');
    } else if (Role::checkRole('ustadz')) {
      $data['perizinan'] = $this->model('Perizinan_model')->getPerizinanByIdUstadz($_SESSION['id']);
      $this->view('modals/modal_tolak');
    }
    
    $this->view('templates/header', $data);
    $this->view('templates/sidebar');
    $this->view('perizinan/index', $data);
    $this->view('templates/footer');
  }
  
  public function getById($id)
  {
    echo json_encode( $this->model('Perizinan_model')->getPerizinanById($id) );
  }
  
  public function add()
  {
    if( $this->model('Perizinan_model')->addPerizinan($_POST) > 0 ){  
      Flasher::setFlash('perizinan', 'berhasil', 'ditambahkam', 'success');
      header('Location: ' . BASEURL . '/perizinan');
      exit;
    } else {
      Flasher::setFlash('perizinan', 'gagal', 'ditambahkam', 'danger');
      header('Location: ' . BASEURL . '/perizinan');
      exit;
    }
  }
  
  public function update()
  {
    if( $this->model('Perizinan_model')->updatePerizinan($_POST) > 0 ){
      Flasher::setFlash('perizinan', 'berhasil', 'diubah', 'success');
      header('Location: ' . BASEURL . '/perizinan');
      exit;
    } else {
      Flasher::setFlash('perizinan', 'gagal', 'ditambahkam', 'danger');
      header('Location: ' . BASEURL . '/perizinan');
      exit;
    }
    
  }
  
  public function approve($id)
  {
    if( $this->model('Perizinan_model')->approvePerizinan($id) > 0 ){
      Flasher::setFlash('perizinan', 'berhasil', 'disetujui', 'success');
      header('Location: ' . BASEURL . '/perizinan');
      exit;
    } else {
      Flasher::setFlash('perizinan', 'gagal', 'disetujui', 'danger');
      header('Location: ' . BASEURL . '/perizinan');
      exit;
    }
  }
  
  public function decline()
  {
    if( $this->model('Perizinan_model')->declinePerizinan($_POST) > 0 ){
      Flasher::setFlash('perizinan', 'berhasil', 'ditolak', 'success');
      header('Location: ' . BASEURL . '/perizinan');
      exit;
    } else {
      Flasher::setFlash('perizinan', 'gagal', 'ditolak', 'danger'); 
      header('Location: ' . BASEURL . '/perizinan');
      exit;
    }
  }
  
  public function delete($id)
  {
    if( $this->model('Perizinan_model')->deletePerizinan($id) > 0 ){
      Flasher::setFlash('perizinan', 'berhasil', 'dihapus', 'success');
      header('Location: ' . BASEURL . '/perizinan');
      exit;
    } else {   
      Flasher::setFlash('perizinan', 'gagal', 'dihapus', 'danger');
      header('Location: ' . BASEURL . '/perizinan');
      exit;
    }
    
  }

  public function search()
  {
    $data['judul'] = 'Hasil Pencarian' . ucfirst($_POST['keyword']);
    $data['perizinan'] = $this->model('Perizinan_model')->searchPerizinan();
    
    $this->view('templates/header', $data);
    $this->view('templates/sidebar');
    $this->view('perizinan/index', $data);
    $this->view('modals/modal_perizinan');
    $this->view('templates/footer');
  }
}