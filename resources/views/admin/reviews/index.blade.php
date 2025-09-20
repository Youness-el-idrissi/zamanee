{{-- resources/views/admin/reviews/index.blade.php --}}
@extends('layouts.dashboard')
@section('title','Avis — Modération')

@section('content')
@if(session('ok')) <div class="alert alert-success">{{ session('ok') }}</div> @endif
@if(session('err')) <div class="alert alert-danger">{{ session('err') }}</div> @endif

<div class="card">
  <div class="card-header d-flex justify-content-between align-items-center">
    <strong>Avis</strong>
    <div>
      <a href="{{ url()->current() }}?status=pending" class="btn btn-sm btn-outline-warning me-2">En attente</a>
      <a href="{{ url()->current() }}?status=approved" class="btn btn-sm btn-outline-success me-2">Approuvés</a>
      <a href="{{ url()->current() }}?status=rejected" class="btn btn-sm btn-outline-secondary">Rejetés</a>
    </div>
  </div>
  <div class="card-body p-0">
    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0">
        <thead class="table-light">
          <tr>
            <th>Service</th><th>Utilisateur</th><th>Note</th><th>Titre</th><th>Statut</th><th>Date</th><th class="text-end">Actions</th>
          </tr>
        </thead>
        <tbody>
          @forelse($reviews as $r)
            <tr>
              <td>{{ $r->service->name_fr }}</td>
              <td>{{ $r->user->name ?? '—' }}</td>
              <td>{{ $r->rating }}/5</td>
              <td class="text-truncate" style="max-width:260px">{{ $r->title }}</td>
              <td>
                <span class="badge {{ $r->status==='approved'?'bg-success':($r->status==='pending'?'bg-warning text-dark':'bg-secondary') }}">{{ $r->status }}</span>
              </td>
              <td>{{ $r->created_at->format('Y-m-d H:i') }}</td>
              <td class="text-end">
                @if($r->status==='pending')
                  <form class="d-inline" method="POST" action="{{ route('admin.reviews.approve',$r) }}">@csrf
                    <button class="btn btn-sm btn-success">Approuver</button>
                  </form>
                  <form class="d-inline" method="POST" action="{{ route('admin.reviews.reject',$r) }}">@csrf
                    <button class="btn btn-sm btn-outline-secondary">Rejeter</button>
                  </form>
                @endif
                <form class="d-inline" method="POST" action="{{ route('admin.reviews.destroy',$r) }}">@csrf @method('DELETE')
                  <button class="btn btn-sm btn-outline-danger">Supprimer</button>
                </form>
              </td>
            </tr>
          @empty
            <tr><td colspan="7" class="text-center text-muted py-4">Aucun avis.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
  <div class="card-footer">
    {{ $reviews->withQueryString()->links() }}
  </div>
</div>
@endsection
