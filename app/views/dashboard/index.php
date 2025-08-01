<div class="w-full lg:ps-64">
  <div class="p-4 sm:p-6 space-y-4 sm:space-y-6">
    <h1 class="text-gray-900 text-4xl font-bold">Halo, <?= ucwords($_SESSION['full_name']); ?>
      <?php if (Role::checkRole('santri')) : ?>
        <?= ucwords($data['santri']['kelas']); ?>
      <?php endif; ?>
    </h1>
    <div class="flex flex-col gap-2 sm:gap-4">
      <?php if (Role::checkRole('admin') || Role::checkRole('ustadz')) : ?>
        <a href="<?= BASEURL; ?>/santri"
          class="flex flex-row justify-start items-center bg-white border border-gray-200 shadow-2xs rounded-xl">
          <svg class="shrink-0 pl-5" xmlns="http://www.w3.org/2000/svg" width="84" height="84" viewBox="0 0 24 24"
            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
            class="lucide lucide-school-icon lucide-school">
            <path d="M14 22v-4a2 2 0 1 0-4 0v4" />
            <path
              d="m18 10 3.447 1.724a1 1 0 0 1 .553.894V20a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2v-7.382a1 1 0 0 1 .553-.894L6 10" />
            <path d="M18 5v17" />
            <path d="m4 6 7.106-3.553a2 2 0 0 1 1.788 0L20 6" />
            <path d="M6 5v17" />
            <circle cx="12" cy="9" r="2" />
          </svg>
          <div class="p-4 md:p-5">
            <div class="flex items-center gap-x-2">
              <p class="text-xs uppercase text-gray-500 ">
                <?php if (Role::checkRole('admin')) : ?>
                  Jumlah Santri
                <?php elseif (Role::checkRole('ustadz')) : ?>
                  Jumlah Santri Bimbingan
                <?php endif; ?>
              </p>
            </div>
            <div class="mt-1 flex items-center gap-x-2">
              <h3 class="text-xl sm:text-2xl font-medium text-gray-800 ">
                <?= count($data['santri']); ?>
              </h3>
            </div>
          </div>
        </a>
      <?php endif; ?>

      <div class="w-full grid grid-cols-1 sm:grid-cols-2 gap-2 sm:gap-4">
        <?php if (Role::checkRole('ustadz')) : ?>
          <div class="-m-1.5">
            <div class="p-1.5 min-w-full h-full inline-block align-middle">
              <div class="h-fit bg-white border border-gray-200 rounded-xl shadow-2xs">
                <div class="px-6 py-4 gap-5 flex flex-row justify-between items-center border-b border-gray-200">
                  <div>
                    <h2 class="text-xl font-semibold text-gray-800">
                      Jadwal Hari Ini
                    </h2>
                    <p class="text-sm text-gray-600">
                      Daftar jadwal hari ini
                    </p>
                  </div>

                  <div class="inline-flex gap-x-2">
                    <a href="<?= BASEURL; ?>/jadwal"
                      class="py-2 px-3 inline-flex items-center gap-x-2 text-sm font-medium rounded-lg border border-gray-200 bg-primary text-white shadow-2xs hover:bg-green-800  disabled:opacity-50 disabled:pointer-events-none focus:outline-hidden focus:bg-gray-50"
                      href="#">
                      Lihat Semua
                    </a>
                  </div>
                </div>
                <?php if (count($data['jadwal']) > 0): ?>
                  <table class="w-full text-sm text-left text-gray-500 divide-y divide-gray-200 overflow-x-scroll">
                    <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                      <tr>
                        <th scope="col" class="px-4 py-3">Mata Pelajaran</th>
                        <th scope="col" class="px-4 py-3">Kelas</th>
                        <th scope="col" class="px-4 py-3">Waktu</th>
                      </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                      <?php foreach ($data['jadwal'] as $jadwal): ?>
                        <tr>
                          <th scope="row" class="px-4 py-3 font-medium text-gray-900 whitespace-nowrap">
                            <?= ucwords($jadwal['materi']); ?></th>
                          <td class="px-4 py-3 uppercase"><?= $jadwal['kelas']; ?></td>
                          <td class="px-4 py-3"><?= ucwords($jadwal['waktu']); ?></td>
                        </tr>
                      <?php endforeach; ?>
                    </tbody>
                  </table>
                <?php else: ?>
                  <div class="flex items-center justify-center y-5">
                    <p class="text-center text-sm text-black">Tidak ada jadwal hari ini</p>
                  </div>
                <?php endif; ?>
              </div>
            </div>
          </div>
        <?php endif; ?>
        <div class="-m-1.5">
          <div class="p-1.5 min-w-full h-full inline-block align-middle">
            <div class="h-fit bg-white border border-gray-200 rounded-xl shadow-2xs">
              <div class="px-6 py-4 gap-5 flex flex-row justify-between items-center border-b border-gray-200">
                <div>
                  <h2 class="text-xl font-semibold text-gray-800">
                    <?php if (Role::checkRole('admin')) : ?>
                      Izin Hari Ini
                    <?php elseif (Role::checkRole('santri')) : ?>
                      Izin Saya
                    <?php elseif (Role::checkRole('ustadz')) : ?>
                      Izin Santri Hari Ini
                    <?php endif; ?>
                  </h2>
                  <p class="text-sm text-gray-600">
                    <?php if (Role::checkRole('admin')) : ?>
                      Daftar izin hari ini
                    <?php elseif (Role::checkRole('santri')) : ?>
                      Daftar izin saya
                    <?php elseif (Role::checkRole('ustadz')) : ?>
                      Daftar izin santri hari ini
                    <?php endif; ?>
                  </p>
                </div>

                <div class="inline-flex gap-x-2">
                  <a href="<?= BASEURL; ?>/perizinan"
                    class="py-2 px-3 inline-flex items-center gap-x-2 text-sm font-medium rounded-lg border border-gray-200 bg-primary text-white shadow-2xs hover:bg-green-800  disabled:opacity-50 disabled:pointer-events-none focus:outline-hidden focus:bg-gray-50"
                    href="#">
                    Lihat Semua
                  </a>
                </div>
              </div>
              <?php if (count($data['perizinan']) > 0) : ?>
                <table class="w-full text-sm text-left text-gray-500 divide-y divide-gray-200">
                  <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                    <tr>
                      <th scope="col" class="px-4 py-3">
                        <?php if (Role::checkRole('admin') || Role::checkRole('ustadz')) : ?>
                          Nama
                        <?php elseif (Role::checkRole('santri')) : ?>
                          Tanggal Izin
                        <?php endif; ?>
                      </th>
                      <th scope="col" class="px-4 py-3">Tanggal Kembali</th>
                      <th scope="col" class="px-4 py-3">Alasan</th>
                    </tr>
                  </thead>
                  <tbody class="divide-y divide-gray-200">
                    <?php foreach ($data['perizinan'] as $izin): ?>
                      <tr>
                        <th scope="row" class="px-4 py-3 font-medium text-gray-900 whitespace-nowra">
                          <?php if (Role::checkRole('admin') || Role::checkRole('ustadz')) : ?>
                            <?= ucwords($izin['nama']); ?>
                          <?php elseif (Role::checkRole('santri')) : ?>
                            <?= $izin['tanggal_izin']; ?>
                          <?php endif; ?>
                        </th>
                        <td class="px-4 py-3"><?= $izin['tanggal_kembali']; ?></td>
                        <td class="px-4 py-3"><?= $izin['alasan']; ?>.</td>
                      </tr>
                    <?php endforeach; ?>
                  </tbody>
                </table>
              <?php else: ?>
                <div class="flex items-center justify-center y-5">
                  <p class="text-center text-sm text-black">
                    <?php if (Role::checkRole('admin')) : ?>
                      Tidak ada izin hari ini
                    <?php elseif (Role::checkRole('santri')) : ?>
                      Tidak ada izin
                    <?php elseif (Role::checkRole('ustadz')) : ?>
                      Tidak ada izin santri bimbingan
                    <?php endif; ?>
                  </p>
                </div>
              <?php endif; ?>
            </div>
          </div>
        </div>
        <?php if (Role::checkRole('admin') || Role::checkRole('santri')) : ?>
          <div class="-m-1.5">
            <div class="p-1.5 min-w-full h-full inline-block align-middle">
              <div class="h-fit bg-white border border-gray-200 rounded-xl shadow-2xs">
                <div class="px-6 py-4 gap-5 flex flex-row justify-between items-center border-b border-gray-200">
                  <div>
                    <h2 class="text-xl font-semibold text-gray-800">
                      <?php if (Role::checkRole('admin')) : ?>
                        Tagihan Aktif
                      <?php elseif (Role::checkRole('santri')) : ?>
                        Tagihan Saya
                      <?php endif; ?>
                    </h2>
                    <p class="text-sm text-gray-600">
                      <?php if (Role::checkRole('admin')) : ?>
                        Daftar tagihan Aktif
                      <?php elseif (Role::checkRole('santri')) : ?>
                        Daftar tagihan Saya
                      <?php endif; ?>
                    </p>
                  </div>

                  <div class="inline-flex gap-x-2">
                    <a href="<?= BASEURL; ?>/pembayaran"
                      class="py-2 px-3 inline-flex items-center gap-x-2 text-sm font-medium rounded-lg border border-gray-200 bg-primary text-white shadow-2xs hover:bg-green-800  disabled:opacity-50 disabled:pointer-events-none focus:outline-hidden focus:bg-gray-50"
                      href="#">
                      Lihat Semua
                    </a>
                  </div>
                </div>
                <?php if (count($data['pembayaran']) > 0): ?>
                  <table class="w-full text-sm text-left text-gray-500 divide-y divide-gray-200 overflow-x-scroll">
                    <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                      <tr>
                        <th scope="col" class="px-4 py-3">Nama</th>
                        <th scope="col" class="px-4 py-3">Bulan</th>
                        <th scope="col" class="px-4 py-3">Tahun</th>
                        <th scope="col" class="px-4 py-3">Jumlah</th>
                        <th scope="col" class="px-4 py-3">Status</th>
                      </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                      <?php foreach ($data['pembayaran'] as $pembayaran): ?>
                        <tr>
                          <th scope="row" class="px-4 py-3 font-medium text-gray-900 whitespace-nowrap">
                            <?= ucwords($pembayaran['nama']); ?></th>
                          <td class="px-4 py-3"><?= $pembayaran['bulan']; ?></td>
                          <td class="px-4 py-3"><?= $pembayaran['tahun']; ?></td>
                          <td class="px-4 py-3">Rp <?= number_format($pembayaran['jumlah'], 0, ',', '.'); ?></td>
                          <td class="size-px whitespace-nowrap">
                            <div class="px-6 py-3">
                              <span
                                class="py-1 px-3 inline-flex items-center gap-x-1 text-xs font-medium <?= str_replace(" ", "", $pembayaran['status']); ?> rounded-full dark:bg-teal-500/10 dark:text-teal-500">
                                <?= ucwords($pembayaran['status']); ?>
                              </span>
                            </div>
                          </td>
                        </tr>
                      <?php endforeach; ?>
                    </tbody>
                  </table>
                <?php else: ?>
                  <div class="flex items-center justify-center y-5">
                    <p class="text-sm text-black">Tidak ada tagihan aktif</p>
                  </div>
                <?php endif; ?>
              </div>
            </div>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>
</div>