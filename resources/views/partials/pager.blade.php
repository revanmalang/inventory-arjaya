@if($p->hasPages())
<nav class="pager" aria-label="Halaman">
  @if($p->onFirstPage())<span class="btn btn-quiet" aria-disabled="true">Sebelumnya</span>@else<a class="btn btn-quiet" href="{{ $p->previousPageUrl() }}">Sebelumnya</a>@endif
  <span>Halaman {{ $p->currentPage() }}</span>
  @if($p->hasMorePages())<a class="btn btn-quiet" href="{{ $p->nextPageUrl() }}">Berikutnya</a>@else<span class="btn btn-quiet" aria-disabled="true">Berikutnya</span>@endif
</nav>
@endif
