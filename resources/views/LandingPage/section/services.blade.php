{{-- resources/views/sections/services.blade.php --}}
<section id="layanan" class="py-5">
    <div class="container py-5">
        <div class="row">
            <div class="col-lg-8 mx-auto text-center mb-5">
                <h2 class="mb-3">Layanan Kami</h2>
                <p class="text-muted">
                    Kami menyediakan berbagai layanan kesehatan yang komprehensif untuk memenuhi kebutuhan Anda dan keluarga
                </p>
            </div>
        </div>

        @if($services && $services->count() > 0)
        <div class="row g-4">
            @foreach($services as $service)
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 border-0 shadow-sm hover-card">
                    <div class="card-body text-center p-4">
                        <div class="service-icon mb-3">
                            <i class="{{ $service->icon }}" style="font-size: 3rem; color: #007bff;"></i>
                        </div>
                        <h5 class="card-title mb-3">{{ $service->title }}</h5>
                        <p class="card-text text-muted">{{ $service->description }}</p>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        @else
        <div class="text-center">
            <p>Data layanan belum tersedia. Silakan tambahkan melalui panel admin.</p>
        </div>
        @endif
    </div>
</section>

<style>
.hover-card {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.hover-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 30px rgba(0,0,0,0.1) !important;
}

.service-icon {
    width: 80px;
    height: 80px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    background: #f8f9fa;
    border-radius: 50%;
}
</style>