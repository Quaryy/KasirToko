<tr>
    <td colspan="{{ $colspan ?? 1 }}" class="text-center text-muted py-3">
        @if (!empty($search))
            Data dengan kata kunci "<strong>{{ $search }}</strong>" tidak ditemukan.
        @else
            Belum ada data.
        @endif
    </td>
</tr>