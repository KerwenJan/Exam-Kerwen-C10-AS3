<div class="col">
    <a href="{{ route('places.show', $place->id) }}" class="text-decoration-none text-dark">
        <div class="border border-1 p-3 rounded-2 h-100 d-flex flex-column">
            <div class="position-relative">
                <!-- img/image1.png -->
                <img src="{{ asset('img/nature2.jpg') }}" class="img-fluid rounded-2" alt="">
                <div class="position-absolute top-0 end-0">
                    <span class="btn btn-sm btn-dark">{{ $place->category->name }}</span>
                </div>
            </div>

            <div class="h5 mb-auto mt-2">
                {{ $place->name }}
            </div>
        </div>
    </a>
</div>