const baseURL = "http://localhost/pondok/public";
// sidebar
const sidebarToggle = document.getElementById("sidebar-toggle");
const sidebar = document.getElementById("sidebar");
// modal element
const addModalToggle = document.getElementById("add-modal-toggle");
const editModalToggle = document.getElementsByClassName("edit-modal-toggle");
const viewModalToggle = document.querySelectorAll(".view-modal-toggle");
const declineModalToggle = document.getElementsByClassName(
  "decline-modal-toggle"
);
const ustadzModalToggle = document.getElementById("ustadz-modal-toggle");
const waktuModalToggle = document.getElementById("waktu-modal-toggle");
const materiModalToggle = document.getElementById("materi-modal-toggle");
const modalCloseBtn = document.querySelectorAll(".modal-close");
const modalText = document.getElementsByClassName("modal-text");
const modal = document.getElementById("modal");
const declineModal = document.getElementById("decline-modal");
const viewModal = document.getElementById("modal-image");
const ustadzModal = document.getElementById("modal-ustadz");
const waktuModal = document.getElementById("modal-waktu");
const materiModal = document.getElementById("modal-materi");
// dropdown action element
const dropdownActionToggle = document.querySelectorAll(
  ".dropdown-action-toggle"
);
// others
const statusInput = document.getElementById("status");
const santriForm = document.getElementById("santri");
const keyword = document.getElementById("keyword");
const printBtns = document.querySelectorAll(".print-button");

// fetch data santri untuk input nama santri
document.addEventListener("DOMContentLoaded", async () => {
  const form = modal?.querySelector("form");

  if (
    form?.getAttribute("data-model") === "perizinan" ||
    form?.getAttribute("data-model") === "pembayaran"
  ) {
    try {
      const response = await fetch(`${baseURL}/santri/getAllSantri`);
      if (!response.ok) {
        throw new Error("Network error");
      }
      const responseData = await response.json();

      const namaSelect = modal.querySelector("#nama");

      responseData.forEach((santri) => {
        const option = document.createElement("option");
        option.value = santri.id;
        option.textContent = santri.nama;
        namaSelect.appendChild(option);
      });
    } catch (error) {
      console.error("Error fetching data:", error);
    }
  }

  if (form?.getAttribute("data-model") === "jadwal") {
    try {
      const materiResponse = await fetch(`${baseURL}/jadwal/getMateri`);
      const materiData = await materiResponse.json();

      const materiSelect = modal.querySelector("#materi");

      materiData.forEach((materi) => {
        const option = document.createElement("option");
        option.value = materi.id;
        option.textContent = materi.materi;
        materiSelect.appendChild(option);
      });

      const waktuResponse = await fetch(`${baseURL}/jadwal/getWaktu`);
      const waktuData = await waktuResponse.json();

      const waktuSelect = modal.querySelector("#waktu");

      waktuData.forEach((waktu) => {
        const option = document.createElement("option");
        option.value = waktu.id;
        option.textContent = waktu.waktu;
        waktuSelect.appendChild(option);
      });
    } catch (error) {
      console.error("Error fetching data:", error);
    }
  }

  if (
    form?.getAttribute("data-model") === "jadwal" ||
    form?.getAttribute("data-model") === "santri" ||
    santriForm !== null
  ) {
    try {
      const response = await fetch(`${baseURL}/ustadz/getAllUstadz`);
      const ustadzData = await response.json();

      const ustadzSelect = santriForm
        ? santriForm.querySelector("#ustadz")
        : modal.querySelector("#ustadz");

      ustadzData.forEach((ustadz) => {
        const option = document.createElement("option");
        option.value = ustadz.id;
        option.textContent = ustadz.nama;
        ustadzSelect.appendChild(option);
      });
    } catch (error) {
      console.error("Error fetching data:", error);
    }
  }
});

// click outside
document.addEventListener("click", (event) => {
  const isClickInsideSidebar = sidebar?.contains(event.target);
  const isClickToggleButton = sidebarToggle?.contains(event.target);

  if (!isClickInsideSidebar && !isClickToggleButton) {
    sidebar.classList.add("-translate-x-full");
  }

  const dropdowns = document.querySelectorAll(".dropdown-action");
  dropdowns?.forEach((dropdown) => {
    if (
      !dropdown.previousElementSibling.contains(event.target) &&
      !dropdown.contains(event.target)
    ) {
      dropdown.classList.add("hidden");
    }
  });
});

// sidebar toggle handler
sidebarToggle?.addEventListener("click", () => {
  sidebar.classList.toggle("-translate-x-full");
});

//  add modal toggle handler
addModalToggle?.addEventListener("click", () => {
  modal.classList.toggle("hidden");
  [...modalText].forEach((text) => {
    text.innerHTML = "Tambah";
  });
  statusInput?.classList.add("hidden");

  const form = modal.querySelector("form");
  const model = form.getAttribute("data-model");
  form.setAttribute("action", `${baseURL}/${model}/add`);
});

keyword.addEventListener("keyup", async () => {
  try {
    const response = await fetch(`${baseURL}/${model}/search`);
  } catch (error) {
    console.error("Error fetching data:", error);
  }
});

// close modal handler
modalCloseBtn.forEach((closeBtn) => {
  closeBtn.addEventListener("click", () => {
    const modals = document.querySelectorAll(".modal");
    
    modals.forEach(modal => {
      modal.classList.add("hidden"); 
      const form = modal.querySelector("form");
      form.reset();
    });
  });
});


// edit modal toggle handler
[...editModalToggle].forEach((editToggle) => {
  editToggle.addEventListener("click", async () => {
    const form = modal.querySelector("form");
    const model = form.getAttribute("data-model");
    const { id } = editToggle.dataset;

    modal.classList.toggle("hidden");
    if (model === "pembayaran") {
      [...modalText].forEach((text) => {
        text.innerHTML = "Unggah Bukti";
      });
    } else {
      [...modalText].forEach((text) => {
        text.innerHTML = "Ubah";
      });
    }

    if (statusInput) statusInput.classList.remove("hidden");

    form.setAttribute("action", `${baseURL}/${model}/update`);

    try {
      const response = await fetch(`${baseURL}/${model}/getById/${id}`);
      if (!response.ok) {
        console.error("Failed to fetch data:", response.status);
      }
      const data = await response.json();
      console.log(data)
      switch (model) {
        case "jadwal":
          modal.querySelector("#hari").value = data.hari;
          modal.querySelector("#materi").value = data.id_materi;
          modal.querySelector("#ustadz").value = data.id_ustadz;
          modal.querySelector("#waktu").value = data.id_waktu;
          modal.querySelector("#kelas").value = data.kelas;
          modal.querySelector("#id_jadwal").value = data.id_jadwal;
          break;
        case "perizinan":
          modal.querySelector("#nama").value = data.id_santri;
          modal.querySelector("#tanggal_izin").value = data.tanggal_izin;
          modal.querySelector("#tanggal_kembali").value = data.tanggal_kembali;
          modal.querySelector("#alasan").value = data.alasan;
          modal.querySelector("#status").value = data.status;
          modal.querySelector("#id_perizinan").value = data.id_perizinan;
          break;
        case "pembayaran":
          modal.querySelector("#id_pembayaran").value = data.id_pembayaran;
          break;
        case "santri":
          modal.querySelector("#nama").value = data.nama;
          modal.querySelector("#kelas").value = data.kelas;
          modal.querySelector("#jenis_kelamin").value = data.jenis_kelamin;
          modal.querySelector("#tanggal_masuk").value = data.tanggal_masuk;
          modal.querySelector("#tempat_lahir").value = data.tempat_lahir;
          modal.querySelector("#tanggal_lahir").value = data.tanggal_lahir;
          modal.querySelector("#alamat").value = data.alamat;
          modal.querySelector("#nama_ortu").value = data.nama_ortu;
          modal.querySelector("#previousImage").value = data.foto;
          modal.querySelector("#status").value = data.status;
          modal.querySelector("#id_santri").value = data.id;
          modal.querySelector("#foto").removeAttribute("required");
          break;
      }
    } catch (error) {
      console.error("Error fetching data:", error);
    }
  });
});

// dropdown action toggle handler
dropdownActionToggle.forEach((action, index, actions) => {
  action.addEventListener("click", () => {
    const dropdown = action.nextElementSibling;
    dropdown.classList.toggle("hidden");

    if (index >= actions.length - 3) {
      dropdown.classList.add("bottom-full");
    } else {
      dropdown.classList.add("top-full");
    }
  });
});

// decline modal toggle handler
[...declineModalToggle].forEach((declineToggle) => {
  declineToggle.addEventListener("click", async () => {
    declineModal.classList.toggle("hidden");

    const { id } = declineToggle.dataset;
    try {
      const response = await fetch(`${baseURL}/perizinan/getById/${id}`);
      const data = await response.json();

      declineModal.querySelector("#id_perizinan").value = data.id_perizinan;
    } catch (error) {
      console.error("Error fetching data:", error);
    }
  });
});

// materi modal toggle handler
materiModalToggle?.addEventListener("click", async () => {
  materiModal.classList.toggle("hidden");
});

// ustadz modal toggle handler
ustadzModalToggle?.addEventListener("click", async () => {
  ustadzModal.classList.toggle("hidden");
});

// waktu modal toggle handler
waktuModalToggle?.addEventListener("click", async () => {
  waktuModal.classList.toggle("hidden");
});

// view modal toggle handler
viewModalToggle?.forEach((view) => {
  view.addEventListener("click", async () => {
    viewModal.classList.toggle("hidden");
    const { id } = view.dataset;

    try {
      const response = await fetch(`${baseURL}/pembayaran/getById/${id}`);
      if (!response.ok) {
        console.error("Failed to fetch data:", response.status);
      }
      const data = await response.json();
      viewModal
        .querySelector("#bukti-pembayaran-modal")
        .setAttribute("src", `${baseURL}/img/${data.bukti_pembayaran}`);
    } catch (error) {
      console.error("Failed to fetch data:", error);
    }
  });
});

printBtns?.forEach((print) => {
  print.addEventListener("click", () => {
    const { id } = print.dataset;
    printInvoice(id);
  });
});

const printInvoice = async (id) => {
  const printElement = document.getElementById("invoice-print");
  try {
    const response = await fetch(`${baseURL}/pembayaran/getById/${id}`);
    if (!response.ok) {
      console.error("Failed to fetch data:", response.status);
    }
    const data = await response.json();
    printElement.querySelector("#nama").innerText = data.nama;
    printElement.querySelector("#kelas").innerText = data.kelas;
    printElement.querySelector("#id_pembayaran").innerText = data.id_pembayaran;
    printElement.querySelector("#tanggal_bayar").innerText = data.tanggal_bayar;
    printElement.querySelector("#metode_pembayaran").innerText =
      data.metode_pembayaran;
    printElement
      .querySelectorAll(".bulan")
      .forEach((bulan) => (bulan.innerText = data.bulan));
    printElement
      .querySelectorAll(".tahun")
      .forEach((bulan) => (bulan.innerText = data.tahun));
    printElement
      .querySelectorAll(".jumlah")
      .forEach((bulan) => (bulan.innerText = data.jumlah));
  } catch (error) {
    console.error("Failed to fetch data:", error);
  }

  window.print();
};
