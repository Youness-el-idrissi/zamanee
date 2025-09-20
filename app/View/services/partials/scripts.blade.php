<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
(function () {
  // Ouverture de la modal: config mode create / edit
  const modalEl = document.getElementById('serviceModal');
  modalEl.addEventListener('show.bs.modal', function (event) {
    const button = event.relatedTarget;
    const mode = button.getAttribute('data-mode'); // "create" | "edit"

    const form = document.getElementById('serviceForm');
    const title = document.getElementById('serviceModalTitle');
    const methodField = document.getElementById('methodField');
    const submitBtn = document.getElementById('serviceSubmitBtn');

    // reset
    form.reset();
    methodField.innerHTML = '';

    if (mode === 'create') {
      title.textContent = 'Nouveau service';
      form.action = "{{ route('services.store') }}";
      submitBtn.textContent = 'Créer';
      form.querySelector('[name=is_active]').checked = true;
    } else {
      title.textContent = 'Éditer le service';
      const id = button.getAttribute('data-id');
      form.action = "{{ url('services') }}/" + id;
      methodField.innerHTML = '@method("PUT")';
      submitBtn.textContent = 'Mettre à jour';

      // Remplir les champs depuis les data-*
      form.querySelector('[name=name_fr]').value = button.getAttribute('data-name_fr') || '';
      form.querySelector('[name=name_ar]').value = button.getAttribute('data-name_ar') || '';
      form.querySelector('[name=slug]').value = button.getAttribute('data-slug') || '';
      form.querySelector('[name=icon]').value = button.getAttribute('data-icon') || '';
      form.querySelector('[name=description_fr]').value = button.getAttribute('data-description_fr') || '';
      form.querySelector('[name=description_ar]').value = button.getAttribute('data-description_ar') || '';
      form.querySelector('[name=video_url]').value = button.getAttribute('data-video_url') || '';
      const active = button.getAttribute('data-is_active') === '1';
      form.querySelector('[name=is_active]').checked = active;
    }
  });

  // Confirmation suppression
  document.querySelectorAll('.js-delete-form').forEach(function (f) {
    f.addEventListener('submit', function (e) {
      e.preventDefault();
      Swal.fire({
        title: 'Supprimer ce service ?',
        text: "Cette action est irréversible.",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Oui, supprimer',
        cancelButtonText: 'Annuler'
      }).then((res) => {
        if (res.isConfirmed) f.submit();
      });
    });
  });
})();
</script>
