<div id="modal" tabindex="-1" class="hidden overflow-y-auto overflow-x-hidden fixed top-0 left-0 z-50 flex justify-center items-center w-screen md:inset-0 h-screen bg-black-rgba modal">
  <div class="relative p-4 w-full max-w-2xl h-full md:h-auto">
    <div class="relative  p-4 bg-white rounded-lg shadow sm:p-5">
      <div class="flex justify-between items-center pb-4 mb-4 rounded-t border-b sm:mb-5">
        <h3 class="text-lg font-semibold text-gray-900">
          <span class="modal-text">Tambah</span> Pembayaran
        </h3>
        <button type="button" class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm modal-close">
          <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
            <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path>
          </svg>
          <span class="sr-only">Close modal</span>
        </button>
      </div>
      <form action="<?= BASEURL; ?>/pembayaran/add" method="post" enctype="multipart/form-data" data-model="pembayaran">
        <div class="grid gap-4 mb-4 grid-cols-2">
          <?php if (Role::checkRole('admin')) : ?>
          <div class="col-span-2">
            <label for="id_santri" class="block mb-2 text-sm font-medium text-gray-900">Nama Santri</label>
            <select id="nama" name="id_santri" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5" required>
            </select>
          </div>

          <div>
            <label for="bulan" class="block mb-2 text-sm font-medium text-gray-900">Bulan</label>
            <select id="bulan" name="bulan" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg w-full p-2.5" required>
              <option value="Januari">Januari</option>
              <option value="Februari">Februari</option>
              <option value="Maret">Maret</option>
              <option value="April">April</option>
              <option value="Mei">Mei</option>
              <option value="Juni">Juni</option>
              <option value="Juli">Juli</option>
              <option value="Agustus">Agustus</option>
              <option value="September">September</option>
              <option value="Oktober">Oktober</option>
              <option value="November">November</option>
              <option value="Desember">Desember</option>
            </select>
          </div>

          <div>
            <label for="tahun" class="block mb-2 text-sm font-medium text-gray-900">Tahun</label>
            <input type="number" name="tahun" id="tahun" value="<?= date('Y') ?>" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg w-full p-2.5" required>
          </div>

          <div class="col-span-2">
            <label for="jumlah" class="block mb-2 text-sm font-medium text-gray-900">Nominal</label>
            <input type="number" name="jumlah" id="jumlah" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg w-full p-2.5" placeholder="Masukkan nominal pembayaran..." required>
          </div>
          <?php elseif (Role::checkRole('santri')) : ?>
          <input type="hidden" id="id_pembayaran" name="id_pembayaran" >
          <div class="col-span-2">
            <label for="metode_pembayaran" class="block mb-2 text-sm font-medium text-gray-900">Metode Pembayaran</label>
            <select id="metode_pembayaran" name="metode_pembayaran" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg w-full p-2.5" required>
              <option value="Transfer">Transfer</option>
              <option value="E-Wallet">E-Wallet</option>
              <option value="Cash">Cash</option>
            </select>
          </div>

          <div class="col-span-2">
            <label class="block mb-2 text-sm font-medium text-gray-900">Bukti Pembayaran</label>
            <label for="bukti_pembayaran" class="sr-only">Choose file</label>
            <input type="file" name="bukti_pembayaran" id="bukti_pembayaran" class="block w-full border border-gray-200 shadow-sm rounded-lg text-sm focus:z-10 focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none file:bg-gray-50 file:border-0 file:me-4 file:py-2.5 file:px-4" required>
            <div class="mt-1 text-sm text-gray-500 " id="user_avatar_help">Unggah bukti pembayaran dalam bentuk foto (.jpg/.jpeg/.png)</div>
          </div>
          <?php endif; ?>
          <div class="flex items-center space-x-4 col-span-2">
            <button type="submit" class="text-white bg-primary hover:bg-primary-800 focus:ring-4 focus:outline-none focus:ring-primary-300 font-medium rounded-lg text-sm px-5 py-2.5">
              <span class="modal-text">Tambah</span> Pembayaran
            </button>
            <button type="button" class="text-red-600 inline-flex items-center hover:text-white border border-red-600 hover:bg-red-600 focus:ring-4 focus:outline-none focus:ring-red-300 font-medium rounded-lg text-sm px-5 py-2.5 modal-close">
              Batal
            </button>
          </div>
        </div>
      </form>
    </div>
  </div>
</div>
<div id="modal-image" tabindex="-1" class="hidden overflow-y-auto overflow-x-hidden fixed top-0 left-0 z-50 flex justify-center items-center w-screen md:inset-0 h-screen bg-black-rgba">
  <div class="relative p-4 w-full max-w-2xl h-full md:h-auto">
    <div class="relative  p-4 bg-white rounded-lg shadow sm:p-5">
      <div class="flex justify-between items-center pb-4 mb-4 rounded-t border-b sm:mb-5">
        <h3 class="text-lg font-semibold text-gray-900">
          Bukti Pembayaran
        </h3>
        <button type="button" class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm modal-close">
          <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
            <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path>
          </svg>
          <span class="sr-only">Close modal</span>
        </button>
      </div>
      <div class="flex justify-center items-center">
         <img id="bukti-pembayaran-modal" class="w-fit h-fit max-h-120 object-scale-down rounded-md" src="" alt="Bukti Pembayaran">
      </div>
      </div>
    </div>
  </div>
</div>
