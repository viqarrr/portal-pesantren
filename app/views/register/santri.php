<div class="flex flex-col items-center justify-center px-6 py-8 mx-auto max-w-7xl sm:px-6 lg:px-8 md:h-screen lg:py-0">
  <div class="bg-white rounded-xl shadow-xs p-4 sm:p-7 ">
    <div class="text-center mb-8">
      <h2 class="text-2xl md:text-3xl font-bold text-gray-800">
        Daftar Sebagai Santri
      </h2>
    </div>

    <form action="<?= BASEURL; ?>/authentication/register/santri" method="post" enctype="multipart/form-data" id="santri" class="grid grid-cols-1 lg:grid-cols-2 gap-4 items-center">
      <div class="space-y-3">
        <div class="py-6 first:pt-0 last:pb-0 border-t first:border-transparent border-gray-200">
          <label for="af-payment-billing-contact" class="inline-block text-sm font-medium">
            Informasi Akun
          </label>

          <div class="mt-2 space-y-3">
            <input id="username" name="username" type="text" class="bg-gray-50 border border-gray-300 text-gray-900 rounded-lg focus:ring-primary focus:border-primary block w-full py-2 px-3" placeholder="Username" required>
            <input type="password" id="password" name="password" class="bg-gray-50 border border-gray-300 text-gray-900 rounded-lg focus:ring-primary focus:border-primary block w-full py-2 px-3" placeholder="Password" required>
            <input type="password" id="confirm-password" name="confirm-password" class="bg-gray-50 border border-gray-300 text-gray-900 rounded-lg focus:ring-primary focus:border-primary block w-full py-2 px-3" placeholder="Confirm Password" required>
          </div>
        </div>

        <div class="py-6 first:pt-0 last:pb-0 border-t first:border-transparent border-gray-200">
          <label for="foto" class="inline-block text-sm font-medium">
            Foto Santri
          </label>
          <input type="file" name="foto" id="foto" class="block w-full border border-gray-200 shadow-sm rounded-lg text-sm focus:z-10 focus:border-primary focus:ring-primary disabled:opacity-50 disabled:pointer-events-none file:bg-gray-50 file:border-0 file:me-4 file:py-2.5 file:px-4 mt-2" required>
        </div>
      </div>

      <div class="space-y-3">
        <div class="py-6 first:pt-0 last:pb-0 border-t first:border-transparent border-gray-200">
          <label class="inline-block text-sm font-medium">
            Profil Santri
          </label>

          <div class="mt-2 space-y-3">
            <input type="text" id="nama" name="nama" class="bg-gray-50 border border-gray-300 text-gray-900 rounded-lg focus:ring-primary focus:border-primary block w-full py-2 px-3" placeholder="Nama Lengkap" required>
            <select id="jenis_kelamin" name="jenis_kelamin" class="bg-gray-50 border border-gray-300 text-gray-900 rounded-lg focus:ring-primary focus:border-primary block w-full py-2 px-3">
              <option disabled selected hidden>Jenis Kelamin</option>
              <option value="laki-laki">Laki-laki</option>
              <option value="perempuan">Perempuan</option>
            </select>
            <div class="flex flex-col sm:flex-row gap-3">
              <input type="text" id="tempat_lahir" name="tempat_lahir" class="bg-gray-50 border border-gray-300 text-gray-900 rounded-lg focus:ring-primary focus:border-primary block w-full py-2 px-3" placeholder="Tempat Lahir" required>
              <input type="text" onfocus="(this.type='date')" id="tanggal_lahir" name="tanggal_lahir" class="bg-gray-50 border border-gray-300 text-gray-900 rounded-lg focus:ring-primary focus:border-primary block w-full py-2 px-3" placeholder="Tanggal Lahir" required>
            </div>
            <input type="text" id="nama_ortu" name="nama_ortu" class="bg-gray-50 border border-gray-300 text-gray-900 rounded-lg focus:ring-primary focus:border-primary block w-full py-2 px-3" placeholder="Nama Orang Tua" required>
            <input type="text" id="alamat" name="alamat" class="bg-gray-50 border border-gray-300 text-gray-900 rounded-lg focus:ring-primary focus:border-primary block w-full py-2 px-3" placeholder="Alamat" required>
            <div class="flex flex-col sm:flex-row gap-3">
              <input type="text" id="kelas" name="kelas" class="bg-gray-50 border border-gray-300 text-gray-900 rounded-lg focus:ring-primary focus:border-primary block w-full py-2 px-3" placeholder="Kelas" required>
              <input type="text" onfocus="(this.type='date')" id="tanggal_masuk" name="tanggal_masuk" class="bg-gray-50 border border-gray-300 text-gray-900 rounded-lg focus:ring-primary focus:border-primary block w-full py-2 px-3" placeholder="Tanggal Masuk" required>
            </div>
          </div>
        </div>
      </div>
      <div class=" pt-4 col-span-2 flex flex-col justify-center items-center gap-4">
        <button type="submit" class="w-full text-white bg-primary hover:bg-primary-700 focus:ring-4 focus:ring-primary-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center focus:outline-hidden disabled:opacity-50 disabled:pointer-events-none">
          Daftar
        </button>
        <p class="text-sm font-normal text-gray-600 dark:text-gray-400">
          Sudah memiliki akun? <a href="<?= BASEURL; ?>/authentication" class="font-medium text-primary hover:underline">Masuk</a>
        </p>
      </div>
    </form>
  </div>
</div
  </div