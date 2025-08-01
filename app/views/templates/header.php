<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <link rel="shortcut icon" href="./img/school.png" type="image/x-icon">
  <link rel="stylesheet" href="<?= BASEURL . '/css/output.css'?>">
  <title><?= ucwords($data['judul']); ?></title>
</head>
<body class="bg-white print:invisible">
  <div class="fixed bottom-0 right-4 z-100">
    <?php Flasher::flash(); ?>
  </div>
  
  <header class="<?= isset($_SESSION['login']) ? '' : 'hidden' ?> sticky bg-amber-200 top-0 inset-x-0 flex flex-wrap md:justify-start md:flex-nowrap z-8 w-full bg-white border-b border-gray-200 text-sm py-2.5 lg:ps-65">
    <nav class="px-4 sm:px-6 flex basis-full items-center w-full mx-auto">
      <div class="me-5 lg:me-0 lg:hidden flex items-center">
        <a class="flex-none rounded-md text-xl inline-block font-semibold focus:outline-hidden focus:opacity-80" href="#" aria-label="Preline">
          <circle cx="13" cy="16.5214" r="5" class="fill-blue-600" fill="currentColor" />
          </svg>
        </a>
      </div>

      <div class="w-full flex items-center justify-end ms-auto gap-x-1 md:gap-x-3">

        <div class="flex items-center justify-end gap-1">
          <div class="flex items-center px-6 text-gray-900 whitespace-nowrap">
            <img class="w-10 h-10 rounded-full" src="../public/img/user.jpg" alt="Profile">
            <div id="test" class="ps-3">
              <div class="text-base font-semibold"><?= isset($_SESSION['full_name']) ? ucwords($_SESSION['full_name']) : 'Not Logged In' ?></div>
              <div class="font-normal text-gray-500"><?= isset($_SESSION['role']) ? ucwords($_SESSION['role']) : 'Not Logged In' ?></div>
            </div>
          </div>
        </div>
    </nav>
  </header>