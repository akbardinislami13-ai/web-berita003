@extends('layouts.app')

@section('content')
<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <article class="bg-white p-4 shadow-sm rounded border">
                <!-- Judul Berita -->
                <h1 class="mb-3 font-weight-bold text-dark">{{ $article->title }}</h1>

                <!-- Meta Info -->
                <div class="mb-4 text-muted small d-flex flex-wrap">
                    <span class="mr-3 mb-2"><i class="fas fa-user text-primary mr-1"></i> {{ $article->user->name }}</span>
                    <span class="mr-3 mb-2"><i class="fas fa-calendar-alt text-primary mr-1"></i> {{ $article->created_at->translatedFormat('d F Y') }}</span>
                    <span class="mb-2"><i class="fas fa-folder text-primary mr-1"></i> {{ $article->category->name }}</span>
                </div>

                <!-- Gambar Sampul -->
                @if($article->image)
                    <div class="mb-4 text-center">
                        <img src="{{ asset('storage/' . $article->image) }}" alt="{{ $article->title }}" class="img-fluid rounded shadow-sm" style="max-height: 500px; width: 100%; object-fit: cover;">
                    </div>
                @else
                    <div class="mb-4 bg-light text-center py-5 rounded border">
                        <i class="fas fa-image fa-4x text-gray-300"></i>
                        <p class="text-muted mt-2">Gambar tidak tersedia</p>
                    </div>
                @endif

                <!-- Tags -->
                @if($article->tags->count() > 0)
                    <div class="mb-4">
                        @foreach($article->tags as $tag)
                            <span class="badge badge-primary px-3 py-2 mr-1 mb-1">
                                <i class="fas fa-tag fa-sm mr-1"></i>{{ $tag->name }}
                            </span>
                        @endforeach
                    </div>
                @endif

                <!-- Isi Artikel -->
                <div class="article-content mb-5 mt-4" style="line-height: 1.8; font-size: 1.15rem; color: #2d3748; text-align: justify;">
                    {!! nl2br(e($article->content)) !!}
                </div>

                <hr class="my-5">

                <!-- Informasi Penulis -->
                <div class="author-info bg-light p-4 rounded border-left border-primary shadow-sm" style="border-left-width: 5px !important;">
                    <div class="row align-items-center">
                        <div class="col-md-2 text-center mb-3 mb-md-0">
                            @php
                                $avatar = optional($article->user->profile)->avatar;
                                $avatarPath = $avatar ? asset('storage/' . $avatar) : asset('sbadmin2/img/undraw_profile.svg');
                            @endphp
                            <img src="{{ $avatarPath }}" 
                                 alt="{{ $article->user->name }}" 
                                 class="rounded-circle img-thumbnail shadow-sm" 
                                 style="width: 100px; height: 100px; object-fit: cover;">
                        </div>
                        <div class="col-md-10">
                            <h5 class="mb-1 font-weight-bold text-dark">Penulis: {{ $article->user->name }}</h5>
                            <p class="text-muted mb-2 small">
                                <i class="fas fa-phone-alt text-primary mr-1"></i> {{ optional($article->user->profile)->phone ?? 'Nomor telepon tidak tersedia' }}
                            </p>
                            <p class="mb-0 text-secondary italic">
                                "{{ optional($article->user->profile)->bio ?? 'Biografi penulis belum ditambahkan oleh yang bersangkutan.' }}"
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Tombol Kembali -->
                <div class="mt-5 pt-3">
                    <a href="{{ url('/') }}" class="btn btn-outline-primary px-4">
                        <i class="fas fa-arrow-left mr-1"></i> Kembali ke Beranda
                    </a>
                </div>
            </article>
        </div>
    </div>
</div>

<style>
    .badge-primary {
        background-color: #4e73df;
        font-weight: 500;
    }
    .badge-primary:hover {
        background-color: #2e59d9;
    }
    .article-content {
        white-space: pre-line;
    }
    .italic {
        font-style: italic;
    }
    .mr-3 { margin-right: 1rem !important; }
    .mr-1 { margin-right: 0.25rem !important; }
</style>
@endsection
