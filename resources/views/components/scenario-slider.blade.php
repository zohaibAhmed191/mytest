<div class="aboutus-2-carousel owl-carousel owl-theme my-5">
    @foreach ($scenarios as $scenario)
        <div class="item border2px">
            <a href="{{ route('scenario.detail', $scenario->slug) }}">
                <div class="aboutus_slide_2_card">
                    <img src="{{ asset('storage/' . $scenario->image) }}"
                        alt="{{ $scenario->title ?? 'Scenario Image' }}" />
                    <p class="mt-2">
                        {{ \Illuminate\Support\Str::limit(strip_tags($scenario->description ?? 'No description available'), 150, '...') }}
                    </p>
                    <button class="button1 aboutus_slider_button mt-4 d-block mx-auto">
                        Voir plus
                    </button>
                </div>
            </a>
        </div>
    @endforeach
</div>