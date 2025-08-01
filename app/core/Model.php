<?php

class Model {
  public static function dateStrID($date){
    $dateFormat = explode('-', $date);
    $monthsID = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember' ];
    $monthStrID = $monthsID[intval($dateFormat[1]) - 1];
    
    return $dateFormat[2] . ' ' . $monthStrID  . ' ' .  $dateFormat[0];
  }

  public static function upload($file) {
    $fileName = $_FILES[$file]['name'];
    $tmpName = $_FILES[$file]['tmp_name'];
    $error = $_FILES[$file]['error'];
  
    // cek apakah tidak ada gambar yang diupload
    if( $error === 4 ) {
      echo "<script>
				alert('gagal gaada gambar!');
		      </script>";
      return false;
    }
  
    // cek apakah yang diupload adalah gambar
    $validImageExtension = ['jpg', 'jpeg', 'png'];
    $imageExtension = explode('.', $fileName);
    $imageExtension = strtolower(end($imageExtension));
    if( !in_array($imageExtension, $validImageExtension) ) {
      echo "<script>
				alert('gagal format!');
		      </script>";
      return false;
    }

  
    // lolos pengecekan, gambar siap diupload
    // generate nama gambar baru
    $newFileName = uniqid();
    $newFileName .= '.';
    $newFileName .= $imageExtension;
  
    move_uploaded_file($tmpName, '../public/img/' . $newFileName);
  
    return $newFileName;
  }
  
}