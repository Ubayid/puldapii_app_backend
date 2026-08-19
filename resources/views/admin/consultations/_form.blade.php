@csrf

<div class="form-group">
  <label>User</label>
  <select name="user_id" class="form-control @error('user_id') is-invalid @enderror" required>
    <option value="">-- Pilih User --</option>
    @foreach($users as $user)
      <option value="{{ $user->id }}"
        {{ old('user_id', $consultation->user_id ?? '') == $user->id ? 'selected' : '' }}>
        {{ $user->name }}{{ $user->email ? ' - '.$user->email : '' }}
      </option>
    @endforeach
  </select>

  @error('user_id')
    <span class="invalid-feedback">{{ $message }}</span>
  @enderror
</div>

<div class="form-group">
  <label>Keahlian</label>
  <select name="expertise_id" class="form-control @error('expertise_id') is-invalid @enderror" required>
    <option value="">-- Pilih Keahlian --</option>
    @foreach($expertises as $expertise)
      <option value="{{ $expertise->id }}"
        {{ old('expertise_id', $consultation->expertise_id ?? '') == $expertise->id ? 'selected' : '' }}>
        {{ $expertise->name }}
      </option>
    @endforeach
  </select>

  @error('expertise_id')
    <span class="invalid-feedback">{{ $message }}</span>
  @enderror
</div>

<div class="form-group">
  <label>Judul Pertanyaan</label>
  <input
    type="text"
    name="title"
    class="form-control @error('title') is-invalid @enderror"
    value="{{ old('title', $consultation->title ?? '') }}"
    placeholder="Masukkan judul pertanyaan"
    required
  >

  @error('title')
    <span class="invalid-feedback">{{ $message }}</span>
  @enderror
</div>

<div class="form-group">
  <label>Isi Pertanyaan</label>
  <textarea
    name="question"
    class="form-control @error('question') is-invalid @enderror"
    rows="6"
    placeholder="Tulis isi pertanyaan di sini"
    required
  >{{ old('question', $consultation->question ?? '') }}</textarea>

  @error('question')
    <span class="invalid-feedback">{{ $message }}</span>
  @enderror
</div>