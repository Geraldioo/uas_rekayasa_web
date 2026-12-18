<div class="ribbon-wrap" aria-hidden="true">
    <div class="ribbon">
        <div class="ribbon-track">
            @for ($ulang = 0; $ulang < 2; $ulang++)
                @foreach (['Seminar', 'Workshop', 'Webinar', 'Talkshow', 'Bootcamp', 'Konferensi', 'Pelatihan', 'Kelas tamu'] as $kata)
                    <span>{{ $kata }}</span><i class="bi bi-star-fill"></i>
                @endforeach
            @endfor
        </div>
    </div>
</div>
