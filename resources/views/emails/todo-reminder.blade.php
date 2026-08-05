<!DOCTYPE html>
<html
<head>
    <meta charset="utf-8">
</head>
<body style=font-family: Arial, sans-serif; background-color: #f4f4f4; margin: 0; padding: 0;">
    <div style="max-width: 600px; margin: 20px auto; background-color: #ffffff; padding: 20px; border-radius: 8px;">
        <h2 style="color: #333333;">Pengingat Kegiatan</h2>
        <p>Hai, ini adalah pengingat untuk kegiatan Anda:</p>

        <div style="background: #f0f4ff; panding: 16px; border-radius: 5px; margin: 16px 0;">
           <strong>{{$todo->title}}</strong><br>
           Prioritas: {{$todo->priority}}<br>
           Deadline: {{$todo->deadline->format('d M Y H:i')}}<br>

        <p>Jangan lupa untuk menyelesaikan kegiatan ini tepat waktu!</p>
        <p>Salam,<br>{{ config('app.name') }}</p>
    </div>
    </body>
</html>

