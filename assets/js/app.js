(function () {
  'use strict';

  const forms = document.querySelectorAll('.needs-validation');
  Array.from(forms).forEach((form) => {
    form.addEventListener('submit', (event) => {
      if (!form.checkValidity()) {
        event.preventDefault();
        event.stopPropagation();
      }
      form.classList.add('was-validated');
    }, false);
  });

  const swalData = document.getElementById('swal-data');
  if (swalData && swalData.dataset.type) {
    Swal.fire({
      icon: swalData.dataset.type,
      title: swalData.dataset.title,
      text: swalData.dataset.text,
      confirmButtonColor: '#0d6efd'
    });
  }

  if (window.jQuery && document.getElementById('krsTable')) {
    $('#krsTable').DataTable({
      pageLength: 5,
      dom: 'Bfrtip',
      buttons: [
        { extend: 'excelHtml5', text: 'Export Excel', className: 'btn btn-success btn-sm' },
        { extend: 'pdfHtml5', text: 'Export PDF', className: 'btn btn-danger btn-sm' },
        { extend: 'print', text: 'Print', className: 'btn btn-secondary btn-sm' }
      ],
      language: {
        search: 'Cari:',
        lengthMenu: 'Tampilkan _MENU_ data',
        info: 'Menampilkan _START_ sampai _END_ dari _TOTAL_ data',
        zeroRecords: 'Data tidak ditemukan',
        paginate: { previous: 'Sebelumnya', next: 'Berikutnya' }
      }
    });
  }

  if (document.getElementById('ipkChart') && window.Chart && Array.isArray(window.chartLabels)) {
    new Chart(document.getElementById('ipkChart'), {
      type: 'line',
      data: {
        labels: window.chartLabels,
        datasets: [{
          label: 'IPK',
          data: window.chartIPK,
          borderColor: '#0d6efd',
          backgroundColor: 'rgba(13, 110, 253, 0.15)',
          fill: true,
          tension: 0.35
        }]
      },
      options: { responsive: true, plugins: { legend: { position: 'top' } } }
    });

    new Chart(document.getElementById('ipsChart'), {
      type: 'bar',
      data: {
        labels: window.chartLabels,
        datasets: [{
          label: 'IPS',
          data: window.chartIPS,
          backgroundColor: '#1f3c88'
        }]
      },
      options: { responsive: true, plugins: { legend: { position: 'top' } } }
    });
  }
})();

function confirmLogout(url) {
  Swal.fire({
    title: 'Logout sekarang?',
    text: 'Sesi Anda akan diakhiri.',
    icon: 'warning',
    showCancelButton: true,
    confirmButtonText: 'Ya, logout',
    cancelButtonText: 'Batal',
    confirmButtonColor: '#dc3545'
  }).then((result) => {
    if (result.isConfirmed) {
      window.location.href = url;
    }
  });
}

function confirmAmbilKrs(event, form) {
  event.preventDefault();
  Swal.fire({
    title: 'Ambil mata kuliah ini?',
    text: 'Data akan masuk ke KRS mahasiswa.',
    icon: 'question',
    showCancelButton: true,
    confirmButtonText: 'Ya, ambil',
    cancelButtonText: 'Batal',
    confirmButtonColor: '#0d6efd'
  }).then((result) => {
    if (result.isConfirmed) {
      form.submit();
    }
  });
  return false;
}
