(() => {
  const form = document.querySelector('form[enctype="multipart/form-data"]');
  const input = document.querySelector('#photo');
  const dialog = document.querySelector('#photoCropDialog');
  const image = document.querySelector('#cropImage');
  const applyButton = document.querySelector('#applyCrop');
  const preview = document.querySelector('#photoPreview');
  const previewImage = document.querySelector('#photoPreviewImage');
  const previewLabel = document.querySelector('#photoPreviewLabel');

  if (!form || !input || !dialog || !image) return;

  let cropper = null;
  let objectUrl = '';
  let previewUrl = '';

  const releaseObjectUrl = () => {
    if (objectUrl) URL.revokeObjectURL(objectUrl);
    objectUrl = '';
  };

  const closeCrop = (discardFile) => {
    if (cropper) cropper.destroy();
    cropper = null;
    dialog.close();
    releaseObjectUrl();
    if (discardFile) {
      input.value = '';
    }
  };

  input.addEventListener('change', () => {
    const file = input.files?.[0];
    if (!file) return;

    releaseObjectUrl();
    objectUrl = URL.createObjectURL(file);
    if (typeof window.Cropper !== 'function') {
      previewImage.src = objectUrl;
      previewLabel.textContent = 'Pratinjau foto (belum dipotong)';
      preview.hidden = false;
      return;
    }

    image.onload = () => {
      if (cropper) cropper.destroy();
      cropper = new Cropper(image, {
        aspectRatio: 1,
        viewMode: 1,
        dragMode: 'move',
        autoCropArea: 0.88,
        responsive: true,
        background: false,
        movable: true,
        zoomable: true,
        rotatable: true,
        scalable: false,
        guides: false,
        center: true,
        highlight: false,
      });
      dialog.showModal();
    };
    image.src = objectUrl;
  });

  document.querySelectorAll('[data-crop-action]').forEach((button) => {
    button.addEventListener('click', () => {
      if (!cropper) return;
      const actions = {
        'rotate-left': () => cropper.rotate(-90),
        'rotate-right': () => cropper.rotate(90),
        'zoom-in': () => cropper.zoom(0.1),
        'zoom-out': () => cropper.zoom(-0.1),
        reset: () => cropper.reset(),
      };
      actions[button.dataset.cropAction]?.();
    });
  });

  const cancelButtons = [document.querySelector('#cancelCrop'), document.querySelector('#cancelCropAction')];
  cancelButtons.forEach((button) => button.addEventListener('click', () => closeCrop(true)));
  dialog.addEventListener('cancel', (event) => {
    event.preventDefault();
    closeCrop(true);
  });

  applyButton.addEventListener('click', () => {
    if (!cropper) return;
    applyButton.disabled = true;
    const canvas = cropper.getCroppedCanvas({
      width: 900,
      height: 900,
      imageSmoothingEnabled: true,
      imageSmoothingQuality: 'high',
    });
    canvas.toBlob((blob) => {
      applyButton.disabled = false;
      if (!blob) {
        alert('Hasil crop tidak dapat dibuat. Coba kembali.');
        return;
      }

      const croppedFile = new File([blob], 'foto-perangkat.jpg', { type: 'image/jpeg' });
      const transfer = new DataTransfer();
      transfer.items.add(croppedFile);
      input.files = transfer.files;
      if (previewUrl) URL.revokeObjectURL(previewUrl);
      previewUrl = URL.createObjectURL(blob);
      previewImage.src = previewUrl;
      previewLabel.textContent = 'Pratinjau hasil crop';
      preview.hidden = false;
      closeCrop(false);
    }, 'image/jpeg', 0.92);
  });

})();