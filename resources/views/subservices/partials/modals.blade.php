{{-- Modal créer/éditer un sous-service --}}
<div class="modal fade" id="subserviceModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
      <div class="modal-content">
        <form id="subserviceForm" method="POST" enctype="multipart/form-data">
          @csrf
          <div id="methodField"></div>

          <div class="modal-header">
            <h5 class="modal-title" id="subserviceModalTitle">Nouveau sous-service</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
          </div>

          <!-- Force internal scroll -->
          <div class="modal-body overflow-auto" style="max-height: calc(100vh - 12rem);">
            <div class="row g-3">

              <div class="col-md-6">
                <label class="form-label">Service parent *</label>
                <select name="service_id" class="form-select" required>
                  <option value="">— choisir —</option>
                  @foreach($services as $svc)
                    <option value="{{ $svc->id }}">{{ $svc->name_fr }}</option>
                  @endforeach
                </select>
              </div>

              <div class="col-md-6">
                <label class="form-label">Slug</label>
                <input name="slug" class="form-control" placeholder="ex: hammam">
              </div>

              <div class="col-md-6">
                <label class="form-label">Nom (FR) *</label>
                <input name="name_fr" class="form-control" required>
              </div>
              <div class="col-md-6">
                <label class="form-label">Nom (AR)</label>
                <input name="name_ar" class="form-control" dir="rtl">
              </div>

              <div class="col-md-6">
                <label class="form-label">Description courte (FR)</label>
                <textarea name="short_description_fr" rows="2" class="form-control"></textarea>
              </div>
              <div class="col-md-6">
                <label class="form-label">Description courte (AR)</label>
                <textarea name="short_description_ar" rows="2" class="form-control" dir="rtl"></textarea>
              </div>

              <div class="col-12">
                <label class="form-label">Description complète (FR)</label>
                <textarea name="full_description_fr" rows="3" class="form-control"></textarea>
              </div>
              <div class="col-12">
                <label class="form-label">Description complète (AR)</label>
                <textarea name="full_description_ar" rows="3" class="form-control" dir="rtl"></textarea>
              </div>

              <div class="col-md-4">
                <label class="form-label">Durée (minutes)</label>
                <input name="duration_minutes" type="number" min="1" class="form-control">
              </div>
              <div class="col-md-4">
                <label class="form-label">Likes</label>
                <input name="total_likes" type="number" min="0" class="form-control" value="0">
              </div>
              <div class="col-md-4 d-flex align-items-center">
                <div class="form-check form-switch ms-2">
                  <input class="form-check-input" type="checkbox" name="is_active" value="1" checked>
                  <label class="form-check-label">Activer</label>
                </div>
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

              <hr class="my-2">

              <div class="col-12">
                <label class="form-label d-block">Prix</label>

                <div id="pricesRepeater" class="vstack gap-2">
                  <!-- Row template -->
                  <div class="row g-2 price-row">
                    <div class="col-md-5">
                      <input name="price_label_fr[]" class="form-control" placeholder="Libellé (FR)">
                    </div>
                    <div class="col-md-3">
                      <input name="price_amount[]" type="number" step="0.01" class="form-control" placeholder="Montant (ex: 150)">
                    </div>
                    <div class="col-md-2">
                      <input name="price_currency[]" class="form-control" value="MAD" maxlength="3">
                    </div>
                    <div class="col-md-2 d-grid">
                      <button type="button" class="btn btn-outline-secondary btn-add-price">+ Ajouter</button>
                    </div>
                  </div>
                </div>

                <small class="text-muted">
                  Le montant est en devise (pas en centimes), ex: 150 = 150.00 MAD.
                </small>
              </div>

            </div>
          </div>

          <div class="modal-footer">
            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Annuler</button>
            <button type="submit" class="btn btn-primary" id="subserviceSubmitBtn">Enregistrer</button>
          </div>
        </form>
      </div>
    </div>
  </div>
