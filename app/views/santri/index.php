<div class="w-full lg:ps-64">
  <div class="p-4 sm:p-6 space-y-4 sm:space-y-6 overflow-visible">
    <h1 class="text-gray-900 text-4xl font-bold">Data Santri</h1>
    <div class="bg-white relative shadow-md sm:rounded-lg overflow-hidden">
      <div class="flex flex-col md:flex-row items-center justify-between space-y-3 md:space-y-0 md:space-x-4 p-4 z-0">
        <?php if (count($data['santri']) > 0) : ?>
          <div class="w-full md:w-1/2">
            <form class="flex items-center" action="<?= BASEURL; ?>/santri/search" method="post">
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
                Tambah Santri
              </button>
            </div>
          <?php endif; ?>
      </div>
      <div class="overflow-x-auto">
        <table class="text-sm text-left text-gray-500 min-w-full divide-y divide-gray-200">
          <thead class="text-xs text-gray-700 uppercase bg-gray-50">
            <tr>
              <th scope="col" class="px-4 py-3 nama">Nama Santri</th>
              <th scope="col" class="px-4 py-3 nama">Kelas</th>
              <th scope="col" class="px-4 py-3">Jenis Kelamin</th>
              <th scope="col" class="px-4 py-3">Tempat, Tanggal Lahir</th>
              <th scope="col" class="px-4 py-3">Tanggal Masuk</th>
              <th scope="col" class="px-4 py-3">Nama Orang Tua</th>
              <th scope="col" class="px-4 py-3">Alamat</th>
              <th scope="col" class="px-4 py-3">Status</th>
              <?php if (Role::checkRole('admin')) : ?>
                <th scope="col" class="px-4 py-3">
                  <span class="sr-only">Actions</span>
                </th>
              <?php endif; ?>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-200">
            <?php foreach ($data['santri'] as $santri) : ?>
              <tr>
                <th scope="row" class="flex items-center px-6 py-4 text-gray-900 whitespace-nowrap ">
                  <img class="w-10 h-10 object-cover rounded-full" src="<?= BASEURL . '/img/' . $santri['foto']; ?>" alt="Jese image">
                  <div class="ps-3 pe-5">
                    <div class="text-base font-semibold"><?= ucwords($santri['nama']); ?></div>
                  </div>
                </th>
                <td class="px-4 py-3"><?= $santri['kelas']; ?></td>
                <td class="px-4 py-3"><?= ucwords($santri['jenis_kelamin']); ?></td>
                <td class="px-4 py-3"><?= ucwords($santri['tempat_lahir']) . ', ' .  $santri['tanggal_lahir']; ?></td>
                <td class="px-4 py-3"><?= $santri['tanggal_masuk']; ?></td>
                <td class="px-4 py-3"><?= ucwords($santri['nama_ortu']); ?></td>
                <td class="px-4 py-3"><?= ucwords($santri['alamat']); ?></td>
                <td class="size-px whitespace-nowrap">
                  <div class="px-6 py-3">
                    <span class="py-1 px-3 inline-flex items-center gap-x-1 text-xs font-medium <?= $santri['status']; ?> rounded-full">
                      <?= ucwords($santri['status']); ?>
                    </span>
                  </div>
                </td>
                <?php if (Role::checkRole('admin')) : ?>
                  <td class="flex items-center px-6 py-4">
                    <a data-id="<?= $santri['id']; ?>" class="font-medium text-green-600 cursor-pointer edit-modal-toggle">Edit</a>
                    <a href="<?= BASEURL; ?>/santri/delete/<?= $santri['id']; ?>" class="font-medium text-red-600  ms-3">Hapus</a>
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
        Tidak ada data santri
      </h2>
      <p class="mt-2 text-sm text-gray-600">
        Tambahkan data santri terlebih dahulu.
      </p>

      <div class="mt-5 flex flex-col sm:flex-row gap-2">
        <button id="add-modal-toggle" type="button" class="py-2 px-3 inline-flex justify-center items-center gap-x-2 text-sm font-medium rounded-lg border border-transparent bg-primary text-white hover:bg-green-900 focus:outline-hidden focus:bg-green-900 disabled:opacity-50 disabled:pointer-events-none">
          <svg class="shrink-0 size-4" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M5 12h14" />
            <path d="M12 5v14" />
          </svg>
          Tambah Santri
        </button>
      </div>
    </div>
  <?php endif; ?>
  </div>
</div>