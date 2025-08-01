<div class="w-full lg:ps-65">
  <div class="bg-white rounded-xl shadow-xs p-4 sm:p-7">
    <div class="mb-8">
      <h2 class="text-xl font-bold text-gray-800">
        Profil Saya
      </h2>
      <p class="text-sm text-gray-600">
        Kelola informasi profil saya
      </p>
    </div>

    <form action="<?= BASEURL . '/santri/update' ?>" method="post" enctype="multipart/form-data" id="santri">
      <input type="hidden" name="id_santri" value="<?= $data['santri']['id'] ?>">
      <input type="hidden" name="previousImage" value="<?= $data['santri']['foto'] ?>">
      <input type="hidden" name="status" value="<?= $data['santri']['status'] ?>">
      <div class="grid sm:grid-cols-12 gap-2 sm:gap-6">
        <div class="sm:col-span-3">
          <label class="inline-block text-sm text-gray-800 mt-2.5">
            Foto Santri
          </label>
        </div>

        <div class="sm:col-span-9">
          <div class="flex items-center gap-5">
            <img class="inline-block size-16 rounded-full ring-2 ring-white" src="<?= BASEURL . '/img/' . $data['santri']['foto'] ?>" alt="Avatar">
            <input type="file" name="foto" id="foto" class="block w-full bg-gray-50 border border-gray-300 text-gray-900 rounded-lg focus:ring-primary focus:border-primary shadow-sm disabled:opacity-50 disabled:pointer-events-none file:bg-gray-50 file:border-0 file:me-4 file:py-2.5 file:px-4">
          </div>
        </div>

        <div class="sm:col-span-3">
          <label for="nama" class="inline-block text-sm text-gray-800 mt-2.5">
            Nama lengkap
          </label>
        </div>

        <div class="sm:col-span-9">
          <input id="nama" name="nama" type="text" class="py-1.5 sm:py-2 px-3 pe-11 block w-full bg-gray-50 border border-gray-300 text-gray-900 shadow-sm -mt-px -ms-px first:rounded-t-lg last:rounded-b-lg sm:first:rounded-s-lg text-sm relative focus:z-10 focus:border-primary focus:ring-primary checked:border-primary disabled:opacity-50 disabled:pointer-events-none" placeholder="John Doe" value="<?= $data['santri']['nama'] ?>">
        </div>

        <div class="sm:col-span-3">
          <label for="jenis_kelamin" class="inline-block text-sm text-gray-800 mt-2.5">
            Jenis Kelamin
          </label>
        </div>

        <div class="sm:col-span-9">
          <div class="sm:flex">
            <label for="jenis_kelamin" class="flex py-2 px-3 w-full bg-gray-50 border border-gray-300 text-gray-900 shadow-sm -mt-px -ms-px rounded-lg rounded-tr-none rounded-br-none text-sm relative focus:z-10 focus:border-primary focus:ring-primary checked:border-primary disabled:opacity-50 disabled:pointer-events-none">
              <input type="radio" name="jenis_kelamin" class="shrink-0 mt-0.5 border-gray-300 rounded-full text-blue-600 focus:ring-primary checked:border-primary disabled:opacity-50 disabled:pointer-events-none" id="jenis_kelamin" value="laki-laki" <?= ($data['santri']['jenis_kelamin'] === 'Laki-laki') ? 'checked' : '' ?>>
              <span class="sm:text-sm text-gray-500 ms-3">Laki-laki</span>
            </label>

            <label for="jenis_kelamin" class="flex py-2 px-3 w-full bg-gray-50 border border-gray-300 text-gray-900 shadow-sm -mt-px -ms-px rounded-lg rounded-tl-none rounded-bl-none text-sm relative focus:z-10 focus:border-primary focus:ring-primary checked:border-primary disabled:opacity-50 disabled:pointer-events-none">
              <input type="radio" name="jenis_kelamin" class="shrink-0 mt-0.5 border-gray-300 rounded-full text-blue-600 focus:ring-primary checked:border-primary disabled:opacity-50 disabled:pointer-events-none" id="jenis_kelamin" value="perempuan" <?= ($data['santri']['jenis_kelamin'] === 'Perempuan') ? 'checked' : '' ?>>
              <span class="sm:text-sm text-gray-500 ms-3">Perempuan</span>
            </label>
          </div>
        </div>

        <div class="sm:col-span-3">
          <label for="tempat_lahir" class="inline-block text-sm text-gray-800 mt-2.5">
            Tempat, Tanggal Lahir
          </label>
        </div>

        <div class="sm:col-span-9">
          <div class="sm:flex">
            <input type="text" id="tempat_lahir" name="tempat_lahir" class="py-1.5 sm:py-2 px-3 pe-11 block w-full bg-gray-50 border border-gray-300 text-gray-900 shadow-sm -mt-px -ms-px rounded-lg rounded-tr-none rounded-br-none text-sm relative focus:z-10 focus:border-primary focus:ring-primary checked:border-primary disabled:opacity-50 disabled:pointer-events-none" placeholder="Jakarta" value="<?= $data['santri']['tempat_lahir'] ?>">
            <input type="date" id="tanggal_lahir" name="tanggal_lahir" class="py-1.5 sm:py-2 px-3 pe-11 block w-full bg-gray-50 border border-gray-300 text-gray-900 shadow-sm -mt-px -ms-px rounded-lg rounded-tl-none rounded-bl-none text-sm relative focus:z-10 focus:border-primary focus:ring-primary checked:border-primary disabled:opacity-50 disabled:pointer-events-none" value="<?= $data['santri']['tanggal_lahir'] ?>">
          </div>
        </div>

        <div class="sm:col-span-3">
          <label for="nama_ortu" class="inline-block text-sm text-gray-800 mt-2.5">
            Nama Orang Tua
          </label>
        </div>

        <div class="sm:col-span-9">
          <input id="nama_ortu" name="nama_ortu" type="text" class="py-1.5 sm:py-2 px-3 pe-11 block w-full bg-gray-50 border border-gray-300 text-gray-900 shadow-sm -mt-px -ms-px first:rounded-t-lg last:rounded-b-lg sm:first:rounded-s-lg text-sm relative focus:z-10 focus:border-primary focus:ring-primary checked:border-primary disabled:opacity-50 disabled:pointer-events-none" placeholder="XI MIPA" value="<?= $data['santri']['nama_ortu'] ?>">
        </div>

        <div class="sm:col-span-3">
          <label for="alamat" class="inline-block text-sm text-gray-800 mt-2.5">
            Alamat
          </label>
        </div>

        <div class="sm:col-span-9">
          <input id="alamat" name="alamat" type="text" class="py-1.5 sm:py-2 px-3 pe-11 block w-full bg-gray-50 border border-gray-300 text-gray-900 shadow-sm -mt-px -ms-px first:rounded-t-lg last:rounded-b-lg sm:first:rounded-s-lg text-sm relative focus:z-10 focus:border-primary focus:ring-primary checked:border-primary disabled:opacity-50 disabled:pointer-events-none" placeholder="XI MIPA" value="<?= $data['santri']['alamat'] ?>">
        </div>

        <div class="sm:col-span-3">
          <label for="kelas" class="inline-block text-sm text-gray-800 mt-2.5">
            Kelas
          </label>
        </div>

        <div class="sm:col-span-9">
          <input id="kelas" name="kelas" type="text" class="py-1.5 sm:py-2 px-3 pe-11 block w-full bg-gray-50 border border-gray-300 text-gray-900 shadow-sm -mt-px -ms-px first:rounded-t-lg last:rounded-b-lg sm:first:rounded-s-lg text-sm relative focus:z-10 focus:border-primary focus:ring-primary checked:border-primary disabled:opacity-50 disabled:pointer-events-none" placeholder="XI MIPA" value="<?= $data['santri']['kelas'] ?>">
        </div>

        <div class="sm:col-span-3">
          <label for="tanggal_masuk" class="inline-block text-sm text-gray-800 mt-2.5">
            Tanggal Masuk
          </label>
        </div>

        <div class="sm:col-span-9">
          <input id="tanggal_masuk" name="tanggal_masuk" type="date" class="py-1.5 sm:py-2 px-3 pe-11 block w-full bg-gray-50 border border-gray-300 text-gray-900 shadow-sm -mt-px -ms-px first:rounded-t-lg last:rounded-b-lg sm:first:rounded-s-lg text-sm relative focus:z-10 focus:border-primary focus:ring-primary checked:border-primary disabled:opacity-50 disabled:pointer-events-none" placeholder="XI MIPA" value="<?= $data['santri']['tanggal_masuk'] ?>">
        </div>

        <div class="sm:col-span-3">
          <label for="ustadz" class="inline-block text-sm text-gray-800 mt-2.5">
            Ustadz Pembimbing
          </label>
        </div>

        <div class="sm:col-span-9">
          <select id="ustadz" name="ustadz" class="py-1.5 sm:py-2 px-3 pe-11 block w-full bg-gray-50 border border-gray-300 text-gray-900 shadow-sm -mt-px -ms-px first:rounded-t-lg last:rounded-b-lg sm:first:rounded-s-lg text-sm relative focus:z-10 focus:border-primary focus:ring-primary checked:border-primary disabled:opacity-50 disabled:pointer-events-none">
            <option value="" disabled selected hidden>Pilih Ustadz Pembimbing...</option>
          </select>
        </div>


      </div>

      <div class="mt-5 flex justify-end gap-x-2">
        <button type="button" class="py-2 px-3 inline-flex items-center gap-x-2 text-sm font-medium rounded-lg border border-gray-200 bg-white text-gray-800 shadow-sm hover:bg-gray-50 disabled:opacity-50 disabled:pointer-events-none focus:outline-hidden focus:bg-gray-50" onclick="window.location.reload()">
          Cancel
        </button>
        <button type="submit" class="py-2 px-3 inline-flex items-center gap-x-2 text-sm font-medium rounded-lg border border-transparent bg-primary text-white hover:bg-green-800 focus:outline-hidden focus:bg-green-800 disabled:opacity-50 disabled:pointer-events-none">
          Simpan Perubahan
        </button>
      </div>
    </form>
  </div>
</div