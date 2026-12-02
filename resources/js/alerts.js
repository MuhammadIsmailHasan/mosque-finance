import Swal from 'sweetalert2';

const colors = {
  confirm: '#00772a',
  cancel: '#4e5f55',
  danger: '#b42318',
};

const toast = Swal.mixin({
  toast: true,
  position: 'top-end',
  showConfirmButton: false,
  timer: 3500,
  timerProgressBar: true,
  didOpen: (element) => {
    element.addEventListener('mouseenter', Swal.stopTimer);
    element.addEventListener('mouseleave', Swal.resumeTimer);
  },
});

const escapeHtml = (value) => String(value).replace(/[&<>"']/g, (char) => ({
  '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;',
}[char]));

function showFlash() {
  document.querySelectorAll('[data-flash]').forEach((element) => {
    const { type, message } = JSON.parse(element.dataset.flash);
    toast.fire({ icon: type, title: message });
  });
}

function bindConfirms() {
  document.querySelectorAll('form[data-confirm]').forEach((form) => {
    form.addEventListener('submit', async (event) => {
      event.preventDefault();
      const danger = form.dataset.confirmVariant === 'danger';

      const { isConfirmed } = await Swal.fire({
        icon: danger ? 'warning' : 'question',
        title: form.dataset.confirm,
        text: form.dataset.confirmText || '',
        showCancelButton: true,
        confirmButtonText: form.dataset.confirmButton || 'Ya, lanjutkan',
        cancelButtonText: 'Batal',
        confirmButtonColor: danger ? colors.danger : colors.confirm,
        cancelButtonColor: colors.cancel,
        reverseButtons: true,
        focusCancel: danger,
      });

      if (isConfirmed) form.submit();
    });
  });
}

function bindCategoryEdit() {
  document.querySelectorAll('[data-edit-category]').forEach((button) => {
    button.addEventListener('click', async () => {
      const data = JSON.parse(button.dataset.editCategory);
      const disabled = data.used ? 'disabled' : '';

      const { value } = await Swal.fire({
        title: 'Ubah kategori',
        html: `
          <div class="swal-form">
            <label for="swal-name">Nama kategori</label>
            <input id="swal-name" class="swal2-input" maxlength="100" value="${escapeHtml(data.name)}">
            <label for="swal-type">Jenis</label>
            <select id="swal-type" class="swal2-select" ${disabled}>
              <option value="income" ${data.type === 'income' ? 'selected' : ''}>Pemasukan</option>
              <option value="expense" ${data.type === 'expense' ? 'selected' : ''}>Pengeluaran</option>
            </select>
            ${data.used ? '<p>Jenis tidak bisa diubah karena kategori sudah dipakai transaksi.</p>' : ''}
          </div>`,
        focusConfirm: false,
        showCancelButton: true,
        confirmButtonText: 'Simpan',
        cancelButtonText: 'Batal',
        confirmButtonColor: colors.confirm,
        cancelButtonColor: colors.cancel,
        reverseButtons: true,
        preConfirm: () => {
          const name = document.getElementById('swal-name').value.trim();
          if (!name) {
            Swal.showValidationMessage('Nama kategori wajib diisi');
            return false;
          }
          return { name, type: document.getElementById('swal-type').value };
        },
      });

      if (!value) return;

      const form = document.getElementById('category-edit-form');
      form.action = data.url;
      form.elements.name.value = value.name;
      form.elements.type.value = value.type;
      form.submit();
    });
  });
}

export function initAlerts() {
  showFlash();
  bindConfirms();
  bindCategoryEdit();
}
