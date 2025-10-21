<div class="card">
    <h3>{{ $s['name'] }}</h3>
    <p><Strong>Jurusan:</Strong>{{ $s['major'] }}</p>
    <p><Strong>Umur:</Strong>{{ $s['age'] }} Tahun</p>

    @if ($s['age'] >= 22)
        <p>Status: <span style="color: green">Senior</span></p>
        @else
        <p>Status: <span style="color: blue">Junior</span></p>
        @endif

        <h4>Mata Kuliah:</h4>

        @forelse ($s['courses'] as $course)
            <span class="course">{{ $course }}</span>
        @empty
            <p>Tidak ada matakuliah terdaftar</p>
        @endforelse
</div>