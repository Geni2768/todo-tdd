<!DOCTYPE html>
<html>
<head>

    <title>To-Do List</title>

    <style>

        body{
            font-family: Arial;
            width: 700px;
            margin: auto;
            padding: 20px;
        }

        input, textarea{
            width: 100%;
            padding: 10px;
            margin-bottom: 10px;
        }

        button{
            padding: 10px 20px;
        }

        .card{
            border:1px solid #ccc;
            padding:15px;
            margin-top:10px;
        }

        .selesai{
            background:#d4edda;
        }

        table{
            margin-top:20px;
            border-collapse: collapse;
        }

    </style>

</head>
<body>

<h1>To-Do List Laravel</h1>

<form action="/tugas" method="POST">

    @csrf

    <input type="text"
           name="judul"
           placeholder="Judul tugas"
           required>

    <textarea name="deskripsi"
              placeholder="Deskripsi tugas"></textarea>

    <input type="date"
           name="deadline"
           required>

    <button type="submit">
        Tambah Tugas
    </button>

</form>

<hr>

<h2>Filter Tugas Selesai</h2>

<form method="GET" action="/">

    <label>Tanggal Awal</label>

    <input type="date"
           name="tanggal_awal">

    <label>Tanggal Akhir</label>

    <input type="date"
           name="tanggal_akhir">

    <button type="submit">
        Filter
    </button>

</form>

@if(count($selesai) > 0)

<h3>Hasil Filter</h3>

@foreach($selesai as $item)

<div class="card selesai">

    <h3>{{ $item->judul }}</h3>

    <p>{{ $item->deskripsi }}</p>

    <small>
        Selesai:
        {{ $item->selesai_pada }}
    </small>

</div>

@endforeach

@endif

<hr>

<h2>Daftar Tugas</h2>

@foreach($tugas as $item)

<div class="card {{ $item->selesai ? 'selesai' : '' }}">

@if(!$item->selesai)

<form action="/tugas/{{ $item->id }}"
      method="POST">

    @csrf
    @method('PUT')

    <input type="text"
           name="judul"
           value="{{ $item->judul }}"
           required>

    <textarea name="deskripsi">{{ $item->deskripsi }}</textarea>

    <input type="date"
           name="deadline"
           value="{{ $item->deadline }}"
           required>

    <button type="submit">
        Update
    </button>

</form>

<form action="/tugas/{{ $item->id }}/selesai"
      method="POST"
      style="margin-top:10px;">

    @csrf
    @method('PUT')

    <button type="submit">
        Selesaikan
    </button>

</form>

<form action="/tugas/{{ $item->id }}"
      method="POST"
      style="margin-top:10px;">

    @csrf
    @method('DELETE')

    <button type="submit">
        Hapus
    </button>

</form>

@else

<h3>{{ $item->judul }}</h3>

<p>{{ $item->deskripsi }}</p>

<small>
    Deadline:
    {{ $item->deadline }}
</small>

<p><b>Tugas selesai</b></p>

@endif

</div>

@endforeach

<hr>

<h2>Laporan Deadline Tugas</h2>

<table border="1"
       cellpadding="10"
       width="100%">

<tr>

    <th>Tanggal Deadline</th>

    <th>Jumlah Tugas</th>

</tr>

@foreach($laporan as $item)

<tr>

    <td>{{ $item->deadline }}</td>

    <td>{{ $item->jumlah }}</td>

</tr>

@endforeach

</table>

</body>
</html>
