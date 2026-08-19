@extends('adminlte::page')

@section('title', 'Detail Konsultasi')

@section('content')
@php
  \Carbon\Carbon::setLocale('id');

  $userName = $consultation->user->name ?? '-';
  $userEmail = $consultation->user->email ?? '-';
  $ustadzName = $consultation->ustadz->name ?? '-';
  $expertiseName = $consultation->expertise->name ?? '-';

  $createdAt = $consultation->created_at
      ? $consultation->created_at->translatedFormat('d F Y H:i')
      : '-';

  $answeredAt = $consultation->answered_at
      ? $consultation->answered_at->translatedFormat('d F Y H:i')
      : '-';
@endphp

@if(session('success'))
  <div class="alert alert-success mt-3">{{ session('success') }}</div>
@endif

<div class="row">
  <div class="col-12">
    <div class="card mt-3">
      <div class="card-header d-flex align-items-center">
        <h3 class="card-title mb-0">
          <i class="fas fa-comments mr-2"></i> Detail Konsultasi
        </h3>

        <div class="ml-auto">
          <a href="{{ route('admin.consultations.index') }}" class="btn btn-default btn-sm">
            <i class="fas fa-arrow-left mr-1"></i> Kembali
          </a>
        </div>
      </div>

      <div class="card-body">
        <div class="d-flex justify-content-between align-items-start mb-3">
          <div>
            <h4 class="font-weight-bold mb-1">{{ $consultation->title }}</h4>
            <div class="text-muted">
              Ditanyakan oleh <strong>{{ $userName }}</strong>
              @if($userEmail && $userEmail !== '-')
                <span>({{ $userEmail }})</span>
              @endif
            </div>
          </div>

          <div>
            @if($consultation->status === 'answered')
              <span class="badge badge-success p-2">Dijawab</span>
            @elseif($consultation->status === 'pending')
              <span class="badge badge-warning p-2">Pending</span>
            @else
              <span class="badge badge-secondary p-2">
                {{ ucfirst($consultation->status ?? '-') }}
              </span>
            @endif
          </div>
        </div>

        <hr>

        <table class="table table-bordered">
          <tr>
            <th style="width: 220px;">User</th>
            <td>{{ $userName }}</td>
          </tr>
          <tr>
            <th>Email User</th>
            <td>{{ $userEmail }}</td>
          </tr>
          <tr>
            <th>Ustadz</th>
            <td>{{ $ustadzName }}</td>
          </tr>
          <tr>
            <th>Keahlian</th>
            <td>{{ $expertiseName }}</td>
          </tr>
          <tr>
            <th>Tanggal Tanya</th>
            <td>{{ $createdAt }}</td>
          </tr>
          <tr>
            <th>Tanggal Dijawab</th>
            <td>{{ $answeredAt }}</td>
          </tr>
        </table>

        <div class="card mt-3">
          <div class="card-header">
            <h3 class="card-title mb-0">
              <i class="fas fa-question-circle mr-1"></i> Pertanyaan
            </h3>
          </div>
          <div class="card-body">
            {!! !empty($consultation->question) ? nl2br(e($consultation->question)) : '-' !!}
          </div>
        </div>

        <div class="card mt-3">
          <div class="card-header">
            <h3 class="card-title mb-0">
              <i class="fas fa-comment-dots mr-1"></i> Jawaban
            </h3>
          </div>
          <div class="card-body">
            {!! !empty($consultation->answer) ? nl2br(e($consultation->answer)) : 'Belum ada jawaban.' !!}
          </div>
        </div>

        <div class="d-flex justify-content-end mt-4">
          <a href="{{ route('admin.consultations.edit', $consultation->id) }}" class="btn btn-warning mr-2">
            <i class="fas fa-edit mr-1"></i> Edit
          </a>

          <form action="{{ route('admin.consultations.destroy', $consultation->id) }}" method="POST"
                onsubmit="return confirm('Yakin hapus konsultasi ini?')">
            @csrf
            @method('DELETE')

            <button class="btn btn-danger" type="submit">
              <i class="fas fa-trash mr-1"></i> Hapus
            </button>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection