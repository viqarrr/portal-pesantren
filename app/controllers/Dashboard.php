<?php

class Dashboard extends Controller {
  public function index()
  {
    $data['judul'] = 'Dashboard '. ucfirst($_SESSION['role']);
    
    if (Role::checkRole('admin')) {
      $data['santri'] = $this->model('Santri_model')->getAllSantri();
      $data['perizinan'] = $this->model('Perizinan_model')->getTodaysPerizinan();
      $data['pembayaran'] = $this->model('Pembayaran_model')->getActivePembayaran();
    } else if (Role::checkRole('santri')) {
      $data['santri'] = $this->model('Santri_model')->getSantriById($_SESSION['id']);
      $data['perizinan'] = $this->model('Perizinan_model')->getPerizinanByIdSantri($_SESSION['id']);
      $data['pembayaran'] = $this->model('Pembayaran_model')->getPembayaranByIdSantri($_SESSION['id']);
    } else if (Role::checkRole('ustadz')) {
      $data['santri'] = $this->model('Santri_model')->getSantriByIdUstadz($_SESSION['id']);
      $data['jadwal'] = $this->model('Jadwal_model')->getTodaysJadwalByIdUstadz($_SESSION['id']);
      $data['perizinan'] = $this->model('Perizinan_model')->getTodaysPerizinanByIdUstadz($_SESSION['id']);
    }

    $this->view('templates/header', $data);
    $this->view('templates/sidebar');
    $this->view('dashboard/index', $data);
    $this->view('templates/footer');
  }
}