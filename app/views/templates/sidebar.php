<?php
$currentUrl = isset($_GET['url']) ? $_GET['url'] : 'dashboard';;
?>


<div class="sticky top-0 inset-x-0 z-7 bg-white border-y border-gray-200 px-4 sm:px-6 lg:px-8 lg:hidden">
  <div class="flex items-center py-2">

    <button id="sidebar-toggle" type="button" class="size-8 flex justify-center items-center gap-x-2 border border-gray-200 text-gray-800 hover:text-gray-500 rounded-lg focus:outline-hidden focus:text-gray-500 disabled:opacity-50 disabled:pointer-events-none">
      <span class="sr-only">Toggle Navigation</span>
      <svg class="shrink-0 size-4" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
        <rect width="18" height="18" x="3" y="3" rx="2" />
        <path d="M15 3v18" />
        <path d="m8 9 3 3-3 3" />
      </svg>
    </button>


    <ol class="ms-3 flex items-center whitespace-nowrap">
      <li class="text-sm font-semibold text-gray-800 truncate">
        <? ucwords($currentUrl); ?>
      </li>
    </ol>
  </div>
</div>

<div id="sidebar" class="transform -translate-x-full transition-all duration-300 fixed inset-y-0 start-0 z-9 w-65 bg-primary lg:block lg:translate-x-0 lg:end-auto lg:bottom-0" tabindex="-1" aria-label="Sidebar">
  <div class="relative flex flex-col h-full max-h-full">
    <div class="px-6 pt-4 flex items-center">
      <a class="flex rounded-xl items-center text-white text-2xl font-bold focus:outline-hidden focus:opacity-80 gap-2" href="#" aria-label="Preline">
        <svg class="text-white" xmlns="http://www.w3.org/2000/svg" width="46" height="46" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-school-icon lucide-school">
          <path d="M14 22v-4a2 2 0 1 0-4 0v4" />
          <path d="m18 10 3.447 1.724a1 1 0 0 1 .553.894V20a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2v-7.382a1 1 0 0 1 .553-.894L6 10" />
          <path d="M18 5v17" />
          <path d="m4 6 7.106-3.553a2 2 0 0 1 1.788 0L20 6" />
          <path d="M6 5v17" />
          <circle cx="12" cy="9" r="2" />
        </svg>
        <span>Lorem Ipsum</span>
      </a>
    </div>

    <div class="h-full overflow-y-auto flex flex-col justify-between [&::-webkit-scrollbar]:w-2 [&::-webkit-scrollbar-thumb]:rounded-full [&::-webkit-scrollbar-track]:bg-gray-100 [&::-webkit-scrollbar-thumb]:bg-gray-300">
      <nav class="p-3 w-full flex flex-col flex-wrap">
        <ul class="flex flex-col space-y-1">
          <li>
            <a href="<?= BASEURL; ?>/dashboard" class="flex items-center gap-x-3.5 py-2 px-2.5 text-sm text-white rounded-lg <?= ($currentUrl == 'dashboard') ? 'bg-green-900 font-bold' : 'font-medium'; ?> hover:bg-green-900 focus:outline-hidden focus:bg-green-900">
              <svg class="shrink-0 size-5" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z" />
                <polyline points="9 22 9 12 15 12 15 22" />
              </svg>
              Dashboard
            </a>
          </li>
          <li>
            <a href="<?= BASEURL; ?>/santri" type="button" class="w-full text-start flex items-center gap-x-3.5 py-2 px-2.5 text-sm text-white rounded-lg <?= ($currentUrl == 'santri') ? 'bg-green-900 font-bold' : 'font-medium'; ?> hover:bg-green-900 focus:outline-hidden focus:bg-green-900" aria-expanded="true">
              <svg class="shrink-0 size-5" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
                <circle cx="9" cy="7" r="4" />
                <path d="M22 21v-2a4 4 0 0 0-3-3.87" />
                <path d="M16 3.13a4 4 0 0 1 0 7.75" />
              </svg>
              <?php if (Role::checkRole('admin')) : ?>
                Santri
              <?php elseif (Role::checkRole('ustadz')) : ?>
                Santri Bimbingan
              <?php elseif (Role::checkRole('santri')) : ?>
                Profil
              <?php endif ; ?>
            </a>
          </li>
          <li>
            <a href="<?= BASEURL; ?>/jadwal" class="w-full flex items-center gap-x-3.5 py-2 px-2.5 text-sm text-white rounded-lg <?= ($currentUrl == 'jadwal') ? 'bg-green-900 font-bold' : 'font-medium'; ?> hover:bg-green-900 focus:outline-hidden focus:bg-green-900  " href="#">
              <svg class="shrink-0 size-5" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z" />
                <path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z" />
              </svg>
              Jadwal Pelajaran
            </a>
          </li>
          <li>
            <a href="<?= BASEURL; ?>/perizinan" type="button" class="w-full text-start flex items-center gap-x-3.5 py-2 px-2.5 text-sm text-white rounded-lg <?= ($currentUrl == 'perizinan') ? 'bg-green-900 font-bold' : 'font-medium'; ?> hover:bg-green-900 focus:outline-hidden focus:bg-green-900  " aria-expanded="true" aria-controls="account-accordion-child">
              <svg class="shrink-0 mt-0.5 size-5" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 4h3a1 1 0 0 1 1 1v15a1 1 0 0 1-1 1H6a1 1 0 0 1-1-1V5a1 1 0 0 1 1-1h3m0 3h6m-6 7 2 2 4-4m-5-9v4h4V3h-4Z" />
              </svg>
              Perizinan
            </a>
          </li>
          <?php if (Role::checkRole('admin') || Role::checkRole('santri')) : ?>
            <li>
              <a href="<?= BASEURL; ?>/pembayaran" class="w-full flex items-center gap-x-3.5 py-2 px-2.5 text-sm text-white rounded-lg <?= ($currentUrl == 'pembayaran') ? 'bg-green-900 font-bold' : 'font-medium'; ?> hover:bg-green-900 focus:outline-hidden focus:bg-green-900  " href="#">
                <svg class="shrink-0 mt-0.5 size-5" xmlns="http://www.w3.org/2000/svg" width="26" height="26" fill="none" viewBox="0 0 24 24">
                  <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 8h6m-6 4h6m-6 4h6M6 3v18l2-2 2 2 2-2 2 2 2-2 2 2V3l-2 2-2-2-2 2-2-2-2 2-2-2Z" />
                </svg>
                Pembayaran
              </a>
            </li>
          <?php endif; ?>
        </ul>
      </nav>
      <div class="p-3">
        <a href="<?= BASEURL; ?>/authentication/logout" class="w-full flex items-center gap-x-3.5 py-2 px-2.5 text-sm font-bold text-red-600 rounded-lg hover:bg-green-900 focus:outline-hidden focus:bg-green-900">
          <svg class="shrink-0 size-5 rotate-180" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H8m12 0-4 4m4-4-4-4M9 4H7a3 3 0 0 0-3 3v10a3 3 0 0 0 3 3h2" />
          </svg>
          <span>Log Out</span>
        </a>
      </div>
    </div>
  </div>
</div>