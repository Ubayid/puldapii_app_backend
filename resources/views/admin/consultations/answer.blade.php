@extends('adminlte::page')

@section('title', 'Jawab Pertanyaan')

@section('content')
@if(session('success'))
  <div class="alert alert-success mt-3">{{ session('success') }}</div>
@endif

<div class="row">
  <div class="col-md-12">
    <div class="card mt-3">
      <div class="card-header">
        <h3 class="card-title">
          <i class="fas fa-reply mr-2"></i> Jawab Pertanyaan
        </h3>
      </div>

      <form action="{{ route('admin.consultations.answer', $consultation->id) }}" method="POST">
        @csrf

        <div class="card-body">
          <div class="form-group">
            <label>User</label>
            <input
              type="text"
              class="form-control"
              value="{{ $consultation->user->name ?? '-' }}{{ !empty($consultation->user->email) ? ' - '.$consultation->user->email : '' }}"
              readonly
            >
          </div>

          <div class="form-group">
            <label>Keahlian</label>
            <input
              type="text"
              class="form-control"
              value="{{ $consultation->expertise->name ?? '-' }}"
              readonly
            >
          </div>

          <div class="form-group">
            <label>Judul Pertanyaan</label>
            <input
              type="text"
              class="form-control"
              value="{{ $consultation->title ?? '-' }}"
              readonly
            >
          </div>

          <div class="form-group">
            <label>Isi Pertanyaan</label>
            <textarea class="form-control" rows="6" readonly>{{ $consultation->question ?? '-' }}</textarea>
          </div>

<div class="form-group">
  <label>Ustadz yang Menjawab</label>

  <select name="ustadz_id" class="form-control @error('ustadz_id') is-invalid @enderror" required>
    <option value="">-- Pilih Ustadz --</option>

    @forelse($ustadzs as $ustadz)
      <option value="{{ $ustadz->id }}"
        {{ old('ustadz_id', $consultation->ustadz_id ?? '') == $ustadz->id ? 'selected' : '' }}>
        {{ $ustadz->name }}
      </option>
    @empty
      <option value="" disabled>
        Tidak ada ustadz dengan keahlian ini
      </option>
    @endforelse
  </select>

  @error('ustadz_id')
    <span class="invalid-feedback">{{ $message }}</span>
  @enderror
</div>

          <div class="form-group">
            <label>Jawaban</label>
            <textarea
              name="answer"
              class="form-control @error('answer') is-invalid @enderror"
              rows="8"
              placeholder="Tulis jawaban di sini"
              required
            >{{ old('answer', $consultation->answer ?? '') }}</textarea>

            @error('answer')
              <span class="invalid-feedback">{{ $message }}</span>
            @enderror
          </div>
        </div>

        <div class="card-footer">
          <a href="{{ route('admin.consultations.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left mr-1"></i> Kembali
          </a>

          <button type="submit" class="btn btn-success">
            <i class="fas fa-reply mr-1"></i> Simpan Jawaban
          </button>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection