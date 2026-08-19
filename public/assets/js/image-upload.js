// Images JS
(function () {
  function initWidget(root) {
    const input = root.querySelector('.iw-input');
    const box = root.querySelector('.iw-box');
    const placeholder = root.querySelector('.iw-placeholder');
    const img = root.querySelector('.iw-preview');
    const clear = root.querySelector('.iw-clear');
    const removeCheckbox = root.querySelector('.iw-remove');
    const hint = root.querySelector('.iw-remove-hint');

    if (!input || !box || !img || !placeholder || !clear) return;

    const currentUrl = (box.dataset.currentImage || '').trim();
    const aspect = (box.dataset.aspect || '16/9').trim();
    const maxWidth = (box.dataset.maxWidth || '520px').trim();

    box.style.setProperty('--iw-aspect', aspect);
    box.style.setProperty('--iw-max', maxWidth);

    function showClear(show) {
      clear.style.display = show ? 'inline-flex' : 'none';
    }

    function showUrlPreview(url) {
      img.src = url;
      img.style.display = 'block';
      placeholder.style.display = 'none';
      showClear(true);
    }

    function setEmpty() {
      img.src = '';
      img.style.display = 'none';
      placeholder.style.display = 'block';
      showClear(!!currentUrl); // masih bisa toggle hapus gambar lama
    }

    function setPreview(file) {
      if (!file) return;
      if (!file.type || !file.type.startsWith('image/')) {
        alert('File harus gambar (jpg/png/webp)');
        return;
      }

      // pilih file baru -> batal hapus gambar lama
      if (removeCheckbox) removeCheckbox.checked = false;
      if (hint) hint.style.display = 'none';

      const url = URL.createObjectURL(file);
      img.src = url;
      img.style.display = 'block';
      placeholder.style.display = 'none';
      showClear(true);

      img.onload = () => URL.revokeObjectURL(url);
    }

    // INIT
    if (currentUrl) showUrlPreview(currentUrl);
    else {
      setEmpty();
      showClear(false);
    }

    // open picker (kecuali klik tombol X)
    const openPicker = () => input.click();
    box.addEventListener('click', (e) => {
      if (e.target.closest('.iw-clear')) return;
      openPicker();
    });
    box.addEventListener('keydown', (e) => {
      if (e.key === 'Enter' || e.key === ' ') {
        e.preventDefault();
        openPicker();
      }
    });

    input.addEventListener('change', function () {
      const file = this.files && this.files[0];
      if (file) setPreview(file);
    });

    // tombol X:
    // - kalau ada file baru -> hapus file baru (balik ke current)
    // - kalau tidak ada file baru tapi ada current -> toggle remove_image
    clear.addEventListener('click', function (e) {
      e.preventDefault();
      e.stopPropagation();

      const hasNewFile = input.files && input.files.length;

      if (hasNewFile) {
        input.value = '';
        if (currentUrl && !(removeCheckbox && removeCheckbox.checked)) showUrlPreview(currentUrl);
        else { setEmpty(); showClear(!!currentUrl); }
        return;
      }

      if (currentUrl && removeCheckbox) {
        removeCheckbox.checked = !removeCheckbox.checked;
        if (hint) hint.style.display = removeCheckbox.checked ? 'block' : 'none';

        if (removeCheckbox.checked) {
          // diset hapus gambar lama
          img.src = '';
          img.style.display = 'none';
          placeholder.style.display = 'block';
          showClear(true); // biar bisa klik lagi untuk batal
        } else {
          showUrlPreview(currentUrl);
        }
      }
    });

    // drag & drop
    ['dragenter','dragover','dragleave','drop'].forEach(evt => {
      box.addEventListener(evt, (e) => { e.preventDefault(); e.stopPropagation(); });
    });

    box.addEventListener('dragenter', () => box.classList.add('iw-dragover'));
    box.addEventListener('dragover', () => box.classList.add('iw-dragover'));
    box.addEventListener('dragleave', () => box.classList.remove('iw-dragover'));
    box.addEventListener('drop', (e) => {
      box.classList.remove('iw-dragover');
      const file = e.dataTransfer && e.dataTransfer.files && e.dataTransfer.files[0];
      if (!file) return;

      const dt = new DataTransfer();
      dt.items.add(file);
      input.files = dt.files;

      setPreview(file);
    });
  }

  document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.image-widget').forEach(initWidget);
  });
})();
