import Swal from 'sweetalert2';
import 'sweetalert2/dist/sweetalert2.min.css';

const base = {
  confirmButtonText: 'OK',
  allowOutsideClick: false,
  allowEscapeKey: true,
  buttonsStyling: true,
  customClass: {
    popup: 'fon-swal-popup',
    confirmButton: 'fon-swal-confirm',
  },
};

window.swalSuccess = function swalSuccess(title = 'Success', text = '') {
  return Swal.fire({
    ...base,
    icon: 'success',
    title,
    text,
    confirmButtonColor: '#34ef5a',
    iconColor: '#34ef5a',
  });
};

window.swalError = function swalError(title = 'Something went wrong', text = '') {
  return Swal.fire({
    ...base,
    icon: 'error',
    title,
    text,
    confirmButtonColor: '#e11d48',
    iconColor: '#e11d48',
  });
};

function showFlash() {
  const flash = window.__SWAL_FLASH__;
  if (!flash) return;
  window.__SWAL_FLASH__ = null;

  if (flash.icon === 'error') {
    window.swalError(flash.title ?? 'Something went wrong', flash.text ?? '');
  } else {
    window.swalSuccess(flash.title ?? 'Success', flash.text ?? '');
  }
}

document.addEventListener('DOMContentLoaded', showFlash);
document.addEventListener('livewire:navigated', showFlash);

document.addEventListener('livewire:init', () => {
  Livewire.on('swal:success', (...args) => {
    const data = args[0] ?? {};
    window.swalSuccess(data.title ?? 'Success', data.text ?? '');
  });

  Livewire.on('swal:error', (...args) => {
    const data = args[0] ?? {};
    window.swalError(data.title ?? 'Something went wrong', data.text ?? '');
  });

  Livewire.hook('request', ({ fail }) => {
    fail(({ status }) => {
      if (status === 422) {
        window.swalError('Not saved', 'Please fix the highlighted fields and try again.');
        return;
      }

      if (status >= 500) {
        window.swalError('Something went wrong', 'The action could not be completed. Please try again.');
      }
    });
  });
});
