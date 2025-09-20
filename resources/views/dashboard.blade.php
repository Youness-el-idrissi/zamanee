{{-- resources/views/dashboard/index.blade.php --}}
@extends('layouts.dashboard')
@section('title','Dashboard')

@section('content')
@if(session('ok')) <div class="alert alert-success">{{ session('ok') }}</div> @endif

<div class="row g-3">
  <div class="col-md-3">
    <div class="card shadow-sm">
      <div class="card-body">
        <div class="text-muted">Services</div>
        <div class="h3 mb-0">{{ $stats['services'] }}</div>
      </div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="card shadow-sm">
      <div class="card-body">
        <div class="text-muted">Avis approuvés</div>
        <div class="h3 mb-0">{{ $stats['reviews_approved'] }}</div>
      </div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="card shadow-sm">
      <div class="card-body">
        <div class="text-muted">Avis en attente</div>
        <div class="h3 mb-0">{{ $stats['reviews_pending'] }}</div>
      </div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="card shadow-sm">
      <div class="card-body">
        <div class="text-muted">Note moyenne (globale)</div>
        <div class="h3 mb-0">{{ number_format($stats['avg_rating_global'],2) }}</div>
      </div>
    </div>
  </div>
</div>

<div class="card mt-4">
  <div class="card-header d-flex justify-content-between align-items-center">
    <strong>Derniers avis</strong>
    <a href="{{ route('admin.reviews.index') }}" class="btn btn-sm btn-outline-primary">Gérer</a>
  </div>
  <div class="card-body p-0">
    <div class="table-responsive">
      <table class="table table-sm mb-0">
        <thead class="table-light">
          <tr>
            <th>Service</th><th>Utilisateur</th><th>Note</th><th>Statut</th><th>Date</th>
          </tr>
        </thead>
        <tbody>
          @forelse($latest as $r)
            <tr>
              <td>{{ $r->service->name_fr }}</td>
              <td>{{ $r->user->name ?? '—' }}</td>
              <td>{{ $r->rating }}/5</td>
              <td><span class="badge {{ $r->status==='approved'?'bg-success':($r->status==='pending'?'bg-warning text-dark':'bg-secondary') }}">{{ $r->status }}</span></td>
              <td>{{ $r->created_at->diffForHumans() }}</td>
            </tr>
          @empty
            <tr><td colspan="5" class="text-muted text-center py-3">Aucun avis.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>
@endsection
