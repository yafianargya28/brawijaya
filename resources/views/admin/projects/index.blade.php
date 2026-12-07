@extends('admin.template')

@section('title', 'Kelola Projects')

@section('content')

<div class="container-fluid px-0">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h4 class="fw-bold mb-1">Kelola Projects</h4>
            <p class="text-muted mb-0">
                Mengelola seluruh informasi project Brawijaya Hospital.
            </p>
        </div>

        <div class="d-flex gap-2">
            <a href="{{ route('admin.projects.pdf') }}"
                class="btn btn-outline-danger" target="_blank">
                <i class="bi bi-file-earmark-pdf me-1"></i>
                Export PDF
            </a>

            <a href="{{ route('admin.projects.create') }}"
                class="btn text-white"
                style="background: #7028a5;">
                <i class="bi bi-plus-circle me-1"></i>
                Tambah Project
            </a>
        </div>
    </div>
    <div class="card border-0 shadow-sm">

        <div class="card-body p-4">

            <div class="d-flex align-items-center mb-4">
                <div class="rounded-3 p-3 me-3"
                    style="background: #f1e5fa; color: #7028a5;">
                    <i class="bi bi-folder-fill fs-4"></i>
                </div>

                <div>
                    <h5 class="fw-bold mb-1">Data Projects</h5>
                    <small class="text-muted">
                        Daftar project yang tersedia di website.
                    </small>
                </div>
            </div>

            <div class="table-responsive">

                <table class="table table-hover align-middle w-100"
                    id="tb_project">

                    <thead style="background: #f5eff9;">
                        <tr>
                            <th class="text-center">No</th>
                            <th>Gambar</th>
                            <th>Judul Project</th>
                            <th>Deskripsi</th>
                            <th>Teknologi</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($projects as $index => $project)
                            <tr>

                                <td class="text-center">
                                    {{ $index + 1 }}
                                </td>

                                <td>
                                    @if ($project->image)
                                        <img src="{{ asset('images/' . $project->image) }}"
                                            alt="{{ $project->title }}"
                                            class="rounded-3 shadow-sm"
                                            style="width: 85px; height: 60px; object-fit: cover;">
                                    @else
                                        <span class="text-muted small">
                                            Tidak ada gambar
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    <span class="fw-semibold">
                                        {{ $project->title }}
                                    </span>
                                </td>

                                <td style="min-width: 180px; max-width: 250px;">
                                    <span class="text-muted">
                                        {{ $project->description }}
                                    </span>
                                </td>

                                <td>
                                    {{ $project->teknologi }}
                                </td>
                                <td class="text-center">
                                    <div class="d-flex justify-content-center gap-2">

                                        <a href="{{ route('admin.projects.edit', $project->id) }}"
                                            class="btn btn-sm btn-warning"
                                            title="Edit">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>

                                        <form action="{{ route('admin.projects.destroy', $project->id) }}"
                                            method="POST"
                                            onsubmit="return confirm('Apakah Anda yakin ingin menghapus project ini?')">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                class="btn btn-sm btn-danger"
                                                title="Hapus">
                                                <i class="bi bi-trash"></i>
                                            </button>

                                        </form>

                                    </div>
                                </td>

                            </tr>
                        @endforeach
                    </tbody>

                </table>

            </div>

        </div>
    </div>

</div>

@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        $('#tb_project').DataTable({
            responsive: true,
            autoWidth: false,
            pageLength: 10,
            language: {
                search: "Cari:",
                lengthMenu: "Tampilkan _MENU_ data",
                info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
                infoEmpty: "Tidak ada data",
                zeroRecords: "Data tidak ditemukan",
                emptyTable: "Belum ada data project",
                paginate: {
                    first: "Pertama",
                    last: "Terakhir",
                    next: "Selanjutnya",
                    previous: "Sebelumnya"
                }
            }
        });
    });
</script>
@endpush
