<!DOCTYPE html>
<html>
<head>
    <title>Pesan Baru dari Formulir Kontak</title>
    <style>
        /* Gaya dasar untuk membuat email terlihat rapi di sebagian besar klien */
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; border: 1px solid #ddd; border-radius: 5px; }
        h1 { color: #0056b3; }
        ul { list-style: none; padding: 0; }
        li { margin-bottom: 8px; }
        strong { color: #000; }
        .footer { margin-top: 20px; font-size: 0.8em; color: #666; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Pesan Baru dari Formulir Kontak Website Anda</h1>
        <p>Halo Admin,</p>
        <p>Anda menerima pesan baru dari formulir kontak di website Anda dengan detail sebagai berikut:</p>

        <ul>
            <li><strong>Nama Depan:</strong> {{ $firstName }}</li>
            <li><strong>Nama Belakang:</strong> {{ $lastName }}</li>
            <li><strong>Email:</strong> {{ $email }}</li>
        </ul>

        <p><strong>Pesan/Komentar:</strong></p>
        <p style="white-space: pre-wrap;">{{ $comments }}</p> {{-- pre-wrap untuk menjaga format baris baru --}}

        <div class="footer">
            <p>Ini adalah pesan otomatis dari formulir kontak situs web Anda.</p>
        </div>
    </div>
</body>
</html>