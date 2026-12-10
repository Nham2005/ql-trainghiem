{{-- Phân trang dùng chung. Cách dùng: @include('quanly.partials.phan-trang', ['dsTrang' => $huongDanViens, 'donVi' => 'hướng dẫn viên']) --}}
<div class="pager">
    <span>
        @if ($dsTrang->total() > 0)
            Hiển thị {{ $dsTrang->firstItem() }}–{{ $dsTrang->lastItem() }} trên {{ $dsTrang->total() }} {{ $donVi }}
        @else
            Không có {{ $donVi }} nào
        @endif
    </span>

    @if ($dsTrang->hasPages())
        <nav class="pager-links" aria-label="Phân trang">
            @if ($dsTrang->onFirstPage())
                <span class="is-disabled">@include('quanly.partials.icon', ['ten' => 'quay-lai'])</span>
            @else
                <a href="{{ $dsTrang->previousPageUrl() }}" aria-label="Trang trước">@include('quanly.partials.icon', ['ten' => 'quay-lai'])</a>
            @endif

            @foreach ($dsTrang->getUrlRange(1, $dsTrang->lastPage()) as $soTrang => $url)
                @if ($soTrang === $dsTrang->currentPage())
                    <span class="is-active">{{ $soTrang }}</span>
                @else
                    <a href="{{ $url }}">{{ $soTrang }}</a>
                @endif
            @endforeach

            @if ($dsTrang->hasMorePages())
                <a href="{{ $dsTrang->nextPageUrl() }}" aria-label="Trang sau">@include('quanly.partials.icon', ['ten' => 'tiep'])</a>
            @else
                <span class="is-disabled">@include('quanly.partials.icon', ['ten' => 'tiep'])</span>
            @endif
        </nav>
    @endif
</div>
