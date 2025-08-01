<?php

class Pembayaran extends Controller {
  public function index()
  {
    $data['judul'] = 'Daftar Pembayaran';
    if (Role::checkRole('admin')) {
      $data['pembayaran'] = $this->model('Pembayaran_model')->getAllPembayaran();
      $this->view('modals/modal_tolak');
    } else if (Role::checkRole('santri')) {
      $data['pembayaran'] = $this->model('Pembayaran_model')->getPembayaranByIdSantri($_SESSION['id']);
    }
    
    $this->view('templates/header', $data);
    $this->view('templates/sidebar');
    $this->view('pembayaran/index', $data);
    $this->view('modals/modal_pembayaran');
    $this->view('templates/footer');
  }
  
  public function getById($id)
  {
    echo json_encode( $this->model('Pembayaran_model')->getPembayaranById($id) );
  }
  
  public function add()
  {
    if( $this->model('Pembayaran_model')->addPembayaran($_POST) > 0 ){
      Flasher::setFlash('pembayaran', 'berhasil', 'ditambahkan', 'success');
      header('Location: ' . BASEURL . '/pembayaran');
      exit;
    } else {
      Flasher::setFlash('pembayaran', 'gagal', 'ditambahkan', 'danger');
      header('Location: ' . BASEURL . '/pembayaran');
      exit;
    }
  }
  
  public function update()
  {
    if( $this->model('Pembayaran_model')->updatePembayaran($_POST, $_FILES) > 0 ){
      Flasher::setFlash('pembayaran', 'berhasil', 'diubah', 'success');
      header('Location: ' . BASEURL . '/pembayaran');
      exit;
    } else {
      Flasher::setFlash('pembayaran', 'gagal', 'diubah', 'danger');
      header('Location: ' . BASEURL . '/pembayaran');
      exit;
    }
  }
  
  public function delete($id)
  {
    if( $this->model('Pembayaran_model')->deletePembayaran($id) > 0 ){
      Flasher::setFlash('pembayaran', 'berhasil', 'dihapus', 'success');
      header('Location: ' . BASEURL . '/pembayaran');
      exit;
    } else {
      Flasher::setFlash('pembayaran', 'gagal', 'dihapus', 'danger');
      header('Location: ' . BASEURL . '/pembayaran');
      exit;
    }
  }

  public function search()
  {
    $data['judul'] = 'Hasil Pencarian' . ucfirst($_POST['keyword']);
    $data['pembayaran'] = $this->model('Pembayaran_model')->searchPembayaran();
    
    $this->view('templates/header', $data);
    $this->view('templates/sidebar');
    $this->view('pembayaran/index', $data);
    $this->view('modals/modal_santri');
    $this->view('templates/footer');
  }
}