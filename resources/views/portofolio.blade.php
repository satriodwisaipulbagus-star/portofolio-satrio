<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $profile->full_name }} | Portofolio</title>
    <style>
        :root { --bg:#0f172a; --card:#1e293b; --text:#e2e8f0; --muted:#94a3b8; --accent:#38bdf8; }
        * { box-sizing:border-box; }
        body { margin:0; font-family:system-ui,sans-serif; background:var(--bg); color:var(--text); line-height:1.6; }
        main { max-width:900px; margin:0 auto; padding:2rem 1.25rem 4rem; }
        h1 { margin:0; font-size:2rem; }
        h2 { margin:2.5rem 0 1rem; color:var(--accent); border-bottom:1px solid #334155; padding-bottom:.4rem; }
        .muted { color:var(--muted); }
        .card { background:var(--card); border-radius:10px; padding:1rem 1.25rem; margin-bottom:1rem; }
        .card h3 { margin:0 0 .25rem; }
        .tag { display:inline-block; background:#0b1220; border:1px solid #334155; border-radius:999px; padding:.1rem .7rem; margin:.15rem .2rem .15rem 0; font-size:.85rem; }
        a { color:var(--accent); }
    </style>
</head>
<body>
<main>
    <header>
        <h1>{{ $profile->full_name }}</h1>
        <p class="muted">{{ $profile->headline }} &middot; {{ $profile->location }}</p>
        <p>{{ $profile->bio }}</p>
        <p>
            <a href="mailto:{{ $profile->email }}">{{ $profile->email }}</a>
            @if ($profile->github_url) &middot; <a href="{{ $profile->github_url }}" target="_blank" rel="noopener">GitHub</a> @endif
        </p>
    </header>

    <h2>Keahlian</h2>
    @foreach ($skills as $category => $items)
        <p><strong>{{ $category }}</strong><br>
            @foreach ($items as $skill)
                <span class="tag">{{ $skill->name }} &middot; {{ $skill->level }}</span>
            @endforeach
        </p>
    @endforeach

    <h2>Proyek</h2>
    @foreach ($projects as $project)
        <div class="card">
            <h3>{{ $project->title }} @if ($project->is_featured) &#9733; @endif</h3>
            <p class="muted">{{ $project->summary }}</p>
            @foreach ($project->skills as $skill)
                <span class="tag">{{ $skill->name }}</span>
            @endforeach
            @if ($project->github_url)
                <p><a href="{{ $project->github_url }}" target="_blank" rel="noopener">Lihat di GitHub</a></p>
            @endif
        </div>
    @endforeach

    <h2>Pendidikan &amp; Pengalaman</h2>
    @foreach ($experiences as $exp)
        <div class="card">
            <h3>{{ $exp->title }}</h3>
            <p class="muted">
                {{ $exp->organization }} &middot; {{ $exp->type }} &middot;
                {{ $exp->start_date->format('Y') }} - {{ $exp->is_current ? 'Sekarang' : $exp->end_date->format('Y') }}
            </p>
            <p>{{ $exp->description }}</p>
        </div>
    @endforeach

    <h2>Sertifikat</h2>
    @foreach ($certificates as $cert)
        <div class="card">
            <h3>{{ $cert->title }}</h3>
            <p class="muted">{{ $cert->issuer }} &middot; {{ $cert->issued_date->format('d M Y') }}</p>
        </div>
    @endforeach
</main>
</body>
</html>