<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>

    <body>
      <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            background-color: #f4f4f4;
        }

        .header {
            background-color: #2c3e50;
            color: white;
            padding: =10px 20px;
            text-align: center;
        }

        .dashboard {
            max-width: 800px;
            margin: 30px auto;
            padding: 20px;
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }

        .dashboard h2 {
            color: #333;
        }

        .user-info {
            font-size: 18px;
            margin-top: 10px;
            color: #555;
        }
        .card h3{
            margin-top: 0;
        }

        .card a{
            color: #3498db;
            text-decoration: none;
            font-weight: bold;
        }

        .card a:hover{
            text-decoration: underline;
        }

        .footer {
            text-align: center;
            padding: 15px;
            background-color: #ecf0f1;
            color: #7f8c8d;
            position: fixed;
            bottom: 0;
            width: 100%;
        }
        button{
            background-color: #531313ff;
        }

         .cards-container{
            display: flex;
            gap: 20px;
            max-width: 840px;
            margin: 30px auto;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }

        .card{
            flex: 1;
            background-color: #ffff;
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        }
    </style>
</head>
<body>

    <div class="header" style="background-color: #2c3e50; text-align: center;">
      <h1>Selamat datang di Dashboard</h1>
    <div>
    <div class="dashboard">
        <h2>Informasi Pengguna</h2>
        <div class="user-info">
            Nama Pengguna: <strong>{{$user['nama'] }}</strong>
    </div>
    <button class="btn">Sign out</button>
     <a href="{{ route('logout') }}" class="sign-out">Sign Out</a>
    </div>

    <div class="cards-container">
        <div class="card">
            <h3>Tabel barang</h3>
            <hr>
            <p>Data lengkap tabel barang</p>
            <a href="/tabel">Lihat tabel</a>
        </div>
        <div class="card">
            <h3>Kelola data</h3>
            <hr>
            <p>Menegelola data barang</p>
            <a href="/tambah data">Buka pengaturannya</a>
        </div>



    <div class="footer">
        &copy; 2025 Dashboard dibuat oleh <code>Nama Yuser</code>. Hak cipta dilindungi.
    </div>
</body>
</html>