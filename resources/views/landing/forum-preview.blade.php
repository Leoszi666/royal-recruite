-- Section Rider Forum (pratinjau read-only; interaksi penuh menyusul di fase F4).
-- Var: $forumPosts (array post untuk Alpine)
<section id="faq" class="py-section bg-surface-container-low border-y border-outline-variant scroll-mt-20" x-data="forumPreview()">
    <div class="max-w-5xl mx-auto px-gutter-md lg:px-gutter-xl">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-gutter-md mb-gutter-lg">
            <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg uppercase text-on-surface mt-1">Rider Forum</h2>
            @auth
                <button
                    type="button"
                    disabled
                    title="Fitur lengkap menyusul"
                    class="inline-flex items-center gap-gutter-xs px-5 py-2.5 bg-primary/60 text-on-primary font-label text-label-lg uppercase cursor-not-allowed"
                >
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">add</span>
                    <span>Buat Postingan</span>
                </button>
            @else
                <a
                    href="{{ route('login') }}"
                    class="inline-flex items-center gap-gutter-xs px-5 py-2.5 bg-primary text-on-primary font-label text-label-lg uppercase hover:bg-secondary hover:text-on-secondary transition-colors"
                >
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">add</span>
                    <span>Buat Postingan</span>
                </a>
            @endauth
        </div>

        <div class="flex flex-col md:flex-row md:items-center justify-between gap-gutter-md mb-gutter-lg pb-gutter-md border-b border-outline-variant">
            <div class="flex items-center gap-gutter-xs overflow-x-auto">
                @foreach (['Semua', 'Teknis', 'Touring', 'Keanggotaan'] as $category)
                    <button
                        type="button"
                        @click="cat = '{{ $category }}'"
                        :class="cat === '{{ $category }}' ? 'bg-primary text-on-primary' : 'bg-surface text-on-surface-variant border border-outline-variant hover:text-on-surface hover:border-primary'"
                        class="px-4 py-2 font-label text-label-lg uppercase transition-colors shrink-0"
                    >
                        {{ $category }}
                    </button>
                @endforeach
            </div>

            <div class="flex flex-wrap items-center gap-gutter-sm">
                <div class="flex items-center gap-gutter-xs bg-surface border border-outline-variant px-3 py-1.5">
                    <span class="font-label text-label-sm uppercase text-on-surface-variant">Urutkan:</span>
                    <select
                        x-model="sort"
                        aria-label="Urutkan diskusi"
                        class="bg-transparent border-0 p-0 pr-6 font-label text-label-sm uppercase text-on-surface focus:outline-none focus-visible:ring-2 focus-visible:ring-primary"
                    >
                        <option value="top">Teratas</option>
                        <option value="new">Terbaru</option>
                    </select>
                </div>
                <div class="relative flex-1 sm:w-56">
                    <span class="material-symbols-outlined text-title-md text-on-surface-variant absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" aria-hidden="true">search</span>
                    <input
                        type="text"
                        x-model="q"
                        placeholder="Telusuri diskusi..."
                        aria-label="Telusuri diskusi"
                        class="w-full pl-9 pr-3 py-2 bg-surface border border-outline-variant font-body text-body-md text-on-surface focus:outline-none focus:border-primary focus-visible:ring-2 focus-visible:ring-primary"
                    />
                </div>
            </div>
        </div>

        <div class="flex flex-col gap-gutter-sm">
            <template x-for="post in list" :key="post.id">
                <article class="border border-outline-variant bg-surface hover:border-primary/60 transition-colors" x-data="{ open: false }">
                    <div class="p-gutter-md">
                        <div class="flex flex-wrap items-center justify-between gap-gutter-sm mb-2">
                            <div class="flex items-center gap-2 min-w-0">
                                <span class="w-6 h-6 bg-secondary text-on-secondary font-label text-label-sm flex items-center justify-center shrink-0" x-text="(post.author || 'RE').split(' ').map(n => n[0]).slice(0, 2).join('')"></span>
                                <span class="font-body text-body-md text-on-surface-variant truncate">
                                    <strong class="text-on-surface" x-text="post.author"></strong> · <span x-text="post.chapter"></span> · <span x-text="post.time"></span>
                                </span>
                            </div>
                            <div class="flex items-center gap-3 shrink-0">
                                <span class="px-2 py-0.5 bg-brand-soft text-on-brand-soft font-label text-label-sm uppercase" x-text="post.categoryLabel"></span>
                                <span x-show="post.solved" class="px-2 py-0.5 bg-surface-container text-on-surface font-label text-label-sm uppercase">Terjawab</span>
                            </div>
                        </div>

                        <button type="button" @click="open = !open" class="w-full text-left group">
                            <h3 class="font-title text-title-md text-on-surface group-hover:text-on-brand-soft transition-colors leading-snug" :class="{ 'line-clamp-2': !open }" x-text="post.title"></h3>
                        </button>
                        <p class="mt-1.5 font-body text-body-md text-on-surface-variant leading-relaxed" :class="{ 'line-clamp-2': !open }" x-text="post.body"></p>

                        <div class="mt-3 flex flex-wrap items-center gap-gutter-md">
                            <div class="inline-flex items-center border border-outline-variant bg-surface-container-low">
                                <span class="px-2 py-1 text-on-surface-variant" aria-hidden="true">
                                    <span class="material-symbols-outlined text-title-md leading-none">arrow_upward</span>
                                </span>
                                <span class="px-1.5 font-mono text-mono-md tabular-nums font-bold text-on-surface" x-text="post.upvotes"></span>
                                <span class="px-2 py-1 text-on-surface-variant" aria-hidden="true">
                                    <span class="material-symbols-outlined text-title-md leading-none">arrow_downward</span>
                                </span>
                            </div>

                            <span class="inline-flex items-center gap-1.5 font-label text-label-sm uppercase text-on-surface-variant">
                                <span class="material-symbols-outlined text-title-md" aria-hidden="true">chat_bubble_outline</span>
                                <span x-text="post.comments + ' Komentar'"></span>
                            </span>
                        </div>
                    </div>
                </article>
            </template>

            <div class="bg-surface border border-outline-variant p-gutter-xl text-center" x-show="list.length === 0" x-cloak>
                <p class="font-body text-body-md text-on-surface-variant mb-3">Belum ada diskusi yang cocok dengan filter atau kata kunci Anda.</p>
                @guest
                    <a href="{{ route('login') }}" class="inline-block px-5 py-2.5 bg-primary text-on-primary font-label text-label-lg uppercase hover:bg-secondary hover:text-on-secondary transition-colors no-underline">Masuk untuk Berdiskusi</a>
                @endguest
            </div>
        </div>
    </div>
</section>

<script>
    function forumPreview() {
        return {
            posts: @json($forumPosts),
            cat: 'Semua',
            sort: 'top',
            q: '',
            get list() {
                const q = this.q.trim().toLowerCase();

                return this.posts
                    .filter((post) =>
                        (this.cat === 'Semua' || post.categoryLabel === this.cat) &&
                        (!q || (post.title + ' ' + post.body + ' ' + post.author + ' ' + post.chapter).toLowerCase().includes(q))
                    )
                    .sort((a, b) => (this.sort === 'top' ? b.upvotes - a.upvotes : b.id - a.id));
            },
        };
    }
</script>
