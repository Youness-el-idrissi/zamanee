@extends('layouts.dashboard')
@section('title','Services')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <h1 class="h4 mb-0">Services</h1>
  <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#serviceModal"
          data-mode="create">+ Ajouter un service</button>
</div>

@if(session('ok')) <div class="alert alert-success">{{ session('ok') }}</div> @endif
@if(session('err')) <div class="alert alert-danger">{{ session('err') }}</div> @endif

<div class="row g-3">
  @foreach($services as $s)
    <div class="col-md-6 col-xl-4">
      <div class="card h-100">
        @if($s->cover_image)
          <img src="{{ asset('storage/'.$s->cover_image) }}" class="card-img-top" style="object-fit:cover;height:160px" alt="">
        @endif
        <div class="card-body">
          <div class="d-flex justify-content-between align-items-start">
            <div>
              <h5 class="card-title mb-1">{{ $s->name_fr }}</h5>
              <div class="text-muted small">{{ $s->slug }}</div>
            </div>
            <span class="badge {{ $s->is_active ? 'bg-success':'bg-secondary' }}">
              {{ $s->is_active ? 'Actif':'Inactif' }}
            </span>
          </div>
          <p class="mt-2 mb-0">{{ \Illuminate\Support\Str::limit($s->description_fr, 110) }}</p>
          @if($s->video_url)
            <a class="small d-inline-block mt-1" target="_blank" href="{{ $s->video_url }}">Lien vidéo</a>
          @endif
        </div>
        <div class="card-footer bg-white d-flex gap-2">
          <button class="btn btn-sm btn-outline-primary"
                  data-bs-toggle="modal" data-bs-target="#serviceModal"
                  data-mode="edit"
                  data-id="{{ $s->id }}"
                  data-slug="{{ $s->slug }}"
                  data-name_fr="{{ $s->name_fr }}"
                  data-name_ar="{{ $s->name_ar }}"
                  data-description_fr="{{ $s->description_fr }}"
                  data-description_ar="{{ $s->description_ar }}"
                  data-icon="{{ $s->icon }}"
                  data-video_url="{{ $s->video_url }}"
                  data-is_active="{{ $s->is_active ? 1 : 0 }}"
          >Éditer</button>

          <form method="POST" action="{{ route('services.destroy',$s) }}" class="ms-auto js-delete-form">
            @csrf @method('DELETE')
            <button class="btn btn-sm btn-outline-danger">Supprimer</button>
          </form>
        </div>
      </div>
    </div>
  @endforeach
</div>

<div class="mt-3">{{ $services->links() }}</div>

{{-- Modales --}}
@include('services.partials.modals')

@endsection

@push('scripts')
  @include('services.partials.scripts')
@endpush
