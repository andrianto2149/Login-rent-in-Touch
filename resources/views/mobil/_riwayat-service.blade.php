{{--
    Riwayat service satu mobil.
    Variabel yang dibutuhkan: $mobil, $service, $prefix ('mitra' / 'admin'), $kelola (true = tampil tombol tambah, ubah, hapus)
--}}
@php
    $F = \App\Support\Format::class;
    $totalService = $service->sum('biaya');
@endphp

<div class="page-head">
    <div>
        <h2 class="section-title" style="margin-top:0">Riwayat service</h2>
        <p>{{ $service->count() }} catatan · total biaya {{ $F::rupiah($totalService) }}</p>
    </div>
    @if ($kelola)
        <a class="btn btn-inline" href="{{ route($prefix . '.mobil.service.create', $mobil->id_mobil) }}">+ Tambah service</a>
    @endif
</div>

<div class="table-wrap">
    <table class="tbl">
        <thead>
            <tr>
                <th>Tanggal</th><th>Jenis service</th><th>Bengkel</th><th class="num">Kilometer</th><th class="num">Biaya</th>
                @if ($kelola)<th>Aksi</th>@endif
            </tr>
        </thead>
        <tbody>
            @forelse ($service as $s)
                <tr>
                    <td>{{ $F::tanggal($s->tanggal_service) }}</td>
                    <td>
                        <strong>{{ $s->jenis_service }}</strong>
                        @if ($s->deskripsi)<span class="sub">{{ $s->deskripsi }}</span>@endif
                    </td>
                    <td>{{ $s->bengkel ?: '-' }}</td>
                    <td class="num">{{ $s->kilometer !== null ? number_format($s->kilometer, 0, ',', '.') . ' km' : '-' }}</td>
                    <td class="num">{{ $F::rupiah($s->biaya) }}</td>
                    @if ($kelola)
                        <td>
                            <div class="actions">
                                <a class="btn btn-line btn-sm" href="{{ route($prefix . '.mobil.service.edit', [$mobil->id_mobil, $s->id_service]) }}">Ubah</a>
                                <form method="POST" action="{{ route($prefix . '.mobil.service.destroy', [$mobil->id_mobil, $s->id_service]) }}"
                                      onsubmit="return confirm('Hapus catatan service ini? Data yang dihapus tidak bisa dikembalikan.')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                </form>
                            </div>
                        </td>
                    @endif
                </tr>
            @empty
                <tr><td colspan="{{ $kelola ? 6 : 5 }}" class="empty-row">Belum ada riwayat service untuk mobil ini.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
