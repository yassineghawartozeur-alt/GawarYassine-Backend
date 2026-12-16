@extends('front.layout.layout')

@section('title', 'Blog')

@section('content')
    <div class="hero">
        <div class="container">
            <div class="row justify-content-between align-items-center">
                <div class="col-lg-5">
                    <div class="intro-excerpt">
                        <h1>Blog</h1>
                        <p class="mb-4">Inspirations, tendances déco et actualités Meubles Tozeur.</p>
                    </div>
                </div>
                <div class="col-lg-7">
                    <div class="hero-img-wrap">
                        <img src="{{ asset('furni/images/couch.png') }}" class="img-fluid" alt="Blog Meubles Tozeur">
                    </div>
                </div>
            </div>
        </div>
    </div>

    @php
        $defaultImages = ['post-1.jpg', 'post-2.jpg', 'post-3.jpg'];
    @endphp

    <div class="untree_co-section blog-section before-footer-section">
        <div class="container">
            <div class="row">
                @forelse($posts ?? [] as $index => $post)
                    <div class="col-12 col-sm-6 col-md-4 mb-5">
                        <div class="post-entry">
                            <a href="#" class="post-thumbnail d-block">
                                <img
                                    src="{{ $post->image ? asset('storage/' . $post->image) : asset('furni/images/' . $defaultImages[$index % count($defaultImages)]) }}"
                                    class="img-fluid"
                                    alt="{{ $post->title }}"
                                >
                            </a>
                            <div class="post-content-entry mt-3">
                                <h3><a href="#">{{ $post->title }}</a></h3>
                                @if(!empty($post->author))
                                    <div class="meta">
                                        <span>par <strong>{{ $post->author }}</strong></span>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center">
                        <p>Aucun article disponible pour le moment.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
@endsection