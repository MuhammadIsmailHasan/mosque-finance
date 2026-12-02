const charts = document.querySelectorAll('[data-chart]');

if (charts.length) {
  import('./chart').then(({ renderChart }) => charts.forEach(renderChart));
}

const categorySelect = document.querySelector('select[data-category-select]');
const typeInputs = document.querySelectorAll('input[name="type"]');

if (categorySelect && typeInputs.length) {
  const allOptions = [...categorySelect.options].filter((option) => option.value).map((option) => option.cloneNode(true));

  const sync = () => {
    const type = document.querySelector('input[name="type"]:checked')?.value;
    const selected = categorySelect.value;

    [...categorySelect.options].filter((option) => option.value).forEach((option) => option.remove());
    allOptions
      .filter((option) => option.dataset.type === type)
      .forEach((option) => categorySelect.add(option.cloneNode(true)));

    categorySelect.value = [...categorySelect.options].some((option) => option.value === selected) ? selected : '';
    categorySelect.dispatchEvent(new CustomEvent('options:updated'));
  };

  typeInputs.forEach((input) => input.addEventListener('change', sync));
  sync();
}

document.querySelectorAll('input[data-rupiah]').forEach((input) => {
  const format = () => {
    const digits = input.value.replace(/\D/g, '');
    input.value = digits ? Number(digits).toLocaleString('id-ID') : '';
  };

  input.addEventListener('input', format);
  format();
});

document.querySelectorAll('select[data-autosubmit]').forEach((select) => {
  select.addEventListener('change', () => select.form.submit());
});

if (document.querySelector('select[data-searchable]')) {
  import('./select').then(({ initSelects }) => initSelects());
}

if (document.querySelector('[data-flash], form[data-confirm], [data-edit-category]')) {
  import('./alerts').then(({ initAlerts }) => initAlerts());
}
