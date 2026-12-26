@php $kelas = $kelas ?? 'ph'; @endphp
@if ($m->foto_url)
    <div class="{{ $kelas }} ada-foto" style="background-image:url('{{ $m->foto_url }}')" role="img" aria-label="{{ $m->nama_menu }}"></div>
@else
    <div class="{{ $kelas }}"></div>
@endif
