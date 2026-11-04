@extends('layouts.app')
@section('title', 'Quản lý chủ đề seminar')
@section('content')
<div class="container py-4" style="max-width:960px">
  {{-- Breadcrumb --}}
  <nav class="mb-3">
    <a href="{{ route('admin.seminars.index') }}" class="text-decoration-none" style="font-size:.85rem;color:var(--text-secondary)">
      <i class="bi bi-arrow-left me-1"></i> Quay lại danh sách seminar
    </a>
  </nav>

  {{-- Header --}}
  <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-2">
    <div>
      <h3 style="font-weight:800;letter-spacing:-.02em;margin-bottom:.2rem">Chủ đề & Lĩnh vực Seminar</h3>
      <p style="color:var(--text-secondary);font-size:.875rem;margin:0">Phân loại seminar giúp sinh viên và người tham dự dễ dàng tìm kiếm theo chuyên ngành</p>
    </div>
  </div>

  <div class="row g-4">
    {{-- Form thêm chủ đề mới --}}
    <div class="col-md-5">
      <div class="panel">
        <h5 style="font-weight:700;font-size:1rem;margin-bottom:1rem">
          <i class="bi bi-plus-circle text-primary me-1"></i>Thêm chủ đề mới
        </h5>
        <form method="post" action="{{ route('admin.categories.store') }}">
          @csrf
          <div class="mb-3">
            <label class="form-label" style="font-size:.8rem;font-weight:600">Tên chủ đề <span class="text-danger">*</span></label>
            <input type="text" name="name" required value="{{ old('name') }}" placeholder="Ví dụ: Điện toán đám mây, Blockchain..." class="form-control @error('name') is-invalid @enderror" style="border-color:var(--border)">
            @error('name')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>
          <button type="submit" class="btn-primary-custom w-100" style="padding:.55rem 1rem">
            <i class="bi bi-check2 me-1"></i>Tạo chủ đề
          </button>
        </form>
      </div>
    </div>

    {{-- Danh sách các chủ đề hiện có --}}
    <div class="col-md-7">
      <div class="panel p-0" style="overflow:hidden">
        <div class="p-3" style="background:var(--paper);border-bottom:1px solid var(--border)">
          <h5 style="font-weight:700;font-size:1rem;margin:0">
            <i class="bi bi-tags text-primary me-1"></i>Danh sách chủ đề ({{ $categories->count() }})
          </h5>
        </div>

        <div class="table-responsive">
          <table class="table table-custom mb-0">
            <thead>
              <tr>
                <th style="width:45px" class="text-center">STT</th>
                <th>Tên chủ đề</th>
                <th style="width:110px" class="text-center">Số seminar</th>
                <th style="width:130px" class="text-end">Hành động</th>
              </tr>
            </thead>
            <tbody>
              @forelse($categories as $index => $cat)
                <tr>
                  <td class="text-center text-muted fw-semibold" style="font-size:.8rem">{{ $index + 1 }}</td>
                  <td>
                    {{-- Form inline to rename category --}}
                    <form method="post" action="{{ route('admin.categories.update', $cat) }}" class="d-flex align-items-center gap-1" id="edit-form-{{ $cat->id }}">
                      @csrf @method('PUT')
                      <input type="text" name="name" value="{{ $cat->name }}" required class="form-control form-control-sm" style="border-color:var(--border);font-weight:600">
                      <button type="submit" class="btn btn-sm btn-outline-primary" title="Lưu đổi tên" style="border-radius:6px;padding:.25rem .5rem">
                        <i class="bi bi-check-lg"></i>
                      </button>
                    </form>
                  </td>
                  <td class="text-center">
                    <span class="badge" style="background:rgba(99,102,241,.12);color:var(--primary);font-size:.78rem;padding:.25rem .6rem">
                      {{ $cat->seminars_count }} bài
                    </span>
                  </td>
                  <td class="text-end">
                    <form method="post" action="{{ route('admin.categories.destroy', $cat) }}" onsubmit="return confirm('Xóa chủ đề \'{{ addslashes($cat->name) }}\'? Các seminar thuộc chủ đề này sẽ chuyển về Chưa phân loại.')">
                      @csrf @method('DELETE')
                      <button type="submit" class="btn btn-sm btn-outline-danger" style="border-radius:6px;font-size:.78rem;padding:.25rem .55rem" title="Xóa chủ đề">
                        <i class="bi bi-trash3 me-1"></i>Xóa
                      </button>
                    </form>
                  </td>
                </tr>
              @empty
                <tr>
                  <td colspan="4" class="text-center py-4 text-muted">
                    Chưa có chủ đề nào. Hãy thêm chủ đề đầu tiên ở biểu mẫu bên cạnh.
                  </td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
