<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Katalog Farmasi - Sistem Informasi Klinik Rawat Jalan</title>

<style>
    body {
        font-family: Arial, sans-serif;
        margin: 35px;
        background-color: #f8ebdd; 
        text-align: center; 
    }
    
    table {
        width: 100%;
        border-collapse: collapse;
        background-color: #a4bfcf; 
    }
    
    th, td {
        padding: 8px 12px;
        text-align: left;
        border: 2px solid #2c1e1e;
    }
    
    th {
        background-color: #d6b3d9; 
    }

    a {
        color: #711e6f; 
        text-decoration: none; 
        font-weight: bold;
    }

    .btn-tambah {
        display: inline-block;
        margin-bottom: 15px;
        padding: 8px 15px;
        background-color: #711e6f;
        color: white;
        border-radius: 4px;
    }

    .user-bar {
        margin-bottom: 20px;
        text-align: right;
        font-weight: bold;
        color: #2c1e1e;
    }
</style>
</head>
<body>

    <header>
        <h1>Selamat Datang di Sistem Informasi Klinik Rawat Jalan</h1>
        <h2>Katalog Farmasi - Master Data Obat</h2>
    </header>

    <main>
        <div class="user-bar">
            @auth
                <span>Halo, <strong>{{ Auth::user()->username }}</strong> ({{ Auth::user()->role }})</span> | 
                <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                    @csrf
                    <button type="submit" style="background: none; border: none; color: #711e6f; font-weight: bold; cursor: pointer; text-decoration: underline; padding: 0; font-size: 16px;">
                        Logout
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}">Login</a>
            @endauth
        </div>

        <h2>Daftar Obat</h2>
    
        <a href="{{ route('tabel_obat.tambah') }}" class="btn btn-primary">+ Tambah Data Obat</a>

        <table border="1">
            <tr>
                <th>No</th>
                <th>Nama Obat</th>
                <th>Kategori</th>
                <th>Sediaan</th>
                <th>Pabrikan</th>
                <th>Aksi</th>
            </tr>
        
            @foreach($obat as $index => $row)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $row->nama_obat }}</td>
                <td>{{ $row->kategori }}</td>
                <td>{{ $row->sediaan }}</td>
                <td>{{ $row->pabrikan }}</td>
                <td>
    @auth
        <a href="{{ route('tabel_obat.edit', $row->id) }}" style="color: #2c1e1e; font-weight: bold; text-decoration: none;">Edit</a>
        
        @if(auth()->user()->role === 'admin')
            | 
            <form action="{{ route('tabel_obat.destroy', $row->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                @csrf
                @method('DELETE')
                <button type="submit" style="background: none; border: none; color: #711e6f; font-weight: bold; cursor: pointer; padding: 0; text-decoration: underline;">Hapus</button>
            </form>
        @endif
    @else
        <span style="color: #555; font-style: italic;">Silakan login</span>
    @endauth
</td>
                </td>
            </tr>
            @endforeach

        </table>
    </main>

    <hr>
    <footer>
        <p>Nabila Isya Putri | 102022500011 | SI4906 | Modul Katalog Farmasi</p>
    </footer>

</body>
</html>