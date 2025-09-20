<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
(function(){
  // --- Repeater Prix ---
  const container = document.getElementById('pricesRepeater');
  container?.addEventListener('click', function(e){
    if(e.target.classList.contains('btn-add-price')){
      const row = e.target.closest('.price-row');
      const clone = row.cloneNode(true);
      clone.querySelectorAll('input').forEach(i => i.value = i.name.startsWith('price_currency') ? 'MAD' : '');
      clone.querySelector('.btn-add-price').classList.remove('btn-add-price');
      clone.querySelector('button').classList.add('btn-remove-price');
      clone.querySelector('button').textContent = '— Supprimer';
      container.appendChild(clone);
    }
    if(e.target.classList.contains('btn-remove-price')){
      const rows = container.querySelectorAll('.price-row');
      if(rows.length > 1) e.target.closest('.price-row').remove();
    }
  });

  // --- Modal: create / edit ---
  const modalEl = document.getElementById('subserviceModal');
  modalEl.addEventListener('show.bs.modal', function (event) {
    const btn = event.relatedTarget;
    const mode = btn.getAttribute('data-mode');
    const form = document.getElementById('subserviceForm');
    const title = document.getElementById('subserviceModalTitle');
    const methodField = document.getElementById('methodField');
    const submitBtn = document.getElementById('subserviceSubmitBtn');

    // reset form (y compris repeater)
    form.reset();
    methodField.innerHTML = '';
    // garder une seule ligne de prix
    const rows = container.querySelectorAll('.price-row');
    rows.forEach((r,i)=>{ if(i>0) r.remove(); });

    if(mode === 'create'){
      title.textContent = 'Nouveau sous-service';
      form.action = "{{ route('subservices.store') }}";
      submitBtn.textContent = 'Créer';
      form.querySelector('[name=is_active]').checked = true;
    } else {
      title.textContent = 'Éditer le sous-service';
      const id = btn.getAttribute('data-id');
      form.action = "{{ url('subservices') }}/" + id;
      methodField.innerHTML = '@method("PUT")';
      submitBtn.textContent = 'Mettre à jour';

      // remplir
      form.querySelector('[name=service_id]').value = btn.getAttribute('data-service_id') || '';
      form.querySelector('[name=slug]').value = btn.getAttribute('data-slug') || '';
      form.querySelector('[name=name_fr]').value = btn.getAttribute('data-name_fr') || '';
      form.querySelector('[name=name_ar]').value = btn.getAttribute('data-name_ar') || '';
      form.querySelector('[name=short_description_fr]').value = btn.getAttribute('data-short_fr') || '';
      form.querySelector('[name=short_description_ar]').value = btn.getAttribute('data-short_ar') || '';
      form.querySelector('[name=full_description_fr]').value = btn.getAttribute('data-full_fr') || '';
      form.querySelector('[name=full_description_ar]').value = btn.getAttribute('data-full_ar') || '';
      form.querySelector('[name=duration_minutes]').value = btn.getAttribute('data-duration') || '';
      form.querySelector('[name=total_likes]').value = btn.getAttribute('data-likes') || 0;
      form.querySelector('[name=video_url]').value = btn.getAttribute('data-video_url') || '';
      form.querySelector('[name=is_active]').checked = btn.getAttribute('data-is_active') === '1';

      // les prix existants: on ne les pré-remplit pas ici (nécessite JSON) -> on laisse simple
    }
  });

  // --- Suppression confirm ---
  document.querySelectorAll('.js-delete-form').forEach(function (f) {
    f.addEventListener('submit', function (e) {
      e.preventDefault();
      Swal.fire({
        title: 'Supprimer ce sous-service ?',
        text: "Action irréversible.",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Oui, supprimer',
        cancelButtonText: 'Annuler'
      }).then((res)=>{ if(res.isConfirmed) f.submit(); });
    });
  });
})();
</script>
