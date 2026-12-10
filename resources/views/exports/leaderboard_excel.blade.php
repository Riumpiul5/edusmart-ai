<table>
    <thead>
        <tr>
            <th colspan="6" style="font-weight: bold; font-size: 16px; text-align: center;">{{ $title }}</th>
        </tr>
        <tr>
            <th style="background-color: #2563EB; color: white; font-weight: bold; border: 1px solid #000;">Peringkat</th>
            <th style="background-color: #2563EB; color: white; font-weight: bold; border: 1px solid #000;">Nama Siswa</th>
            <th style="background-color: #2563EB; color: white; font-weight: bold; border: 1px solid #000;">NIS</th>
            <th style="background-color: #2563EB; color: white; font-weight: bold; border: 1px solid #000;">Nilai</th>
            <th style="background-color: #2563EB; color: white; font-weight: bold; border: 1px solid #000;">Durasi (detik)</th>
            <th style="background-color: #2563EB; color: white; font-weight: bold; border: 1px solid #000;">Status</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($items as $item)
            <tr>
                <td style="border: 1px solid #000; text-align: center;">{{ $item->rank }}</td>
                <td style="border: 1px solid #000;">{{ $item->student->name }}</td>
                <td style="border: 1px solid #000;">{{ $item->student->nis }}</td>
                <td style="border: 1px solid #000; text-align: right;">{{ number_format($item->score, 2) }}</td>
                <td style="border: 1px solid #000; text-align: center;">{{ $item->duration_seconds }}</td>
                <td style="border: 1px solid #000; text-align: center;">{{ $item->is_passed ? 'Lulus' : 'Belum Lulus' }}</td>
            </tr>
        @endforeach
    </tbody>
</table>