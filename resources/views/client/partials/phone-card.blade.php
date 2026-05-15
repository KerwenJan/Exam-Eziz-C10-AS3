<div class="col">
    <a href="{{ route('phones.show', $phone->id) }}" class="text-decoration-none text-dark">
        <div class="border border-1 p-3 rounded-2 h-100 d-flex flex-column">
            <div class="position-relative">
                <img src="{{ asset('img/17pro.jpg') }}" class="img-fluid rounded-2" alt="">
                <div class="position-absolute top-0 end-0">
                    <span class="btn btn-sm btn-dark">{{ $phone->category->name }}</span>
                </div>
            </div>

            <div class="h5 mb-auto mt-2">
                <span class="small text-success fw-semibold me-1">
                    <i class="bi bi-shop"></i> {{ $phone->electronic->name }}
                </span> {{ $phone->name }}
            </div>

            <div class="d-flex justify-content-between">
                <a href="" class="btn btn-sm btn-success w-100">
                    <i class="bi bi-cart-plus"></i>
                </a>
            </div>
        </div>
    </a>
</div>