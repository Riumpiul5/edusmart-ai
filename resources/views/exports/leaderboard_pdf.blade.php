<!DOCTYPE html>
<html>
<head>
    <title>{{ $title }}</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        .header { text-align: center; margin-bottom: 20px; }
        .header h1 { margin: 0; font-size: 18px; }
        .header p { margin: 5px 0 0; color: #666; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #2563EB; color: white; text-align: center; }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .badge-success { color: green; font-weight: bold; }
        .badge-danger { color: red; font-weight: bold; }
    </style>
</head>
<body>
    <div class="header">
        <h1>{{ $title }}</h1>
        <p>Dicetak pada: {{ now()->format('d F Y H:i') }} WIB</p>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 50px;">Peringkat</th>
                <th>Nama Siswa</th>
                <th>NIS</th>
                <th style="width: 80px;">Nilai</th>
                @if ($type === 'results')
                    <th>Quiz</th>
                @endif
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($items as $item)
                <tr>
                    <td class="text-center">{{ $item->rank }}</td>
                    <td>{{ $item->student->name }}</td>
                    <td>{{ $item->student->nis }}</td>
                    <td class="text-right">{{ number_format($item->score, 2) }}</td>
                    @if ($type === 'results')
                        <td>{{ $item->quiz->title ?? '-' }}</td>
                    @endif
                    <td class="text-center">
                        @if ($item->is_passed)
                            <span class="badge-success">Lulus</span>
                        @else
                            <span class="badge-danger">Belum Lulus</span>
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>