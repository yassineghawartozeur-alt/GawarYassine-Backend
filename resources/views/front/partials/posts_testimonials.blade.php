<div class="blog-section">
    <div class="container">
        <div class="row mb-5">
            <div class="col-md-6">
                <h2 class="section-title">Articles récents</h2>
            </div>
        </div>
        <div class="row">
            @forelse($posts as $post)
                <div class="col-12 col-sm-6 col-md-4 mb-5">
                    <div class="post-entry">
                        <a href="#" class="post-thumbnail">
                            <img src="{{ asset('storage/' . $post->image) }}" alt="{{ $post->title }}" class="img-fluid">
                        </a>
                        <div class="post-content-entry">
                            <h3><a href="#">{{ $post->title }}</a></h3>
                            <p>{{ \Illuminate\Support\Str::limit($post->description, 110) }}</p>
                            <div class="meta">
                                <span>par <strong>{{ $post->author }}</strong></span>
                                <span>le {{ optional($post->created_at)->format('d/m/Y') }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <p class="text-center">Aucun article disponible pour le moment.</p>
            @endforelse
        </div>
    </div>
</div>

<div class="testimonial-section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-12 text-center">
                <h2 class="section-title">Témoignages</h2>
            </div>
        </div>
        <div class="row justify-content-center">
            @forelse($testimonials as $testimonial)
                <div class="col-md-6 mb-4">
                    <div class="testimonial-block text-center">
                        <blockquote class="mb-4">
                            <p>&ldquo;{{ $testimonial->description }}&rdquo;</p>
                        </blockquote>
                        <div class="author-info">
                            <div class="author-pic">
                                <img src="{{ asset('storage/' . $testimonial->image) }}" alt="{{ $testimonial->name }}" class="img-fluid">
                            </div>
                            <h3 class="font-weight-bold">{{ $testimonial->name }}</h3>
                            <span class="position d-block mb-3">{{ $testimonial->job }}</span>
                        </div>
                    </div>
                </div>
            @empty
                <p class="text-center">Aucun témoignage disponible pour le moment.</p>
            @endforelse
        </div>
    </div>
</div>