<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý điểm sinh viên</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container py-5">
        <div class="text-center mb-5">
            <h1 class="display-5 fw-bold text-primary">QUẢN LÝ ĐIỂM SINH VIÊN</h1>
            <p class="text-muted">Hệ thống hiển thị kết quả học tập</p>
        </div>

        @foreach($sinhviens as $sv)
        <div class="card shadow-sm mb-4 border-0">
            <div class="card-header bg-primary text-white py-3">
                <h5 class="mb-0">
                    Sinh viên: <strong>{{ $sv->name }}</strong> 
                    <span class="badge bg-light text-primary ms-2">MSV: {{ $sv->student_code }}</span>
                </h5>
            </div>
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">Môn học</th>
                            <th class="text-center">Điểm số</th>
                            <th class="text-center">Trạng thái</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($sv->diems as $diem)
                        <tr>
                            <td class="ps-4 fw-semibold">{{ $diem->subject_name }}</td>
                            <td class="text-center">
                                <span class="fs-5 fw-bold {{ $diem->score >= 5 ? 'text-success' : 'text-danger' }}">
                                    {{ $diem->score }}
                                </span>
                            </td>
                            <td class="text-center">
                                @if($diem->score >= 4)
                                    <span class="badge rounded-pill bg-success">Đạt môn</span>
                                @else
                                    <span class="badge rounded-pill bg-danger">Học lại</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="3" class="text-center py-4 text-muted italic">Chưa có dữ liệu điểm cho sinh viên này.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @endforeach
    </div>
</body>
</html>