{{-- Modal créer/éditer un service --}}
<div class="modal fade" id="serviceModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
      <div class="modal-content">
        <form id="serviceForm" method="POST" enctype="multipart/form-data">
          @csrf
          <div id="methodField"></div> {{-- injecté en JS pour PUT lors de l’édition --}}

          <div class="modal-header">
            <h5 class="modal-title" id="serviceModalTitle">Nouveau service</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
          </div>

          <div class="modal-body">
            <div class="row g-3">
              <div class="col-md-6">
                <label class="form-label">Nom (FR) *</label>
                <input name="name_fr" class="form-control" required>
              </div>
              <div class="col-md-6">
                <label class="form-label">Nom (AR)</label>
                <input name="name_ar" class="form-control" dir="rtl">
              </div>

              <div class="col-md-6">
                <label class="form-label">Slug</label>
                <input name="slug" class="form-control" placeholder="ex: spa">
              </div>
              <div class="col-md-6">
                <label class="form-label">Icône</label>
                <input name="icon" class="form-control" placeholder="ex: ph-spa">
              </div>

              <div class="col-12">
                <label class="form-label">Description (FR)</label>
                <textarea name="description_fr" rows="3" class="form-control"></textarea>
              </div>
              <div class="col-12">
                <label class="form-label">Description (AR)</label>
                <textarea name="description_ar" rows="3" class="form-control" dir="rtl"></textarea>
              </div>

              <div class="col-md-6">
                <label class="form-label">Image de couverture</label>
                <input type="file" name="cover_image" accept="image/*" class="form-control">
              </div>
              <div class="col-md-6">
                <label class="form-label">Galerie (plusieurs images)</label>
                <input type="file" name="gallery[]" multiple accept="image/*" class="form-control">
              </div>

              <div class="col-md-6">
                <label class="form-label">Vidéo (URL YouTube/Vimeo)</label>
                <input name="video_url" type="url" class="form-control" placeholder="https://...">
              </div>
              <div class="col-md-6">
                <label class="form-label">Ou fichier vidéo</label>
                <input type="file" name="video_file" accept="video/mp4,video/webm,video/ogg" class="form-control">
              </div>

              <div class="col-md-4 form-check form-switch ms-2">
                <input class="form-check-input" type="checkbox" name="is_active" value="1" checked>
                <label class="form-check-label">Activer</label>
              </div>
            </div>
          </div>

          <div class="modal-footer">
            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Annuler</button>
            <button class="btn btn-primary" id="serviceSubmitBtn">Enregistrer</button>
          </div>
        </form>
      </div>
    </div>
  </div>
