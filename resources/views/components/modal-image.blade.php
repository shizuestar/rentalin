@props([
    'imageSrc' => '',
    'imageAlt' => 'Preview Image',
    'triggerClass' => 'btn btn-outline-primary',
    'triggerText' => '<i class="fas fa-eye me-1"></i> Lihat Preview',
    'modalId' => null,
])

@php
    $modalId = $modalId ?? 'imageModal-' . uniqid();
@endphp

<!-- Trigger Button -->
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
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="{{ $modalId }}Label">Preview Gambar</h5>
                <button type="button" 
                        class="btn-close" 
                        data-bs-dismiss="modal" 
                        aria-label="Close"></button>
            </div>
            <div class="modal-body text-center p-0">
                <img src="{{ $imageSrc }}" 
                     alt="{{ $imageAlt }}" 
                     class="img-fluid rounded"
                     style="max-height: 70vh; width: auto; max-width: 100%;">
            </div>
            <div class="modal-footer">
                <a href="{{ $imageSrc }}" 
                   class="btn btn-success"
                   download="mobil-{{ $imageAlt }}-{{ now()->format('YmdHis') }}.jpg">
                    <i class="fas fa-download me-1"></i> Unduh Gambar
                </a>
                <button type="button" 
                        class="btn btn-secondary" 
                        data-bs-dismiss="modal">
                    <i class="fas fa-times me-1"></i> Tutup
                </button>
            </div>
        </div>
    </div>
</div>