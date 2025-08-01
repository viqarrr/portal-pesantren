<?php

class Role{
  public static function setRole($user)
  {
    if ($user['role'] == 'admin') {
      $_SESSION['full_name'] = $user['nama'];
      $_SESSION['role'] = $user['role'];
      $_SESSION['id'] = $user['id'];
      $_SESSION['key'] = hash('sha256', $user['username']);
    } else if ($user['role'] == 'santri') {
      $_SESSION['full_name'] = $user['nama'];
      $_SESSION['role'] = $user['role'];
      $_SESSION['id'] = $user['id_santri'];
      $_SESSION['key'] = hash('sha256', $user['username']);
    } else if ($user['role'] == 'ustadz') {
      $_SESSION['full_name'] = $user['nama'];
      $_SESSION['role'] = $user['role'];
      $_SESSION['id'] = $user['id_ustadz'];
      $_SESSION['key'] = hash('sha256', $user['username']);
    }
  }
  
  public static function checkRole($role)
  {
    return $_SESSION['role'] == $role;
  }
}