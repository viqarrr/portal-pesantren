<div class="w-full lg:ps-64">
  <div class="p-4 sm:p-6 space-y-4 sm:space-y-6 overflow-visible">
    <h1 class="text-gray-900 text-4xl font-bold">Data Pembayaran</h1>
    <div class="bg-white relative shadow-md sm:rounded-lg overflow-hidden">
      <div class="flex flex-col md:flex-row items-center justify-between space-y-3 md:space-y-0 md:space-x-4 p-4">
        <div class="w-full md:w-1/2">
          <form class="flex items-center" action="<?= BASEURL; ?>/pembayaran/search" method="post">
            <label for="simple-search" class="sr-only">Cari</label>
            <div class="relative w-full">
              <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                <svg class="w-5 h-5 text-gray-500" fill="currentColor" viewbox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                  <path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd" />
                </svg>
              </div>
              <input type="text" id="keyword" name="keyword" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary focus:border-primary block w-full pl-10 p-2" placeholder="Cari...">
            </div>
          </form>
        </div>
        <?php if (Role::checkRole('admin')) : ?>
          <div class="w-full md:w-auto flex flex-col md:flex-row space-y-2 md:space-y-0 items-stretch md:items-center justify-end md:space-x-3 flex-shrink-0">
            <button id="add-modal-toggle" type="button" class="flex items-center justify-center text-white bg-primary hover:bg-primary focus:ring-4 focus:ring-primary font-medium rounded-lg text-sm px-4 py-2 focus:outline-none">
              <svg class="h-3.5 w-3.5 mr-2" fill="currentColor" viewbox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                <path clip-rule="evenodd" fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" />
              </svg>
              Tambah Pembayaran
            </button>
          </div>
        <?php endif; ?>
      </div>

      <?php if (count($data['pembayaran']) > 0) : ?>
        <div class="overflow-x-auto">
          <table class="w-full text-sm text-left text-gray-500 divide-y divide-gray-200">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50">
              <tr>
                <th scope="col" class="px-4 py-3">Nama</th>
                <th scope="col" class="px-4 py-3">Bulan</th>
                <th scope="col" class="px-4 py-3">Tahun</th>
                <th scope="col" class="px-4 py-3">Jumlah</th>
                <th scope="col" class="px-4 py-3">Tanggal Bayar</th>
                <th scope="col" class="px-4 py-3">Metode Pembayaran</th>
                <th scope="col" class="px-4 py-3">Status</th>
                <th scope="col" class="px-4 py-3">
                  <span class="sr-only">Actions</span>
                </th>
              </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
              <?php foreach ($data['pembayaran'] as $pembayaran) : ?>
                <tr>
                  <th scope="row" class="px-4 py-3 font-medium text-gray-900 whitespace-nowrap"><?= ucwords($pembayaran['nama']); ?></th>
                  <td class="px-4 py-3"><?= $pembayaran['bulan']; ?></td>
                  <td class="px-4 py-3"><?= $pembayaran['tahun']; ?></td>
                  <td class="px-4 py-3">Rp <?= number_format($pembayaran['jumlah'], 0, ',', '.'); ?></td>
                  <td class="px-4 py-3"><?= $pembayaran['tanggal_bayar'] ?  ucwords($pembayaran['tanggal_bayar']) : '-'; ?></td>
                  <td class="px-4 py-3"><?= $pembayaran['metode_pembayaran'] ? $pembayaran['metode_pembayaran'] : '-'; ?></td>
                  <td class="size-px whitespace-nowrap">
                    <div class="px-6 py-3">
                      <span class="py-1 px-3 inline-flex items-center gap-x-1 text-xs font-medium <?= str_replace(" ", "", $pembayaran['status']); ?> rounded-full bg-teal-500/10 text-teal-500">
                        <?= ucwords($pembayaran['status']); ?>
                      </span>
                    </div>
                  </td>
                  <?php if (Role::checkRole('admin')) : ?>
                    <td class="px-4 py-3 relative">
                      <button id="dropdown-button" class="inline-flex items-center p-0.5 text-sm font-medium text-center text-gray-500 hover:text-gray-800 hover:bg-gray-50 border border-gray-300 shadow-sm rounded-md transition-all focus:outline-none dropdown-action-toggle" type="button">
                        <svg class="w-5 h-5" fill="currentColor" viewbox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                          <path d="M6 10a2 2 0 11-4 0 2 2 0 014 0zM12 10a2 2 0 11-4 0 2 2 0 014 0zM16 12a2 2 0 100-4 2 2 0 000 4z" />
                        </svg>
                      </button>
                      <div class="dropdown-action hidden absolute right-2 z-10 w-44 bg-white rounded divide-y divide-gray-100 shadow">
                        <ul class="py-1 text-sm text-gray-700" aria-labelledby="dropdown-button">
                          <li>
                            <button data-id="<?= $pembayaran['id_pembayaran']; ?>" class="w-full flex items-center gap-x-3 py-2 px-3 rounded-lg text-sm text-gray-800 hover:bg-gray-100 focus:outline-hidden focus:bg-gray-100 disabled:opacity-50 disabled:pointer-events-none view-modal-toggle" <?= $pembayaran['status'] == 'belum lunas' ? 'disabled' : ''; ?>>
                              <svg class="shrink-0 size-4" xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                                <path d="M1.92.506a.5.5 0 0 1 .434.14L3 1.293l.646-.647a.5.5 0 0 1 .708 0L5 1.293l.646-.647a.5.5 0 0 1 .708 0L7 1.293l.646-.647a.5.5 0 0 1 .708 0L9 1.293l.646-.647a.5.5 0 0 1 .708 0l.646.647.646-.647a.5.5 0 0 1 .708 0l.646.647.646-.647a.5.5 0 0 1 .801.13l.5 1A.5.5 0 0 1 15 2v12a.5.5 0 0 1-.053.224l-.5 1a.5.5 0 0 1-.8.13L13 14.707l-.646.647a.5.5 0 0 1-.708 0L11 14.707l-.646.647a.5.5 0 0 1-.708 0L9 14.707l-.646.647a.5.5 0 0 1-.708 0L7 14.707l-.646.647a.5.5 0 0 1-.708 0L5 14.707l-.646.647a.5.5 0 0 1-.708 0L3 14.707l-.646.647a.5.5 0 0 1-.801-.13l-.5-1A.5.5 0 0 1 1 14V2a.5.5 0 0 1 .053-.224l.5-1a.5.5 0 0 1 .367-.27zm.217 1.338L2 2.118v11.764l.137.274.51-.51a.5.5 0 0 1 .707 0l.646.647.646-.646a.5.5 0 0 1 .708 0l.646.646.646-.646a.5.5 0 0 1 .708 0l.646.646.646-.646a.5.5 0 0 1 .708 0l.646.646.646-.646a.5.5 0 0 1 .708 0l.646.646.646-.646a.5.5 0 0 1 .708 0l.509.509.137-.274V2.118l-.137-.274-.51.51a.5.5 0 0 1-.707 0L12 1.707l-.646.647a.5.5 0 0 1-.708 0L10 1.707l-.646.647a.5.5 0 0 1-.708 0L8 1.707l-.646.647a.5.5 0 0 1-.708 0L6 1.707l-.646.647a.5.5 0 0 1-.708 0L4 1.707l-.646.647a.5.5 0 0 1-.708 0l-.509-.51z" />
                                <path d="M3 4.5a.5.5 0 0 1 .5-.5h6a.5.5 0 1 1 0 1h-6a.5.5 0 0 1-.5-.5zm0 2a.5.5 0 0 1 .5-.5h6a.5.5 0 1 1 0 1h-6a.5.5 0 0 1-.5-.5zm0 2a.5.5 0 0 1 .5-.5h6a.5.5 0 1 1 0 1h-6a.5.5 0 0 1-.5-.5zm0 2a.5.5 0 0 1 .5-.5h6a.5.5 0 0 1 0 1h-6a.5.5 0 0 1-.5-.5zm8-6a.5.5 0 0 1 .5-.5h1a.5.5 0 0 1 0 1h-1a.5.5 0 0 1-.5-.5zm0 2a.5.5 0 0 1 .5-.5h1a.5.5 0 0 1 0 1h-1a.5.5 0 0 1-.5-.5zm0 2a.5.5 0 0 1 .5-.5h1a.5.5 0 0 1 0 1h-1a.5.5 0 0 1-.5-.5zm0 2a.5.5 0 0 1 .5-.5h1a.5.5 0 0 1 0 1h-1a.5.5 0 0 1-.5-.5z" />
                              </svg>
                              Lihat Bukti
                            </button>
                          </li>
                          <li>
                            <button data-id="<?= $pembayaran['id_pembayaran']; ?>" class=" w-full flex items-center gap-x-3 py-2 px-3 rounded-lg text-sm text-gray-800 hover:bg-gray-100 focus:outline-hidden focus:bg-gray-100 disabled:opacity-50 disabled:pointer-events-none print-button" <?= $pembayaran['status'] == 'belum lunas' ? 'disabled' : ''; ?>>
                              <svg class="size-4" xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                                <path d="M2.5 8a.5.5 0 1 0 0-1 .5.5 0 0 0 0 1z" />
                                <path d="M5 1a2 2 0 0 0-2 2v2H2a2 2 0 0 0-2 2v3a2 2 0 0 0 2 2h1v1a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2v-1h1a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-1V3a2 2 0 0 0-2-2H5zM4 3a1 1 0 0 1 1-1h6a1 1 0 0 1 1 1v2H4V3zm1 5a2 2 0 0 0-2 2v1H2a1 1 0 0 1-1-1V7a1 1 0 0 1 1-1h12a1 1 0 0 1 1 1v3a1 1 0 0 1-1 1h-1v-1a2 2 0 0 0-2-2H5zm7 2v3a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1v-3a1 1 0 0 1 1-1h6a1 1 0 0 1 1 1z" />
                              </svg>
                              Print
                              </b>
                          </li>
                          <li>
                            <a href="<?= BASEURL; ?>/pembayaran/delete/<?= $pembayaran['id_pembayaran']; ?>" class="flex items-center gap-x-3 py-2 px-3 rounded-lg text-sm text-red-500 hover:bg-gray-100 focus:outline-hidden focus:bg-gray-100 print-button" href="#">
                              <svg class="size-4.5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                              </svg>
                              Delete
                            </a>
                          </li>
                        </ul>
                    </td>
                  <?php elseif (Role::checkRole('santri')) : ?>
                    <td class="flex items-center px-6 py-4">
                      <?php if ($pembayaran['status'] == 'belum lunas') : ?>
                        <a data-id="<?= $pembayaran['id_pembayaran']; ?>" class="cursor-pointer font-medium text-green-600 edit-modal-toggle">Bayar</a>
                      <?php endif; ?>
                    </td>
                  <?php endif; ?>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
    </div>
  <?php else : ?>
    <div class="max-w-sm w-full min-h-100 flex flex-col justify-center items-center mx-auto px-6 py-4">
      <h2 class="mt-5 font-semibold text-gray-800">
        Tidak ada data pembayaran
      </h2>
      <?php if (Role::checkRole('admin') || Role::checkRole('ustadz')) : ?>
        <p class="mt-2 text-sm text-gray-600">
          Tambahkan data pembayaran terlebih dahulu.
        </p>

        <div class="mt-5 flex flex-col sm:flex-row gap-2">
          <button id="add-modal-toggle" type="button" class="py-2 px-3 inline-flex justify-center items-center gap-x-2 text-sm font-medium rounded-lg border border-transparent bg-primary text-white hover:bg-green-900 focus:outline-hidden focus:bg-green-900 disabled:opacity-50 disabled:pointer-events-none">
            <svg class="shrink-0 size-4" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M5 12h14" />
              <path d="M12 5v14" />
            </svg>
            Tambah Pembayaran
          </button>
        </div>
      <?php endif; ?>
    </div>
  <?php endif; ?>
  </div>
</div>
</div>


<div id="invoice-print" class="w-full fixed top-0 left-0 not-print:invisible print:visible">

  <div class="mb-5 pb-5 flex justify-between items-center border-b border-gray-200">
    <div>
      <h2 class="text-2xl font-semibold text-gray-800">Nota Pembayaran SPP</h2>
    </div>
  </div>



  <div class="grid grid-cols-2 gap-3">
    <div>
      <div class="grid space-y-3">
        <dl class="flex flex-row gap-x-3 text-sm">
          <dt class="min-w-36 max-w-50 text-gray-500">
            Namas siswa
          </dt>
          <dd class="text-gray-500">
            :
          </dd>
          <dd class="text-gray-800">
            <span id="nama" class="font-semibold"></span>
          </dd>
        </dl>

        <dl class="flex flex-col sm:flex-row gap-x-3 text-sm">
          <dt class="min-w-36 max-w-50 text-gray-500">
            Kelas
          </dt>
          <dd class="text-gray-500">
            :
          </dd>
          <dd class="font-medium text-gray-800">
            <span id="kelas"></span>
          </dd>
        </dl>
      </div>
    </div>


    <div>
      <div class="grid space-y-3">
        <dl class="flex flex-col sm:flex-row gap-x-3 text-sm">
          <dt class="min-w-36 max-w-50 text-gray-500">
            Nomor pembayaran
          </dt>
          <dd class="text-gray-500">
            :
          </dd>
          <dd class="font-medium text-gray-800">
            BP-SPP-<span id="id_pembayaran"></span><span class="tahun"></span>
          </dd>
        </dl>

        <dl class="flex flex-col sm:flex-row gap-x-3 text-sm">
          <dt class="min-w-36 max-w-50 text-gray-500">
            Periode pembayaran
          </dt>
          <dd class="text-gray-500">
            :
          </dd>
          <dd class="font-medium text-gray-800">
            <span class="bulan"></span> <span class="tahun"></span>
          </dd>
        </dl>

        <dl class="flex flex-col sm:flex-row gap-x-3 text-sm">
          <dt class="min-w-36 max-w-50 text-gray-500">
            Tanggal bayar
          </dt>
          <dd class="text-gray-500">
            :
          </dd>
          <dd class="font-medium text-gray-800">
            <span id="tanggal_bayar"></span>
          </dd>
        </dl>

        <dl class="flex flex-col sm:flex-row gap-x-3 text-sm">
          <dt class="min-w-36 max-w-50 text-gray-500">
            Metode Pembayaran
          </dt>
          <dd class="text-gray-500">
            :
          </dd>
          <dd class="font-medium text-gray-800">
            <span id="metode_pembayaran"></span>
          </dd>
        </dl>
      </div>
    </div>

  </div>



  <div class="mt-6 border border-gray-200 p-4 rounded-lg space-y-4">
    <div class="grid grid-cols-3">
      <div class="col-span-2 text-xs font-medium text-gray-500 uppercase">Item</div>
      <div class="text-end text-xs font-medium text-gray-500 uppercase">Jumlah</div>
    </div>

    <div class="hidden sm:block border-b border-gray-200"></div>

    <div class="grid grid-cols-3 gap-2">
      <div class="col-span-2">
        <h5 class="sm:hidden text-xs font-medium text-gray-500 uppercase">Item</h5>
        <p class="font-medium text-gray-800">Pembayaran SPP <span class="bulan"></span> <span class="tahun"></span></p>
      </div>
      <div>
        <h5 class="sm:hidden text-xs font-medium text-gray-500 uppercase">Jumlah</h5>
        <p class="sm:text-end text-gray-800">Rp <span class="jumlah"></span></p>
      </div>
    </div>

    <div class="sm:hidden border-b border-gray-200"></div>
  </div>



  <div class="mt-8 flex justify-end">
    <div class="w-full max-w-2xl sm:text-end space-y-2">

      <div class="grid grid-cols-1 gap-3 sm:gap-2">
        <dl class="grid grid-cols-4 gap-x-3 text-sm">
          <dt class="col-span-3 text-gray-500">Subotal:</dt>
          <dd class="font-medium text-gray-800">Rp <span class="jumlah"></dd>
        </dl>

        <dl class="grid grid-cols-4 gap-x-3 text-sm">
          <dt class="col-span-3 text-gray-500">Total:</dt>
          <dd class="font-medium text-gray-800">Rp <span class="jumlah"></dd>
        </dl>

        <dl class="grid grid-cols-4 gap-x-3 text-sm">
          <dt class="col-span-3 text-gray-500">Jumlah yang dibayarkan:</dt>
          <dd class="font-medium text-gray-800">Rp <span class="jumlah"></dd>
        </dl>
      </div>

    </div>
  </div>

</div>