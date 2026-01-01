{{-- resources/views/components/modal-image-multi.blade.php --}}
@props([
    'images' => [], // Array of image URLs
    'title' => 'Preview Semua Gambar',
    'modalId' => null,
    'triggerClass' => 'btn btn-outline-primary',
    'triggerText' => '<i class="fas fa-eye me-1"></i> Lihat Preview',
])

@php
    $modalId = $modalId ?? 'galleryModal-' . uniqid();
@endphp

@if(count($images) > 0)
    <!-- Trigger -->
    <button type="button" 
            class="{{ $triggerClass }}" 
            data-bs-toggle="modal" 
            data-bs-target="#{{ $modalId }}">
        {!! $triggerText !!}
    </button>

    <!-- Modal -->
    <div class="modal fade" 
         id="{{ $modalId }}" 
         tabindex="-1" 
         aria-labelledby="{{ $modalId }}Label" 
         aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="{{ $modalId }}Label">{{ $title }}</h5>
                    <button type="button" 
                            class="btn-close" 
                            data-bs-dismiss="modal" 
                            aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div id="carousel-{{ $modalId }}" class="carousel slide" data-bs-ride="carousel">
                        <div class="carousel-indicators">
                            @foreach($images as $key => $image)
                                <button type="button" 
                                        data-bs-target="#carousel-{{ $modalId }}" 
                                        data-bs-slide-to="{{ $key }}" 
                                        class="{{ $key === 0 ? 'active' : '' }}"
                                        aria-current="{{ $key === 0 ? 'true' : 'false' }}"
                                        aria-label="Slide {{ $key + 1 }}"></button>
                            @endforeach
                        </div>
                        <div class="carousel-inner">
                            @foreach($images as $key => $image)
                                <div class="carousel-item {{ $key === 0 ? 'active' : '' }}">
                                    <img src="{{ $image['url'] ?? $image }}" 
                                         class="d-block w-100 rounded"
                                         style="max-height: 70vh; object-fit: contain;"
                                         alt="{{ $image['alt'] ?? 'Gambar ' . ($key + 1) }}">
                                    @if(isset($image['caption']))
                                        <div class="carousel-caption d-none d-md-block">
                                            <p>{{ $image['caption'] }}</p>
                                        </div>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                        <button class="carousel-control-prev" 
                                type="button" 
                                data-bs-target="#carousel-{{ $modalId }}" 
                                data-bs-slide="prev">
                            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Previous</span>
                        </button>
                        <button class="carousel-control-next" 
                                type="button" 
                                data-bs-target="#carousel-{{ $modalId }}" 
                                data-bs-slide="next">
                            <span class="carousel-control-next-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Next</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endif