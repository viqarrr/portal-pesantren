<?php

class Ustadz extends Controller
{
  public function getAllUstadz()
  {
    echo json_encode($this->model('Ustadz_model')->getAllUstadz());
  }

  public function getById($id)
  {
    echo json_encode($this->model('Ustadz_model')->getUstadzById($id));
  }


  public function add()
  {
    if ($this->model('Ustadz_model')->addUstadz($_POST) > 0) {
      Flasher::setFlash( 'ustadz', 'berhasil', 'ditambahkan', 'success');
      header('Location: ' . BASEURL . '/jadwal');
      exit;
    } else {
      Flasher::setFlash( 'ustadz', 'gagal', 'ditambahkan', 'danger');
      header('Location: ' . BASEURL . '/jadwal');
      exit;
    }
  }


  public function update()
  {
    if ($this->model('Ustadz_model')->updateUstadz($_POST) > 0) {
      Flasher::setFlash( 'ustadz', 'berhasil', 'diubah', 'success');
      header('Location: ' . BASEURL . '/jadwal');
      exit;
    } else {
      Flasher::setFlash( 'ustadz', 'gagal', 'diubah', 'danger');
      header('Location: ' . BASEURL . '/jadwal');
      exit;
    }
  }

  public function delete($id)
  {
    if ($this->model('Ustadz_model')->deleteUstadz($id) > 0) {
      Flasher::setFlash( 'ustadz', 'berhasil', 'dihapus', 'success');
      header('Location: ' . BASEURL . '/jadwal');
      exit;
    } else {
      Flasher::setFlash( 'ustadz', 'gagal', 'dihapus', 'danger');
      header('Location: ' . BASEURL . '/jadwal');
      exit;
    }
  }
}
