<div id="modal" tabindex="-1" class="hidden overflow-y-auto overflow-x-hidden fixed top-0 left-0 z-100 flex justify-center items-center w-screen md:inset-0 h-screen bg-black-rgba modal">
  <div class="relative p-4 w-full max-w-2xl h-full md:h-auto">
    <div class="relative  p-4 bg-white rounded-lg shadow sm:p-5">
      <div class="flex justify-between items-center pb-4 mb-4 rounded-t border-b sm:mb-5">
        <h3 class="text-lg font-semibold text-gray-900">
          <span class="modal-text">Tambah</span> Jadwal
        </h3>
        <button type="button" class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm p-1.5 ml-auto inline-flex items-center modal-close">
          <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
            <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path>
          </svg>
          <span class="sr-only">Close modal</span>
        </button>
      </div>
      <form action="<?= BASEURL; ?>/jadwal/add" method="post" data-model="jadwal">
        <div class="grid gap-4 mb-4 grid-cols-2">
          <input type="hidden" id="id_jadwal" name="id_jadwal">
          <div class="col-span-2">
            <label for="hari" class="block mb-2 text-sm font-medium text-gray-900">Hari</label>
            <select id="hari" name="hari" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5">
              <option disabled selected hidden>Pilih Hari</option>
              <option value="senin">Senin</option>
              <option value="selasa">Selasa</option>
              <option value="rabu">Rabu</option>
              <option value="kamis">Kamis</option>
              <option value="jumat">Jumat</option>
              <option value="sabtu">Sabtu</option>
            </select>
          </div>
          <div>
            <label for="materi" class="block mb-2 text-sm font-medium text-gray-900">Materi</label>
            <select id="materi" name="materi" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5">
              <option disabled selected hidden>Pilih Materi</option>
            </select>
          </div>
          <div>
            <label for="ustadz" class="block mb-2 text-sm font-medium text-gray-900">Ustadz</label>
            <select id="ustadz" name="ustadz" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5">
              <option disabled selected hidden>Pilih Ustadz Pengajar</option>
            </select>
          </div>
          <div>
            <label for="Materi" class="block mb-2 text-sm font-medium text-gray-900">Waktu</label>
            <select name="waktu" id="waktu" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary focus:border-primary block w-full p-2.5">
              <option disabled selected hidden>Pilih Waktu</option>
            </select>
          </div>
          <div>
            <label for="kelas" class="block mb-2 text-sm font-medium text-gray-900">Kelas</label>
            <input type="text" name="kelas" id="kelas" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary focus:border-primary block w-full p-2.5" placeholder="Masukkan nama ruangan..." required>
          </div>
          <div class="flex items-center space-x-4">
            <button type="submit" class="text-white bg-primary hover:bg-primary-800 focus:ring-4 focus:outline-none focus:ring-primary-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center">
              <span class="modal-text">Tambah</span> Jadwal
            </button>
            <button type="button" class="text-red-600 inline-flex items-center hover:text-white border border-red-600 hover:bg-red-600 focus:ring-4 focus:outline-none focus:ring-red-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center modal-close">
              Batal
            </button>
          </div>
      </form>
    </div>
  </div>
</div>
</div>
<div id="modal-ustadz" tabindex="-1" class="hidden overflow-y-auto overflow-x-hidden fixed top-0 left-0 z-100 flex justify-center items-center w-screen md:inset-0 h-screen bg-black-rgba modal">
  <div class="relative p-4 w-full max-w-2xl h-full md:h-auto">
    <div class="relative  p-4 bg-white rounded-lg shadow sm:p-5">
      <div class="flex justify-between items-center pb-4 mb-4 rounded-t border-b sm:mb-5">
        <h3 class="text-lg font-semibold text-gray-900">
          Tambah Ustadz
        </h3>
        <button type="button" class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm p-1.5 ml-auto inline-flex items-center modal-close">
          <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
            <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path>
          </svg>
          <span class="sr-only">Close modal</span>
        </button>
      </div>
      <form action="<?= BASEURL; ?>/ustadz/add" method="post" data-model="jadwal">
        <div class="grid gap-4 mb-4 grid-cols-2">
          <div class="col-span-2">
            <label for="ustadz" class="block mb-2 text-sm font-medium text-gray-900">Nama Ustadz</label>
            <input type="text" name="ustadz" id="ustadz" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary focus:border-primary block w-full p-2.5" placeholder="Masukkan nama ustadz..." required>
          </div>
          <div class="col-span-2">
            <label for="nip" class="block mb-2 text-sm font-medium text-gray-900">Nomor Induk Pegawai</label>
            <input type="text" inputmode="numeric" maxlength="20" name="nip" id="nip" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary focus:border-primary block w-full p-2.5" placeholder="Masukkan Nomor Induk Pegawai..." required>
          </div>
          <div class="flex items-center space-x-4">
            <button type="submit" class="text-white bg-primary hover:bg-primary-800 focus:ring-4 focus:outline-none focus:ring-primary-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center">
              Tambah Ustadz
            </button>
            <button type="button" class="text-red-600 inline-flex items-center hover:text-white border border-red-600 hover:bg-red-600 focus:ring-4 focus:outline-none focus:ring-red-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center modal-close">
              Batal
            </button>
          </div>
      </form>
    </div>
  </div>
</div>
</div>
<div id="modal-waktu" tabindex="-1" class="hidden overflow-y-auto overflow-x-hidden fixed top-0 left-0 z-100 flex justify-center items-center w-screen md:inset-0 h-screen bg-black-rgba modal">
  <div class="relative p-4 w-full max-w-2xl h-full md:h-auto">
    <div class="relative  p-4 bg-white rounded-lg shadow sm:p-5">
      <div class="flex justify-between items-center pb-4 mb-4 rounded-t border-b sm:mb-5">
        <h3 class="text-lg font-semibold text-gray-900">
          Tambah Waktu
        </h3>
        <button type="button" class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm p-1.5 ml-auto inline-flex items-center modal-close">
          <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
            <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path>
          </svg>
          <span class="sr-only">Close modal</span>
        </button>
      </div>
      <form action="<?= BASEURL; ?>/jadwal/addWaktu" method="post" data-model="jadwal">
        <div class="grid gap-4 mb-4 grid-cols-2">
          <div class="col-span-2">
            <label for="waktu" class="block mb-2 text-sm font-medium text-gray-900">Waktu</label>
            <input type="text" name="waktu" id="waktu" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary focus:border-primary block w-full p-2.5" placeholder="Masukkan waktu..." required>
          </div>
          <div class="flex items-center space-x-4">
            <button type="submit" class="text-white bg-primary hover:bg-primary-800 focus:ring-4 focus:outline-none focus:ring-primary-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center">
              Tambah Waktu
            </button>
            <button type="button" class="text-red-600 inline-flex items-center hover:text-white border border-red-600 hover:bg-red-600 focus:ring-4 focus:outline-none focus:ring-red-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center modal-close">
              Batal
            </button>
          </div>
      </form>
    </div>
  </div>
</div>
</div>
<div id="modal-materi" tabindex="-1" class="hidden overflow-y-auto overflow-x-hidden fixed top-0 left-0 z-100 flex justify-center items-center w-screen md:inset-0 h-screen bg-black-rgba modal">
  <div class="relative p-4 w-full max-w-2xl h-full md:h-auto">
    <div class="relative  p-4 bg-white rounded-lg shadow sm:p-5">
      <div class="flex justify-between items-center pb-4 mb-4 rounded-t border-b sm:mb-5">
        <h3 class="text-lg font-semibold text-gray-900">
          Tambah Materi
        </h3>
        <button type="button" class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm p-1.5 ml-auto inline-flex items-center modal-close">
          <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
            <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path>
          </svg>
          <span class="sr-only">Close modal</span>
        </button>
      </div>
      <form action="<?= BASEURL; ?>/jadwal/addMateri" method="post" data-model="jadwal">
        <div class="grid gap-4 mb-4 grid-cols-2">
          <div class="col-span-2">
            <label for="materi" class="block mb-2 text-sm font-medium text-gray-900">Materi</label>
            <input type="text" name="materi" id="materi" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary focus:border-primary block w-full p-2.5" placeholder="Masukkan materi..." required>
          </div>
          <div class="flex items-center space-x-4">
            <button type="submit" class="text-white bg-primary hover:bg-primary-800 focus:ring-4 focus:outline-none focus:ring-primary-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center">
              Tambah Materi
            </button>
            <button type="button" class="text-red-600 inline-flex items-center hover:text-white border border-red-600 hover:bg-red-600 focus:ring-4 focus:outline-none focus:ring-red-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center modal-close">
              Batal
            </button>
          </div>
      </form>
    </div>
  </div>
</div>
</div>