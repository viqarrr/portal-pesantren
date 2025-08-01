<?php

class Authentication extends Controller
{
  public function index()
  {
    $data['judul'] = 'Login';

    $this->view('templates/header', $data);
    $this->view('login/index', $data);
    $this->view('templates/footer');
  }

  public function signup($role = null)
  {
    $data['judul'] = 'Daftar';

    $this->view('templates/header', $data);

    if ($role == 'santri') {
      $this->view('register/santri', $data);
    } else if ($role == 'ustadz') {
      $this->view('register/ustadz', $data);
    } else if (!$role) {
      $this->view('register/index', $data);
    }

    $this->view('templates/footer');
  }

  public function login()
  {
    $user = $this->model('Authentication_model')->getUser($_POST);
    if ($user != null) {
      if (password_verify($_POST['password'], $user["password"])) {
        Role::setRole($user);
        if (isset($_SESSION['id']) && isset($_SESSION['key'])) {
          if ($_SESSION['key'] == hash('sha256', $user['username'])) {
            $_SESSION["login"] = true;
          }
        }
      } else {
        Flasher::setFlash('Login', 'gagal, password tidak sesuai', '', 'danger');
        header('Location: ' . BASEURL . '/authentication');
        exit;
      }

      Flasher::setFlash('Login', 'berhasil', '', 'success');
      header('Location: ' . BASEURL . '/dashboard');
      exit;
    } else {
      Flasher::setFlash('Login', 'gagal', '', 'danger');
      header('Location: ' . BASEURL . '/authentication');
      exit;
    };
  }

  public function logout()
  {
    $_SESSION = [];
    session_unset();
    session_destroy();

    header('Location: ' . BASEURL . '/authentication');
    exit;
  }

  public function register($role)
  {
    $models = [
      'admin' => 'Authentication_model',
      'santri' => 'Santri_model',
      'ustadz' => 'Ustadz_model'
    ];

    if (isset($models[$role])) {
      $modelName = $models[$role];
      if ($this->model($modelName)->addUser($_POST) > 0) {
        Flasher::setFlash('Registrasi', 'berhasil', '', 'success');
        header('Location: ' . BASEURL . '/authentication');
        exit;
      } else {
        Flasher::setFlash('Registrasi', 'gagal', '', 'danger');
        header('Location: ' . BASEURL . '/authentication/signup/' . $role);
        exit;
      }
    } else if (!$role) {
      if ($this->model('Authentication_model')->addUser($_POST) > 0) {
        Flasher::setFlash('Registrasi', 'berhasil', '', 'success');
        header('Location: ' . BASEURL . '/authentication');
        exit;
      } else {
        Flasher::setFlash('Registrasi', 'gagal', '', 'danger');
        header('Location: ' . BASEURL . '/authentication/signup');
        exit;
      }
    }
  }
}
