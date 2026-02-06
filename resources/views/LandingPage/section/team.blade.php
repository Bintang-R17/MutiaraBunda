{{-- resources/views/sections/doctors.blade.php --}}
<section id="dokter" class="py-5">
    <div class="container py-5">
        <h2 class="text-center section-title">Tim Kesehatan Profesional</h2>
        <div class="row g-4">
            @php
            $doctors = [
                [
                    'photo' => 'dokter/1.jpg',
                    'name' => 'Erni Puji Estri',
                    'speciality' => 'Bidan',
                    'experience' => '10+',
                    'description' => 'Spesialis dalam penanganan penyakit umum dengan pengalaman lebih dari 10 tahun.',
                    'schedule' => 'Senin - Sabtu',
                    'education' => 'S1 Kebidanan'
                ],
                [
                    'photo' => 'dokter/2.jpg',
                    'name' => 'dr. Sarah Wijaya',
                    'speciality' => 'Spesialis Anak',
                    'experience' => '15+',
                    'description' => 'Berpengalaman menangani kesehatan dan tumbuh kembang anak sejak 2010.',
                    'schedule' => 'Selasa, Kamis, Sabtu',
                    'education' => 'Sp.A'
                ],
                [
                    'photo' => 'dokter/3.jpg',
                    'name' => 'drg. Budi Santoso',
                    'speciality' => 'Dokter Gigi',
                    'experience' => '12+',
                    'description' => 'Ahli dalam perawatan gigi estetik dan penanganan masalah gigi kompleks.',
                    'schedule' => 'Senin - Jumat',
                    'education' => 'drg.'
                ],
                [
                    'photo' => 'dokter/4.jpg',
                    'name' => 'dr. Dian Pertiwi',
                    'speciality' => 'Spesialis Kandungan',
                    'experience' => '8+',
                    'description' => 'Berpengalaman dalam menangani kehamilan berisiko tinggi dan kesehatan reproduksi.',
                    'schedule' => 'Senin, Rabu, Jumat',
                    'education' => 'Sp.OG'
                ]
            ];
            @endphp

            @foreach($doctors as $doctor)
            <div class="col-lg-3 col-md-6">
                <div class="card h-100 text-center doctor-card">
                    <div class="doctor-image-wrapper">
                        <img src="{{ asset('assets/images/' . $doctor['photo']) }}" 
                             class="card-img-top doctor-img" 
                             alt="{{ $doctor['name'] }}"
                             loading="lazy">
                        <div class="doctor-overlay">
                            <div class="doctor-info">
                                <p><i class="bi bi-calendar-week"></i> {{ $doctor['schedule'] }}</p>
                                <p><i class="bi bi-mortarboard"></i> {{ $doctor['education'] }}</p>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <h5 class="card-title">{{ $doctor['name'] }}</h5>
                        <p class="text-primary fw-bold">{{ $doctor['speciality'] }}</p>
                        <div class="experience-badge mb-2">
                            <span class="badge bg-custom-tosca">{{ $doctor['experience'] }} Tahun Pengalaman</span>
                        </div>
                        <p class="card-text">{{ $doctor['description'] }}</p>
                        
                        <!-- Doctor Actions -->
                        <div class="doctor-actions mt-3">
                            <button class="btn btn-custom-outline-secondary btn-sm me-2" 
                                    data-bs-toggle="modal" 
                                    data-bs-target="#doctorModal{{ $loop->index }}">
                                <i class="bi bi-info-circle me-1"></i>Detail
                            </button>
                            {{-- <a href="{{ route('appointment.create', ['doctor_id' => $loop->index + 1]) }}" 
                               class="btn btn-custom-secondary btn-sm">
                                <i class="bi bi-calendar-plus me-1"></i>Buat Janji
                            </a> --}}
                        </div>
                    </div>
                </div>
            </div>

            <!-- Doctor Detail Modal -->
            <div class="modal fade" id="doctorModal{{ $loop->index }}" tabindex="-1">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">{{ $doctor['name'] }}</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <div class="text-center mb-3">
                                <img src="{{ asset('assets/images/' . $doctor['photo']) }}" 
                                     class="rounded-circle mb-3" 
                                     width="100" height="100" 
                                     style="object-fit: cover;"
                                     alt="{{ $doctor['name'] }}">
                                <h5>{{ $doctor['name'] }}</h5>
                                <p class="text-primary">{{ $doctor['speciality'] }}</p>
                            </div>
                            
                            <div class="doctor-details">
                                <div class="row mb-3">
                                    <div class="col-6">
                                        <strong>Pendidikan:</strong><br>
                                        {{ $doctor['education'] }}
                                    </div>
                                    <div class="col-6">
                                        <strong>Pengalaman:</strong><br>
                                        {{ $doctor['experience'] }} Tahun
                                    </div>
                                </div>
                                
                                <div class="mb-3">
                                    <strong>Jadwal Praktik:</strong><br>
                                    {{ $doctor['schedule'] }}<br>
                                    <small class="text-muted">08:00 - 16:00 WIB</small>
                                </div>
                                
                                <div class="mb-3">
                                    <strong>Deskripsi:</strong><br>
                                    {{ $doctor['description'] }}
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                            {{-- <a href="{{ route('appointment.create', ['doctor_id' => $loop->index + 1]) }}" 
                               class="btn btn-custom-secondary">
                                <i class="bi bi-calendar-plus me-1"></i>Buat Janji Temu
                            </a> --}}
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        
        <!-- Call to Action -->
        <div class="text-center mt-5">
            <div class="bg-light p-4 rounded-4">
                <h4 class="mb-3">Butuh Konsultasi Medis?</h4>
                <p class="mb-4">Tim dokter profesional kami siap memberikan pelayanan terbaik untuk kesehatan Anda dan keluarga.</p>
                <div class="d-flex flex-wrap gap-2 justify-content-center">
                    {{-- <a href="{{ route('appointment.create') }}" class="btn btn-custom-secondary btn-lg px-4">
                        <i class="bi bi-calendar-plus me-2"></i>Buat Janji Temu
                    </a> --}}
                    <a href="tel:{{ config('app.clinic_phone') }}" class="btn btn-custom-outline-secondary btn-lg px-4">
                        <i class="bi bi-telephone me-2"></i>Hubungi Sekarang
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>