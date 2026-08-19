@extends('adminlte::page')

@section('title', 'Consultations')

@section('content')
@if(session('success'))
  <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="row">
  <div class="col-12">
    <div class="card mt-3">
      <div class="card-header d-flex align-items-center">
        <h3 class="card-title mb-0 mr-3">
          <i class="fas fa-comments mr-2"></i> Daftar Konsultasi
        </h3>

        <form class="ml-auto d-flex" method="GET" action="{{ route('admin.consultations.index') }}">
          <input type="text" name="q" class="form-control form-control-sm"
                 placeholder="Cari judul / user / ustadz / keahlian..." value="{{ $q ?? '' }}">

          <button class="btn btn-sm btn-outline-secondary mr-2" type="submit">
            <i class="fas fa-search"></i>
          </button>

          <select name="per_page" class="form-control form-control-sm">
            @foreach([10,20,50,100] as $n)
              <option value="{{ $n }}" {{ (int)request('per_page', 10) === $n ? 'selected' : '' }}>
                {{ $n }}
              </option>
            @endforeach
          </select>
        </form>

        <a href="{{ route('admin.consultations.create') }}" class="btn btn-primary btn-sm ml-2">
          <i class="fas fa-plus mr-1"></i> Tambah
        </a>
      </div>

      <div class="card-body p-0">
        <table class="table table-striped mb-0">
          <thead>
            <tr>
              <th style="width:60px">#</th>
              <th>User</th>
              <th>Ustadz</th>
              <th>Keahlian</th>
              <th>Judul</th>
              <th>Status</th>
              <th>Dijawab</th>
              <th style="width:150px">Aksi</th>
            </tr>
          </thead>

          <tbody>
            @forelse($consultations as $i => $row)
              <tr>
                <td class="align-middle">{{ $consultations->firstItem() + $i }}</td>

                <td class="align-middle">
                  <div class="font-weight-bold">{{ $row->user->name ?? '-' }}</div>
                  @if(!empty($row->user->email))
                    <small class="text-muted">{{ $row->user->email }}</small>
                  @endif
                </td>

                <td class="align-middle">
                  <div class="d-flex align-items-center">
                    <div>
                      <div class="font-weight-bold">{{ $row->ustadz->name ?? '-' }}</div>
                    </div>
                  </div>
                </td>

                <td class="align-middle">
                  {{ $row->expertise->name ?? '-' }}
                </td>

                <td class="align-middle">
                  <div class="font-weight-bold">{{ $row->title }}</div>
                </td>

                <td class="align-middle">
                  @if($row->status === 'answered')
                    <span class="badge badge-success">Dijawab</span>
                  @elseif($row->status === 'pending')
                    <span class="badge badge-warning">Pending</span>
                  @else
                    <span class="badge badge-secondary">{{ ucfirst($row->status ?? '-') }}</span>
                  @endif
                </td>

                <td class="align-middle">
                  @if($row->answered_at)
                    {{ $row->answered_at->translatedFormat('d F Y H:i') }}
                  @else
                    <span class="text-muted">-</span>
                  @endif
                </td>

                <td class="text-nowrap align-middle">
                  
                 <a href="{{ route('admin.consultations.edit', $row->id) }}" class="btn btn-success btn-sm" title="Jawab Pertanyaan">
 					 <i class="fas fa-reply"></i>
				 </a>

                  
                  <a href="{{ route('admin.consultations.show', $row->id) }}" class="btn btn-info btn-sm">
                    <i class="fas fa-eye"></i>
                  </a>

                  <form action="{{ route('admin.consultations.destroy', $row->id) }}" method="POST"
                        class="d-inline"
                        onsubmit="return confirm('Yakin hapus konsultasi ini?')">
                    @csrf
                    @method('DELETE')

                    <button class="btn btn-danger btn-sm" type="submit">
                      <i class="fas fa-trash"></i>
                    </button>
                  </form>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="8" class="text-center text-muted py-4">
                  Belum ada data konsultasi.
                </td>
              </tr>
            @endforelse
          </tbody>
        </table>
                  <div class="mt-3 d-flex justify-content-center">
                {{ $consultations->links() }}
            </div>
      </div>

      @if($consultations->hasPages())
        <div class="card-footer">
          {{ $consultations->links() }}
        </div>
      @endif
    </div>
  </div>
</div>
@endsection