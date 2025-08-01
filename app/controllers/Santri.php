<?php

class Santri extends Controller
{
  public function index()
  {
    $data['judul'] = 'Daftar Santri';
    $this->view('templates/header', $data);
    $this->view('templates/sidebar');
    if (Role::checkRole('admin')) {
      $data['santri'] = $this->model('Santri_model')->getAllSantri();
      
      $this->view('santri/index', $data);
      $this->view('modals/modal_santri');
    } else if (Role::checkRole('santri')) {
      $data['santri'] = $this->model('Santri_model')->getSantriById($_SESSION['id']);
      
      $this->view('santri/profile', $data);
    } else if (Role::checkRole('ustadz')) {
      $data['santri'] = $this->model('Santri_model')->getSantriByIdUstadz($_SESSION['id']);
      
      $this->view('santri/index', $data);
    }

    $this->view('templates/footer');
  }

  public function getAllSantri()
  {
    echo json_encode($this->model('Santri_model')->getAllSantri());
  }

  public function getById($id)
  {
    echo json_encode($this->model('Santri_model')->getSantriById($id));
  }


  public function add()
  {
    if ($this->model('Santri_model')->addSantri($_POST) > 0) {
      Flasher::setFlash( 'santri', 'berhasil', 'ditambahkan', 'success');
      header('Location: ' . BASEURL . '/santri');
      exit;
    } else {
      Flasher::setFlash( 'santri', 'gagal', 'ditambahkan', 'danger');
      header('Location: ' . BASEURL . '/santri');
      exit;
    }
  }


  public function update()
  {
    if ($this->model('Santri_model')->updateSantri($_POST) > 0) {
      Flasher::setFlash( 'santri', 'berhasil', 'diubah', 'success');
      header('Location: ' . BASEURL . '/santri');
      exit;
    } else {
      Flasher::setFlash( 'santri', 'gagal', 'diubah', 'danger');
      header('Location: ' . BASEURL . '/santri');
      exit;
    }
  }

  public function delete($id)
  {
    if ($this->model('Santri_model')->deleteSantri($id) > 0) {
      Flasher::setFlash( 'santri', 'berhasil', 'dihapus', 'success');
      header('Location: ' . BASEURL . '/santri');
      exit;
    } else {
      Flasher::setFlash( 'santri', 'gagal', 'dihapus', 'danger');
      header('Location: ' . BASEURL . '/santri');
      exit;
    }
  }

  public function search()
  {
    $data['judul'] = 'Hasil Pencarian' . ucfirst($_POST['keyword']);
    $data['santri'] = $this->model('Santri_model')->searchSantri();
    
    $this->view('templates/header', $data);
    $this->view('templates/sidebar');
    $this->view('santri/index', $data);
    $this->view('modals/modal_santri');
    $this->view('templates/footer');
  }
}
