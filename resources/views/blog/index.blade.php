<x-public-layout
    :pageTitle="'Blog & Edukasi'"
    :metaDescription="'Kumpulan tips penulisan ilmiah, strategi menembus jurnal Scopus, menurunkan similarity index, dan panduan akademik Juri Lingua.'"
    :breadcrumbs="[['label' => 'Blog & Edukasi', 'url' => route('blog')]]"
>

@push('styles')
<style>
    .blog-hero-wrap {
        position: relative;
        overflow: hidden;
        background: radial-gradient(circle at 80% 20%, rgba(83, 122, 122, 0.06) 0%, transparent 40%),
                    radial-gradient(circle at 10% 80%, rgba(11, 19, 48, 0.04) 0%, transparent 45%);
        border-bottom: 1px solid rgba(0, 0, 0, 0.03);
        padding: 40px 0;
    }

    .blog-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 32px;
        margin-top: 40px;
    }

    .blog-card {
        background: rgba(255, 255, 255, 0.6);
        backdrop-filter: blur(20px); -webkit-backdrop-filter: blur(20px);
        border: 1px solid rgba(255, 255, 255, 0.7);
        border-radius: 24px;
        overflow: hidden;
        box-shadow: 0 16px 40px rgba(11, 19, 48, 0.03);
        display: flex;
        flex-direction: column;
        transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
    }

    .blog-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 24px 56px rgba(11, 19, 48, 0.08);
        border-color: rgba(83, 122, 122, 0.25);
        background: rgba(255, 255, 255, 0.85);
    }

    .blog-card-image-placeholder {
        height: 200px;
        background: linear-gradient(135deg, var(--navy) 0%, var(--teal) 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--white);
        font-size: 40px;
        font-weight: 700;
        position: relative;
    }

    .blog-card-image-placeholder::after {
        content: '';
        position: absolute;
        bottom: 0; left: 0; right: 0;
        height: 60px;
        background: linear-gradient(to top, rgba(11, 19, 48, 0.4), transparent);
    }

    .blog-card-content {
        padding: 28px;
        display: flex;
        flex-direction: column;
        flex: 1;
    }

    .blog-card-meta {
        display: flex;
        gap: 12px;
        font-size: 12px;
        color: var(--gray-400);
        margin-bottom: 12px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .blog-card-meta .category {
        color: var(--teal);
    }

    .blog-card h3 {
        font-size: 18px;
        font-weight: 700;
        color: var(--navy);
        line-height: 1.4;
        margin-bottom: 12px;
    }

    .blog-card p {
        font-size: 13.5px;
        line-height: 1.6;
        color: var(--gray-600);
        margin-bottom: 20px;
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .blog-card-footer {
        margin-top: auto;
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding-top: 16px;
        border-top: 1px solid var(--gray-100);
    }

    .blog-author {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 13px;
        color: var(--gray-600);
        font-weight: 600;
    }

    .blog-author-avatar {
        width: 28px;
        height: 28px;
        border-radius: 50%;
        background: var(--gray-200);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 11px;
        font-weight: bold;
        color: var(--navy);
    }

    .blog-read-more {
        font-size: 13px;
        font-weight: 700;
        color: var(--teal);
        display: flex;
        align-items: center;
        gap: 4px;
        transition: color 0.2s;
    }

    .blog-card:hover .blog-read-more {
        color: var(--navy);
    }

    @media (max-width: 1024px) {
        .blog-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 640px) {
        .blog-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endpush

<div class="blog-hero-wrap">
    <div class="page-hero">
        <div class="page-hero-eyebrow">Pusat Edukasi</div>
        <h1>Blog & Edukasi Juri Lingua</h1>
        <p>Tips praktis dari pakar penyuntingan naskah akademik untuk membantu meloloskan paper Anda di jurnal Scopus dan WoS.</p>
    </div>
</div>

<section class="pub-section">
    <div class="blog-grid">
        @foreach($posts as $post)
        <article class="blog-card">
            <div class="blog-card-image-placeholder">
                {{ $post['icon'] }}
            </div>
            
            <div class="blog-card-content">
                <div class="blog-card-meta">
                    <span class="category">{{ $post['category'] }}</span>
                    <span>•</span>
                    <span>{{ $post['date'] }}</span>
                </div>
                
                <h3>{{ $post['title'] }}</h3>
                <p>{{ $post['excerpt'] }}</p>
                
                <div class="blog-card-footer">
                    <div class="blog-author">
                        <div class="blog-author-avatar">{{ substr($post['author'], 0, 1) }}</div>
                        <span>{{ $post['author'] }}</span>
                    </div>
                    <a href="{{ route('blog.detail', $post['slug']) }}" class="blog-read-more">
                        Baca Selengkapnya
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                    </a>
                </div>
            </div>
        </article>
        @endforeach
    </div>
</section>
</x-public-layout>
