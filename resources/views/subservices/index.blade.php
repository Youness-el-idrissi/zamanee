@extends('layouts.dashboard')
@section('title','Sous-services')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <h1 class="h4 mb-0">Sous-services</h1>
  <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#subserviceModal" data-mode="create">
    + Ajouter un sous-service
  </button>
</div>

@if(session('ok')) <div class="alert alert-success">{{ session('ok') }}</div> @endif
@if($errors->any())
  <div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
@endif

<form method="GET" class="mb-3 d-flex gap-2">
  <select name="service_id" class="form-select" style="max-width:280px">
    <option value="">— Tous les services —</option>
    @foreach($services as $svc)
      <option value="{{ $svc->id }}" {{ request('service_id')==$svc->id?'selected':'' }}>
        {{ $svc->name_fr }}
      </option>
    @endforeach
  </select>
  <button class="btn btn-outline-secondary">Filtrer</button>
</form>

<div class="row g-3">
@forelse($subservices as $ss)
  <div class="col-md-6 col-xl-4">
    <div class="card h-100">
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-start">
          <div>
            @if($ss->cover_image)
  <img src="{{ asset('storage/'.$ss->cover_image) }}" class="card-img-top" style="object-fit:cover;height:160px" alt="">
@endif

            <h5 class="card-title mb-1">{{ $ss->name_fr }}</h5>
            <div class="text-muted small">{{ $ss->slug }} • <strong>{{ $ss->service->name_fr ?? '' }}</strong></div>
          </div>
          <span class="badge {{ $ss->is_active?'bg-success':'bg-secondary' }}">{{ $ss->is_active?'Actif':'Inactif' }}</span>
        </div>
        @if($ss->duration_minutes)
          <div class="small text-muted mt-1">Durée : {{ $ss->duration_minutes }} min</div>
        @endif
        <p class="mt-2 mb-0">{{ \Illuminate\Support\Str::limit($ss->short_description_fr, 100) }}</p>
        @if($ss->video_url)
          <a class="small d-inline-block mt-1" target="_blank" href="{{ $ss->video_url }}">Vidéo</a>
        @endif
      </div>
      <div class="card-footer bg-white d-flex gap-2">
        <button class="btn btn-sm btn-outline-primary"
          data-bs-toggle="modal" data-bs-target="#subserviceModal"
          data-mode="edit"
          data-id="{{ $ss->id }}"
          data-service_id="{{ $ss->service_id }}"
          data-slug="{{ $ss->slug }}"
          data-name_fr="{{ $ss->name_fr }}"
          data-name_ar="{{ $ss->name_ar }}"
          data-short_fr="{{ $ss->short_description_fr }}"
          data-short_ar="{{ $ss->short_description_ar }}"
          data-full_fr="{{ $ss->full_description_fr }}"
          data-full_ar="{{ $ss->full_description_ar }}"
          data-duration="{{ $ss->duration_minutes }}"
          data-likes="{{ $ss->total_likes }}"
          data-video_url="{{ $ss->video_url }}"
          data-is_active="{{ $ss->is_active ? 1 : 0 }}"
        >Éditer</button>

        <form method="POST" action="{{ route('subservices.destroy',$ss) }}" class="ms-auto js-delete-form">
          @csrf @method('DELETE')
          <button class="btn btn-sm btn-outline-danger">Supprimer</button>
        </form>
      </div>
    </div>
  </div>
@empty
  <div class="col-12">
    <div class="alert alert-info">Aucun sous-service.</div>
  </div>
@endforelse
</div>

<div class="mt-3">{{ $subservices->withQueryString()->links() }}</div>

@include('subservices.partials.modals')
@endsection

@push('scripts')
  @include('subservices.partials.scripts')
@endpush
