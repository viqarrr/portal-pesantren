<section class="bg-gray-50">
  <div class="flex flex-col items-center justify-center px-6 py-8 mx-auto md:h-screen lg:py-0 overflow-y-auto">
    <div href="#" class="flex items-center mb-6 text-2xl font-semibold text-gray-900">
      <svg class="mx-3" xmlns="http://www.w3.org/2000/svg" width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-school-icon lucide-school">
        <path d="M14 22v-4a2 2 0 1 0-4 0v4" />
        <path d="m18 10 3.447 1.724a1 1 0 0 1 .553.894V20a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2v-7.382a1 1 0 0 1 .553-.894L6 10" />
        <path d="M18 5v17" />
        <path d="m4 6 7.106-3.553a2 2 0 0 1 1.788 0L20 6" />
        <path d="M6 5v17" />
        <circle cx="12" cy="9" r="2" />
      </svg>
      <span class="text-4xl font-bold">Lorem Ipsum</span>
    </div>
    <div class="w-full bg-white rounded-lg shadow md:mt-0 sm:max-w-md xl:p-0">
      <div class="p-6 space-y-4 md:space-y-6 sm:p-8">
        <h1 class="text-xl font-bold leading-tight tracking-tight text-gray-900 md:text-2xl">
          Daftar sebagai Ustadz
        </h1>
        <form class="space-y-4 md:space-y-6" action="<?= BASEURL; ?>/authentication/register/ustadz" method="post">
          <div>
            <label for="nama" class="block mb-2 text-sm font-medium text-gray-900">Nama Lengkap</label>
            <input type="text" name="nama" id="nama" class="bg-gray-50 border border-gray-300 text-gray-900 rounded-lg focus:ring-primary focus:border-primary block w-full p-2.5" placeholder="Masukkan username anda" required="">
          </div>
          <div>
            <label for="nip" class="block mb-2 text-sm font-medium text-gray-900">Nomor Induk Pegawai</label>
            <input type="text" name="nip" id="nip" inputmode="numeric" maxlength="20" class="bg-gray-50 border border-gray-300 text-gray-900 rounded-lg focus:ring-primary focus:border-primary block w-full p-2.5" placeholder="Masukkan username anda" required="">
          </div>
          <div>
            <label for="username" class="block mb-2 text-sm font-medium text-gray-900">Username</label>
            <input type="username" name="username" id="username" class="bg-gray-50 border border-gray-300 text-gray-900 rounded-lg focus:ring-primary focus:border-primary block w-full p-2.5" placeholder="Masukkan username anda" required="">
          </div>
          <div>
            <label for="password" class="block mb-2 text-sm font-medium text-gray-900">Password</label>
            <input type="password" name="password" id="password" placeholder="••••••••" class="bg-gray-50 border border-gray-300 text-gray-900 rounded-lg focus:ring-primary focus:border-primary block w-full p-2.5" required="">
          </div>
          <div>
            <label for="confirm-password" class="block mb-2 text-sm font-medium text-gray-900">Konfirmasi Password</label>
            <input type="password" name="confirm-password" id="confirm-password" placeholder="••••••••" class="bg-gray-50 border border-gray-300 text-gray-900 rounded-lg focus:ring-primary focus:border-primary block w-full p-2.5" required="">
          </div>
          <button type="submit" class="w-full text-white bg-primary hover:bg-primary-700 focus:ring-4 focus:outline-none focus:ring-primary-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center">Daftar</button>
          <p class="text-sm font-light text-gray-500 dark:text-gray-400">
            Sudah memiliki akun? <a href="<?= BASEURL; ?>/authentication" class="font-medium text-primary hover:underline">Masuk</a>
          </p>
        </form>
      </div>
    </div>
  </div>
</section>