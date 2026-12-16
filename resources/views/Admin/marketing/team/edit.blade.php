@extends('adminlte::page')

@section('title', 'Edit Tim Bidan')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1 class="m-0">Edit Tim Bidan</h1>
        <a href="{{ route('management.marketing.team.index') }}" class="btn btn-theme-outline">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>
@stop

@section('content')
    <form action="{{ route('management.marketing.team.update', $team) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        
        <div class="row">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Informasi Tim Bidan</h3>
                    </div>
                    <div class="card-body">
                        <!-- Name -->
                        <div class="form-group">
                            <label for="name">Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                   id="name" name="name" value="{{ old('name', $team->name) }}" 
                                   placeholder="Contoh: Erni Puji Estri" required>
                            @error('name')
                            <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Speciality -->
                        <div class="form-group">
                            <label for="speciality">Spesialisasi <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('speciality') is-invalid @enderror" 
                                   id="speciality" name="speciality" value="{{ old('speciality', $team->speciality) }}" 
                                   placeholder="Contoh: Bidan" required>
                            @error('speciality')
                            <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Education -->
                        <div class="form-group">
                            <label for="education">Pendidikan</label>
                            <input type="text" class="form-control @error('education') is-invalid @enderror" 
                                   id="education" name="education" value="{{ old('education', $team->education) }}" 
                                   placeholder="Contoh: D3 Kebidanan, D4 Kebidanan, S1 Kebidanan">
                            @error('education')
                            <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Experience -->
                        <div class="form-group">
                            <label for="experience">Pengalaman (Tahun)</label>
                            <input type="text" class="form-control @error('experience') is-invalid @enderror" 
                                   id="experience" name="experience" value="{{ old('experience', $team->experience) }}" 
                                   placeholder="Contoh: 10, 15">
                            @error('experience')
                            <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                            <small class="form-text text-muted">Masukkan angka tahun pengalaman (contoh: 10)</small>
                        </div>

                        <!-- Schedule -->
                        <div class="form-group">
                            <label>Jadwal Praktik</label>
                            <p class="text-muted small mb-3">Tambahkan lebih dari satu slot jadwal jika praktik memiliki beberapa hari/jam.</p>

                            @php
                                $oldSchedules = old('schedule');
                                if ($oldSchedules === null) {
                                    $oldSchedules = $team->schedule_entries ?: [['day' => '', 'start' => '', 'end' => '']];
                                }
                            @endphp

                            <div id="scheduleRows">
                                @foreach($oldSchedules as $index => $schedule)
                                    <div class="schedule-row border rounded p-3 mb-3">
                                        <div class="form-row">
                                            <div class="form-group col-md-4 mb-0">
                                                <label>Hari</label>
                                                <select class="form-control" name="schedule[{{ $index }}][day]">
                                                    <option value="">Pilih hari</option>
                                                    @foreach(['Senin','Selasa','Rabu','Kamis','Jumat','Sabtu','Minggu'] as $day)
                                                        <option value="{{ $day }}" {{ ($schedule['day'] ?? '') === $day ? 'selected' : '' }}>{{ $day }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="form-group col-md-3 mb-0">
                                                <label>Mulai</label>
                                                <input type="time" class="form-control" name="schedule[{{ $index }}][start]" value="{{ $schedule['start'] ?? '' }}">
                                            </div>
                                            <div class="form-group col-md-3 mb-0">
                                                <label>Selesai</label>
                                                <input type="time" class="form-control" name="schedule[{{ $index }}][end]" value="{{ $schedule['end'] ?? '' }}">
                                            </div>
                                            <div class="form-group col-md-2 mb-0 d-flex align-items-end">
                                                <button type="button" class="btn btn-flat btn-flat-danger btn-block remove-schedule-row">Hapus</button>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            <button type="button" class="btn btn-theme-outline btn-sm" id="addScheduleRow">
                                <i class="fas fa-plus"></i> Tambah Jadwal
                            </button>

                            @error('schedule')
                            <span class="invalid-feedback d-block">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Description -->
                        <div class="form-group">
                            <label for="description">Deskripsi</label>
                            <textarea class="form-control @error('description') is-invalid @enderror" 
                                      id="description" name="description" rows="4" 
                                      placeholder="Deskripsi singkat tentang keahlian dan pengalaman...">{{ old('description', $team->description) }}</textarea>
                            @error('description')
                            <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Photo Upload -->
                        <div class="form-group">
                            <label for="photo">Foto</label>
                            
                            @if($team->photo)
                                <div class="mb-2">
                                    <img src="{{ \App\Support\Media::url($team->photo) }}" 
                                         alt="{{ $team->name }}" 
                                         class="img-thumbnail"
                                         style="max-width: 200px;">
                                    <p class="text-muted small mt-1">Foto saat ini</p>
                                </div>
                            @endif
                            
                            <div class="custom-file">
                                <input type="file" class="custom-file-input @error('photo') is-invalid @enderror" 
                                       id="photo" name="photo" accept="image/*">
                                <label class="custom-file-label" for="photo">Pilih foto baru...</label>
                            </div>
                            <small class="form-text text-muted">Format: JPG, PNG, GIF. Maksimal 2MB. Kosongkan jika tidak ingin mengubah foto.</small>
                            @error('photo')
                            <span class="invalid-feedback d-block">{{ $message }}</span>
                            @enderror
                            <div id="photoPreview" class="mt-2"></div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <!-- Settings -->
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Pengaturan</h3>
                    </div>
                    <div class="card-body">
                        <!-- Display Order -->
                        <div class="form-group">
                            <label for="display_order">Urutan Tampilan</label>
                            <input type="number" class="form-control @error('display_order') is-invalid @enderror" 
                                   id="display_order" name="display_order" value="{{ old('display_order', $team->display_order) }}" 
                                   min="0">
                            @error('display_order')
                            <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                            <small class="form-text text-muted">Semakin kecil angka, semakin awal ditampilkan</small>
                        </div>

                        <!-- Is Active -->
                        <div class="form-group">
                            <div class="custom-control custom-switch">
                                <input type="checkbox" class="custom-control-input" 
                                       id="is_active" name="is_active" value="1" 
                                       {{ old('is_active', $team->is_active) ? 'checked' : '' }}>
                                <label class="custom-control-label" for="is_active">
                                    <strong>Status Aktif</strong>
                                </label>
                            </div>
                            <small class="form-text text-muted">Aktifkan untuk menampilkan di landing page</small>
                        </div>
                    </div>
                    <div class="card-footer">
                        <button type="submit" class="btn btn-theme-primary btn-block">
                            <i class="fas fa-save"></i> Update
                        </button>
                        <a href="{{ route('management.marketing.team.index') }}" class="btn btn-theme-outline btn-block">
                            <i class="fas fa-times"></i> Batal
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </form>
@stop

@section('js')
<script>
    const dayOptions = ['Senin','Selasa','Rabu','Kamis','Jumat','Sabtu','Minggu'];
    const scheduleRows = document.getElementById('scheduleRows');
    const addScheduleRowButton = document.getElementById('addScheduleRow');

    function buildScheduleRow(index, schedule = {}) {
        const options = dayOptions.map(day => {
            const selected = (schedule.day || '') === day ? 'selected' : '';
            return `<option value="${day}" ${selected}>${day}</option>`;
        }).join('');

        const row = document.createElement('div');
        row.className = 'schedule-row border rounded p-3 mb-3';
        row.innerHTML = `
            <div class="form-row">
                <div class="form-group col-md-4 mb-0">
                    <label>Hari</label>
                    <select class="form-control" name="schedule[${index}][day]">
                        <option value="">Pilih hari</option>
                        ${options}
                    </select>
                </div>
                <div class="form-group col-md-3 mb-0">
                    <label>Mulai</label>
                    <input type="time" class="form-control" name="schedule[${index}][start]" value="${schedule.start || ''}">
                </div>
                <div class="form-group col-md-3 mb-0">
                    <label>Selesai</label>
                    <input type="time" class="form-control" name="schedule[${index}][end]" value="${schedule.end || ''}">
                </div>
                <div class="form-group col-md-2 mb-0 d-flex align-items-end">
                    <button type="button" class="btn btn-flat btn-flat-danger btn-block remove-schedule-row">Hapus</button>
                </div>
            </div>
        `;

        return row;
    }

    function refreshScheduleRowNames() {
        const rows = scheduleRows.querySelectorAll('.schedule-row');
        rows.forEach((row, index) => {
            row.querySelectorAll('select, input').forEach((field) => {
                field.name = field.name.replace(/schedule\[\d+\]/, `schedule[${index}]`);
            });
        });
    }

    if (addScheduleRowButton) {
        addScheduleRowButton.addEventListener('click', function () {
            const index = scheduleRows.querySelectorAll('.schedule-row').length;
            scheduleRows.appendChild(buildScheduleRow(index));
            refreshScheduleRowNames();
        });
    }

    scheduleRows.addEventListener('click', function (event) {
        if (event.target.classList.contains('remove-schedule-row')) {
            event.target.closest('.schedule-row').remove();

            if (!scheduleRows.querySelector('.schedule-row')) {
                scheduleRows.appendChild(buildScheduleRow(0));
            }

            refreshScheduleRowNames();
        }
    });

    // Preview foto sebelum upload
    document.getElementById('photo').addEventListener('change', function(e) {
        const file = e.target.files[0];
        const preview = document.getElementById('photoPreview');
        
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                preview.innerHTML = `
                    <p class="text-muted small">Preview foto baru:</p>
                    <img src="${e.target.result}" class="img-thumbnail" style="max-width: 200px;">
                `;
            };
            reader.readAsDataURL(file);
            
            // Update label
            const fileName = file.name;
            document.querySelector('.custom-file-label').textContent = fileName;
        } else {
            preview.innerHTML = '';
            document.querySelector('.custom-file-label').textContent = 'Pilih foto baru...';
        }
    });
</script>
@stop
