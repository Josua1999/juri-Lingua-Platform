<x-public-layout
    :pageTitle="$post['title']"
    :metaDescription="$post['excerpt']"
    :breadcrumbs="[
        ['label' => 'Blog & Edukasi', 'url' => route('blog')],
        ['label' => $post['title'], 'url' => route('blog.detail', $post['slug'])]
    ]"
>

@push('styles')
<style>
    .post-hero-wrap {
        position: relative;
        overflow: hidden;
        background: radial-gradient(circle at 80% 20%, rgba(83, 122, 122, 0.06) 0%, transparent 40%),
                    radial-gradient(circle at 10% 80%, rgba(11, 19, 48, 0.04) 0%, transparent 45%);
        border-bottom: 1px solid rgba(0, 0, 0, 0.03);
        padding: 40px 0;
    }

    .post-container {
        display: grid;
        grid-template-columns: 1fr 320px;
        gap: 48px;
        align-items: start;
    }

    .post-main {
        background: rgba(255, 255, 255, 0.6);
        backdrop-filter: blur(20px); -webkit-backdrop-filter: blur(20px);
        border: 1px solid rgba(255, 255, 255, 0.8);
        border-radius: 24px;
        padding: 48px;
        box-shadow: 0 20px 48px rgba(11, 19, 48, 0.04);
    }

    .post-meta {
        display: flex;
        align-items: center;
        gap: 16px;
        font-size: 13px;
        color: var(--gray-400);
        margin-bottom: 24px;
        font-weight: 600;
    }

    .post-meta .category {
        color: var(--teal);
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .post-main h1 {
        font-size: 32px;
        color: var(--navy);
        line-height: 1.3;
        margin-bottom: 24px;
        font-weight: 700;
    }

    .post-author-bar {
        display: flex;
        align-items: center;
        gap: 12px;
        padding-bottom: 24px;
        border-bottom: 1px solid var(--gray-100);
        margin-bottom: 32px;
    }

    .post-author-avatar {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        background: var(--navy);
        color: var(--white);
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        font-size: 14px;
    }

    .post-author-name {
        font-size: 14px;
        font-weight: 700;
        color: var(--navy);
    }

    .post-author-title {
        font-size: 11.5px;
        color: var(--gray-400);
    }

    /* Content Styling */
    .post-content h2 {
        font-size: 20px;
        color: var(--navy);
        margin: 36px 0 16px;
        font-weight: 700;
    }

    .post-content p {
        font-size: 14.5px;
        line-height: 1.8;
        color: var(--gray-600);
        margin-bottom: 20px;
    }

    .post-content ul, .post-content ol {
        margin-bottom: 24px;
        padding-left: 20px;
    }

    .post-content li {
        font-size: 14px;
        line-height: 1.7;
        color: var(--gray-600);
        margin-bottom: 10px;
    }

    .post-content blockquote {
        border-left: 4px solid var(--teal);
        background: rgba(83, 122, 122, 0.05);
        padding: 20px 24px;
        border-radius: 0 16px 16px 0;
        font-style: italic;
        margin: 28px 0;
        color: var(--gray-600);
        font-size: 14.5px;
    }

    /* Sidebar CTAs */
    .post-sidebar {
        display: flex;
        flex-direction: column;
        gap: 24px;
        position: sticky;
        top: 88px;
    }

    .sidebar-card {
        background: rgba(255, 255, 255, 0.6);
        backdrop-filter: blur(16px); -webkit-backdrop-filter: blur(16px);
        border: 1px solid rgba(255, 255, 255, 0.7);
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 12px 32px rgba(11, 19, 48, 0.02);
    }

    .sidebar-card.cta {
        background: var(--navy);
        color: var(--white);
        border: none;
    }

    .sidebar-card h3 {
        font-size: 16px;
        font-weight: 700;
        margin-bottom: 12px;
    }

    .sidebar-card.cta h3 {
        color: var(--white);
        font-size: 18px;
        line-height: 1.3;
    }

    .sidebar-card p {
        font-size: 13px;
        line-height: 1.6;
        color: var(--gray-500);
        margin-bottom: 20px;
    }

    .sidebar-card.cta p {
        color: rgba(255, 255, 255, 0.6);
    }

    .sidebar-btn-primary {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        width: 100%;
        padding: 12px 20px;
        background: var(--teal);
        color: var(--white);
        border-radius: 12px;
        font-size: 13.5px;
        font-weight: 600;
        transition: all 0.2s;
    }

    .sidebar-btn-primary:hover {
        background: var(--white);
        color: var(--navy);
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    }

    .sidebar-btn-secondary {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        width: 100%;
        padding: 12px 20px;
        background: transparent;
        color: var(--teal);
        border: 1.5px solid var(--teal);
        border-radius: 12px;
        font-size: 13.5px;
        font-weight: 600;
        transition: all 0.2s;
    }

    .sidebar-btn-secondary:hover {
        background: var(--teal);
        color: var(--white);
    }

    @media (max-width: 1024px) {
        .post-container {
            grid-template-columns: 1fr;
            gap: 32px;
        }
        .post-sidebar {
            position: static;
        }
    }

    @media (max-width: 640px) {
        .post-main {
            padding: 24px;
        }
    }
</style>
@endpush

<div class="post-hero-wrap">
    <div class="page-hero" style="text-align: left; padding: 24px 32px 0; max-width: 1200px; margin: 0 auto;">
        <!-- Simply holding space, detail rendered below -->
    </div>
</div>

<section class="pub-section" style="padding-top: 0;">
    <div class="post-container">
        <article class="post-main">
            <div class="post-meta">
                <span class="category">{{ $post['category'] }}</span>
                <span>•</span>
                <span>{{ $post['date'] }}</span>
            </div>
            
            <h1>{{ $post['title'] }}</h1>
            
            <div class="post-author-bar">
                <div class="post-author-avatar">{{ substr($post['author'], 0, 1) }}</div>
                <div>
                    <div class="post-author-name">{{ $post['author'] }}</div>
                    <div class="post-author-title">Editor Akademis Juri Lingua</div>
                </div>
            </div>
            
            <div class="post-content">
                {!! $post['content'] !!}
            </div>
        </article>
        
        <aside class="post-sidebar">
            <div class="sidebar-card cta">
                <h3>Tingkatkan Kualitas Naskah Akademik Anda</h3>
                <p>Dapatkan penyuntingan profesional untuk menurunkan tingkat similarity dan menjamin kualitas bahasa Inggris native-level.</p>
                <a href="{{ route('register') }}" class="sidebar-btn-primary">
                    Daftar Akun Gratis
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                </a>
            </div>
            
            <div class="sidebar-card">
                <h3>Konsultasi Gratis</h3>
                <p>Ragu dengan tingkat kecocokan layanan kami? Diskusikan paper Anda dengan tim support kami secara gratis.</p>
                <a href="{{ route('konsultasi') }}" class="sidebar-btn-secondary">
                    Ajukan Konsultasi
                </a>
            </div>
        </aside>
    </div>
</section>
</x-public-layout>
