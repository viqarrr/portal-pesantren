<div id="modal" tabindex="-1" class="hidden overflow-y-auto overflow-x-hidden fixed top-0 left-0 z-50 flex justify-center items-center w-screen md:inset-0 h-screen bg-black-rgba modal">
  <div class="relative p-4 w-full max-w-2xl h-full md:h-auto">
    <div class="relative  p-4 bg-white rounded-lg shadow sm:p-5">
      <div class="flex justify-between items-center pb-4 mb-4 rounded-t border-b sm:mb-5">
        <h3 class="text-lg font-semibold text-gray-900">
          <?php if (Role::checkRole('admin')) : ?>
            <span class="modal-text">Tambah</span> Perizinan
          <?php elseif (Role::checkRole('santri')) : ?>
            Ajukan Perizinan
          <?php endif; ?>
        </h3>
        <button type="button" id="modal-close" class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm p-1.5 ml-auto inline-flex items-center modal-close">
          <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
            <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path>
          </svg>
          <span class="sr-only">Close modal</span>
        </button>
      </div>
      <form action="<?= BASEURL; ?>/perizinan/add" method="post" data-model="perizinan">
        <input type="hidden" id="id_perizinan" name="id_perizinan">
        <input type="hidden" id="id_santri" name="id_santri" value="<?= Role::checkRole('santri') ? $_SESSION['id'] : ""; ?>">
        <div class="grid gap-4 mb-4 grid-cols-2">
          <?php if (Role::checkRole('admin')) : ?>
            <div class="col-span-2">
              <label for="id_santri" class="block mb-2 text-sm font-medium text-gray-900">Nama Santri</label>
              <select id="nama" name="id_santri" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5" required>
              </select>
            </div>
          <?php endif; ?>
          <div>
            <label for="tanggal_izin" class="block mb-2 text-sm font-medium text-gray-900">Tanggal Izin</label>
            <input type="date" name="tanggal_izin" id="tanggal_izin" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary focus:border-primary block w-full p-2.5">
          </div>
          <div>
            <label for="tanggal_kembali" class="block mb-2 text-sm font-medium text-gray-900">Tanggal Kembali</label>
            <input type="date" name="tanggal_kembali" id="tanggal_kembali" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary focus:border-primary block w-full p-2.5" placeholder="$299">
          </div>
          <div class="col-span-2">
            <label for="alasan" class="block mb-2 text-sm font-medium text-gray-900">Alasan</label>
            <textarea id="alasan" name="alasan" rows="5" class="block p-2.5 w-full text-sm text-gray-900 bg-gray-50 rounded-lg border border-gray-300 focus:ring-primary-500 focus:border-primary-500" placeholder="Masukkan alasan izin..."></textarea>
          </div>
        </div>
        <div class="col-span-2 mb-5" id="status">
          <label for="status" class="block mb-2 text-sm font-medium text-gray-900">Status</label>
          <select id="status" name="status" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5">
            <option value="diajukan">Diajukan</option>
            <option value="disetujui">Disetujui</option>
            <option value="ditolak">Ditolak</option>
            <option value="selesai">Selesai</option>
          </select>
        </div>
        <div class="flex items-center space-x-4">
          <button type="submit" class="text-white bg-primary hover:bg-primary-800 focus:ring-4 focus:outline-none focus:ring-primary-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center">
            <?php if (Role::checkRole('admin')) : ?>
              <span class="modal-text">Tambah</span> Perizinan
            <?php elseif (Role::checkRole('santri')) : ?>
              Ajukan Perizinan
            <?php endif; ?>
          </button>
          <button type="button" class="text-red-600 inline-flex items-center hover:text-white border border-red-600 hover:bg-red-600 focus:ring-4 focus:outline-none focus:ring-red-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center modal-close">
            Batal
          </button>
        </div>
      </form>
    </div>
  </div>
</div>