<div id="modal" tabindex="-1" class="hidden overflow-y-auto overflow-x-hidden fixed top-0 left-0 z-50 flex justify-center items-center w-screen md:inset-0 h-screen bg-black-rgba modal">
  <div class="relative p-4 w-full max-w-2xl h-full md:h-auto">
    <div class="relative  p-4 bg-white rounded-lg shadow sm:p-5">
      <div class="flex justify-between items-center pb-4 mb-4 rounded-t border-b sm:mb-5">
        <h3 class="text-lg font-semibold text-gray-900">
          <span class="modal-text">Tambah</span> Santri
        </h3>
        <button type="button" class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm p-1.5 ml-auto inline-flex items-center modal-close">
          <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
            <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path>
          </svg>
          <span class="sr-only">Close modal</span>
        </button>
      </div>
      <form action="<?= BASEURL; ?>/santri/add" method="post" data-model="santri" enctype="multipart/form-data">
        <input type="hidden" id="id_santri" name="id_santri">
        <input type="hidden" id="previousImage" name="previousImage">
        <div class="grid gap-4 mb-4 grid-cols-2">
          <div>
            <label for="nama" class="block mb-2 text-sm font-medium text-gray-900">Nama</label>
            <input type="text" name="nama" id="nama" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary focus:border-primary block w-full p-2.5" placeholder="Masukkan nama santri" required>
          </div>
          <div>
            <label for="jenis_kelamin" class="block mb-2 text-sm font-medium text-gray-900">Jenis Kelamin</label>
            <select id="jenis_kelamin" name="jenis_kelamin" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5">
              <option selected="">Laki-laki</option>
              <option value="TV">Perempuan</option>
            </select>
          </div>
          <div>
            <label for="tempat_lahir" class="block mb-2 text-sm font-medium text-gray-900">Tempat Lahir</label>
            <input type="text" name="tempat_lahir" id="tempat_lahir" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary focus:border-primary block w-full p-2.5" placeholder="contoh: Jakarta" required>
          </div>
          <div>
            <label for="tanggal_lahir" class="block mb-2 text-sm font-medium text-gray-900">Tanggal Lahir</label>
            <input type="date" name="tanggal_lahir" id="tanggal_lahir" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary focus:border-primary block w-full p-2.5" placeholder="$299" required>
          </div>
          <div>
            <label class="block mb-2 text-sm font-medium text-gray-900">Foto Santri</label>
            <label for="foto" class="sr-only">Choose file</label>
            <input type="file" name="foto" id="foto" class="block w-full border border-gray-200 shadow-sm rounded-lg text-sm focus:z-10 focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none file:bg-gray-50 file:border-0 file:me-4 file:py-2.5 file:px-4" required>
            <div class="mt-1 text-sm text-gray-500 " id="user_avatar_help">Unggah foto formal santri</div>
          </div>
          <div>
            <label for="tanggal_masuk" class="block mb-2 text-sm font-medium text-gray-900">Tanggal Masuk</label>
            <input type="date" name="tanggal_masuk" id="tanggal_masuk" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary focus:border-primary block w-full p-2.5" required>
          </div>
          <div>
            <label for="kelas" class="block mb-2 text-sm font-medium text-gray-900">Kelas</label>
            <input type="text" name="kelas" id="kelas" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary focus:border-primary block w-full p-2.5" placeholder="Masukkan kelas santri" required>
          </div>
          <div>
            <label for="ustadz" class="block mb-2 text-sm font-medium text-gray-900">Ustadz Pembimbing</label>
            <select id="ustadz" name="id_ustadz" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5">
            </select>
          </div>
          <div class="col-span-2">
            <label for="alamat" class="block mb-2 text-sm font-medium text-gray-900">Alamat</label>
            <input type="text" name="alamat" id="alamat" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary focus:border-primary block w-full p-2.5" placeholder="Masukkan alamat santri" required>
          </div>
          <div class="col-span-2">
            <label for="nama_ortu" class="block mb-2 text-sm font-medium text-gray-900">Nama Orang Tua</label>
            <input type="text" name="nama_ortu" id="nama_ortu" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary focus:border-primary block w-full p-2.5" placeholder="Masukkan nama orang tua santri" required>
          </div>
        </div>
        <div class="col-span-2 mb-5" id="status">
          <label for="status" class="block mb-2 text-sm font-medium text-gray-900">Status</label>
          <select id="status" name="status" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5">
            <option value="aktif">Aktif</option>
            <option value="keluar">Keluar</option>
            <option value="alumni">Alumni</option>
          </select>
        </div>
        <div class="flex items-center space-x-4">
          <button type="submit" class="text-white bg-primary hover:bg-primary-800 focus:ring-4 focus:outline-none focus:ring-primary-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center">
            <span class="modal-text">Tambah</span> Santri
          </button>
          <button type="button" class="text-red-600 inline-flex items-center hover:text-white border border-red-600 hover:bg-red-600 focus:ring-4 focus:outline-none focus:ring-red-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center modal-close">
            Batal
          </button>
        </div>
      </form>
    </div>
  </div>
</div>