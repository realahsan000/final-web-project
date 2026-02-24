{{-- Partial: Search Pagination --}}
@if ($patients->hasPages())
    <div class="pagination-wrapper" style="margin-top:16px">
        {{ $patients->links() }}
    </div>
@endif
