import $ from 'jquery';
import select2 from 'select2';
import 'select2/dist/css/select2.css';
import '../css/select2-theme.css';

window.$ = $;
window.jQuery = $;
select2(window, $);

const language = {
  noResults: () => 'Tidak ditemukan',
  searching: () => 'Mencari…',
};

export function initSelects() {
  document.querySelectorAll('select[data-searchable]').forEach((element) => {
    const $element = $(element);
    const placeholder = element.querySelector('option[value=""]')?.textContent;

    const init = () => {
      $element.select2({
        width: '100%',
        language,
        placeholder,
        allowClear: false,
        minimumResultsForSearch: 0,
      });
    };

    init();

    $element.on('select2:select', () => element.dispatchEvent(new Event('change', { bubbles: true })));

    element.addEventListener('options:updated', () => {
      $element.select2('destroy');
      init();
    });
  });
}
