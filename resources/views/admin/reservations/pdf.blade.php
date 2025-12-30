<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    
    <title>الحجوزات</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; }
        table { border-collapse: collapse; width: 100%; margin-top: 20px; }
        th, td { border: 1px solid #000; padding: 8px; text-align: center; }
        th { background-color: #f2f2f2; }
        .header { text-align: center; margin-bottom: 20px; }
        .footer { display: flex; justify-content: space-between; font-size: 12px; margin-top: 30px; }
    </style>
</head>
<body>

<div class="header">
    <h2>المعهد النموذجي بحمام الأنف</h2>
</div>

<table>
    <thead>
        <tr>
            <th>#</th>
            <th>المدرس</th>
            <th>المادة</th>
            <th>القسم</th>
            <th>التاريخ</th>
        </tr>
    </thead>
    <tbody>
        @foreach($reservations as $reservation)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $reservation->user->nom }} {{ $reservation->user->prenom }}</td>
            <td>{{ $reservation->user->matiere->nom }}</td>
            <td>{{ $reservation->classe->nom }}</td>
            <td>{{ $reservation->dateExam->date_exam }}</td>
            
        </tr>
        @endforeach
    </tbody>
</table>

<div class="footer" style="font-size: 0.9rem;">
    <span>تاريخ الطباعة: {{ \Carbon\Carbon::now()->format('d/m/Y') }}</span>
    <span>صفحة {{ '{PAGENO}' }} / {{ '{nb}' }}</span></td> 
</div>


</body>
</html>
