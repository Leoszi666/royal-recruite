{{-- Section Rider Forum: feed publik + CRUD penuh untuk member (F4). --}}
{{-- Var: $forumPosts (array post + komentar bersarang untuk Alpine) --}}
<section id="faq" class="py-section bg-surface-container-low border-y border-outline-variant scroll-mt-20" x-data="forumSection()">
    <div class="max-w-5xl mx-auto px-gutter-md lg:px-gutter-xl">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-gutter-md mb-gutter-lg">
            <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg uppercase text-on-surface mt-1">Rider Forum</h2>
            @auth
                <button
                    type="button"
                    @click="showNew = true"
                    class="inline-flex items-center gap-gutter-xs px-5 py-2.5 bg-primary text-on-primary font-label text-label-lg uppercase hover:bg-secondary hover:text-on-secondary transition-colors"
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
                <article class="border border-outline-variant bg-surface hover:border-primary/60 transition-colors">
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

                        <button type="button" @click="expanded[post.id] = !expanded[post.id]" class="w-full text-left group">
                            <h3 class="font-title text-title-md text-on-surface group-hover:text-on-brand-soft transition-colors leading-snug" x-text="post.title"></h3>
                        </button>
                        <p class="mt-1.5 font-body text-body-md text-on-surface-variant leading-relaxed" :class="{ 'line-clamp-2': !expanded[post.id] }" x-text="post.body"></p>

                        <div class="mt-3 flex flex-wrap items-center gap-gutter-md">
                            @auth
                                <div class="inline-flex items-center border border-outline-variant bg-surface-container-low">
                                    <button
                                        type="button"
                                        @click="vote(post, 1)"
                                        :class="post.myVote === 1 ? 'text-primary' : 'text-on-surface-variant hover:text-on-surface'"
                                        class="px-2 py-1 transition-colors"
                                        :aria-pressed="post.myVote === 1"
                                        aria-label="Upvote"
                                    >
                                        <span class="material-symbols-outlined text-title-md leading-none" aria-hidden="true">arrow_upward</span>
                                    </button>
                                    <span class="px-1.5 font-mono text-mono-md tabular-nums font-bold text-on-surface" x-text="post.upvotes"></span>
                                    <button
                                        type="button"
                                        @click="vote(post, -1)"
                                        :class="post.myVote === -1 ? 'text-primary' : 'text-on-surface-variant hover:text-on-surface'"
                                        class="px-2 py-1 transition-colors"
                                        :aria-pressed="post.myVote === -1"
                                        aria-label="Downvote"
                                    >
                                        <span class="material-symbols-outlined text-title-md leading-none" aria-hidden="true">arrow_downward</span>
                                    </button>
                                </div>
                            @else
                                <a
                                    href="{{ route('login') }}"
                                    class="inline-flex items-center border border-outline-variant bg-surface-container-low no-underline"
                                    aria-label="Masuk untuk memberi vote"
                                >
                                    <span class="px-2 py-1 text-on-surface-variant" aria-hidden="true">
                                        <span class="material-symbols-outlined text-title-md leading-none">arrow_upward</span>
                                    </span>
                                    <span class="px-1.5 font-mono text-mono-md tabular-nums font-bold text-on-surface" x-text="post.upvotes"></span>
                                    <span class="px-2 py-1 text-on-surface-variant" aria-hidden="true">
                                        <span class="material-symbols-outlined text-title-md leading-none">arrow_downward</span>
                                    </span>
                                </a>
                            @endauth

                            <button
                                type="button"
                                @click="expanded[post.id] = !expanded[post.id]"
                                class="inline-flex items-center gap-1.5 font-label text-label-sm uppercase text-on-surface-variant hover:text-on-surface transition-colors"
                                :aria-expanded="expanded[post.id] ? 'true' : 'false'"
                            >
                                <span class="material-symbols-outlined text-title-md" aria-hidden="true">chat_bubble_outline</span>
                                <span x-text="post.commentsCount + ' Komentar'"></span>
                            </button>

                            <button
                                type="button"
                                @click="share(post)"
                                class="inline-flex items-center gap-1.5 font-label text-label-sm uppercase text-on-surface-variant hover:text-on-surface transition-colors"
                            >
                                <span class="material-symbols-outlined text-title-md" aria-hidden="true" x-text="copiedId === post.id ? 'check' : 'share'"></span>
                                <span x-text="copiedId === post.id ? 'Tersalin' : 'Bagikan'"></span>
                            </button>

                            <template x-if="post.canManage">
                                <div class="flex items-center gap-gutter-xs ml-auto">
                                    <button
                                        type="button"
                                        @click="openEdit(post)"
                                        class="inline-flex items-center gap-1 px-2.5 py-1 border border-outline-variant bg-surface font-label text-label-sm uppercase text-on-surface-variant hover:text-on-surface hover:border-primary transition-colors"
                                    >
                                        <span class="material-symbols-outlined text-title-sm" aria-hidden="true">edit</span>
                                        Edit
                                    </button>
                                    <form :action="'/forum/' + post.id" method="post" onsubmit="return confirm('Hapus postingan ini secara permanen?')">
                                        @csrf
                                        @method('DELETE')
                                        <button
                                            type="submit"
                                            class="inline-flex items-center gap-1 px-2.5 py-1 border border-outline-variant bg-surface font-label text-label-sm uppercase text-on-surface-variant hover:text-[#BA1A1A] hover:border-[#BA1A1A] transition-colors"
                                        >
                                            <span class="material-symbols-outlined text-title-sm" aria-hidden="true">delete</span>
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </template>
                        </div>
                    </div>

                    {{-- Panel komentar (expand per post) --}}
                    <div x-show="expanded[post.id]" x-cloak class="border-t border-outline-variant bg-surface-container-low p-gutter-md flex flex-col gap-gutter-sm">
                        @auth
                        <template x-for="comment in post.comments" :key="comment.id">
                            <div class="flex flex-col gap-2">
                                <div class="flex flex-col gap-2">
                                    <div class="flex items-start justify-between gap-2">
                                        <div class="flex items-center gap-2 min-w-0">
                                            <span class="w-6 h-6 bg-surface-container text-on-surface font-label text-label-sm flex items-center justify-center shrink-0" x-text="(comment.author || 'RE').split(' ').map(n => n[0]).slice(0, 2).join('')"></span>
                                            <span class="font-body text-body-md text-on-surface-variant truncate">
                                                <strong class="text-on-surface" x-text="comment.author"></strong> · <span x-text="comment.time"></span>
                                                <span x-show="comment.edited" class="text-on-surface-variant">(diedit)</span>
                                            </span>
                                        </div>
                                    </div>

                                    <p class="font-body text-body-md text-on-surface leading-relaxed pl-8" x-show="editingCommentId !== comment.id" x-text="comment.body"></p>

                                    {{-- Edit komentar inline --}}
                                    <form
                                        x-show="editingCommentId === comment.id"
                                        x-cloak
                                        :action="'/comments/' + editingCommentId"
                                        method="post"
                                        class="pl-8 flex flex-col gap-2"
                                    >
                                        @csrf
                                        @method('PATCH')
                                        <textarea
                                            x-model="editingCommentBody"
                                            name="body"
                                            rows="2"
                                            required
                                            maxlength="2000"
                                            class="w-full bg-surface border border-outline-variant p-2 font-body text-body-md text-on-surface focus:outline-none focus:border-primary focus-visible:ring-2 focus-visible:ring-primary"
                                        ></textarea>
                                        <div class="flex items-center gap-2">
                                            <button type="submit" class="px-4 py-1.5 bg-primary text-on-primary font-label text-label-sm uppercase hover:bg-secondary hover:text-on-secondary transition-colors">Simpan</button>
                                            <button type="button" @click="cancelEditComment()" class="px-4 py-1.5 border border-outline-variant bg-surface font-label text-label-sm uppercase text-on-surface-variant hover:text-on-surface transition-colors">Batal</button>
                                        </div>
                                    </form>

                                    <div class="flex items-center gap-gutter-md pl-8">
                                        @auth
                                            <button
                                                type="button"
                                                @click="startReply(comment)"
                                                class="font-label text-label-sm uppercase text-on-surface-variant hover:text-on-surface transition-colors"
                                            >
                                                Balas
                                            </button>
                                        @else
                                            <a href="{{ route('login') }}" class="font-label text-label-sm uppercase text-on-surface-variant hover:text-on-surface transition-colors no-underline">Balas</a>
                                        @endauth

                                        <template x-if="comment.canManage">
                                            <div class="flex items-center gap-gutter-md">
                                                <button
                                                    type="button"
                                                    @click="startEditComment(comment)"
                                                    class="font-label text-label-sm uppercase text-on-surface-variant hover:text-on-surface transition-colors"
                                                >
                                                    Edit
                                                </button>
                                                <form :action="'/comments/' + comment.id" method="post" onsubmit="return confirm('Hapus komentar ini?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="font-label text-label-sm uppercase text-on-surface-variant hover:text-[#BA1A1A] transition-colors">Hapus</button>
                                                </form>
                                            </div>
                                        </template>
                                    </div>

                                    {{-- Form balas komentar --}}
                                    @auth
                                        <form
                                            x-show="replyToId === comment.id"
                                            x-cloak
                                            :action="'/forum/' + post.id + '/comments'"
                                            method="post"
                                            @submit="remember(post.id)"
                                            class="pl-8 flex flex-col gap-2"
                                        >
                                            @csrf
                                            <input type="hidden" name="parent_id" :value="replyToId" />
                                            <textarea
                                                name="body"
                                                rows="2"
                                                required
                                                maxlength="2000"
                                                placeholder="Balas komentar..."
                                                aria-label="Balasan untuk komentar"
                                                class="w-full bg-surface border border-outline-variant p-2 font-body text-body-md text-on-surface focus:outline-none focus:border-primary focus-visible:ring-2 focus-visible:ring-primary"
                                            ></textarea>
                                            <div class="flex items-center gap-2">
                                                <button type="submit" class="px-4 py-1.5 bg-primary text-on-primary font-label text-label-sm uppercase hover:bg-secondary hover:text-on-secondary transition-colors">Kirim Balasan</button>
                                                <button type="button" @click="cancelReply()" class="px-4 py-1.5 border border-outline-variant bg-surface font-label text-label-sm uppercase text-on-surface-variant hover:text-on-surface transition-colors">Batal</button>
                                            </div>
                                        </form>
                                    @endauth

                                    {{-- Balasan (satu tingkat) --}}
                                    <template x-for="reply in comment.replies" :key="reply.id">
                                        <div class="pl-8 border-l-2 border-outline-variant ml-4 flex flex-col gap-2 py-1">
                                            <div class="flex items-center gap-2 min-w-0">
                                                <span class="w-5 h-5 bg-surface-container text-on-surface font-label text-label-sm flex items-center justify-center shrink-0" x-text="(reply.author || 'RE').split(' ').map(n => n[0]).slice(0, 2).join('')"></span>
                                                <span class="font-body text-body-md text-on-surface-variant truncate">
                                                    <strong class="text-on-surface" x-text="reply.author"></strong> · <span x-text="reply.time"></span>
                                                    <span x-show="reply.edited" class="text-on-surface-variant">(diedit)</span>
                                                </span>
                                            </div>
                                            <p class="font-body text-body-md text-on-surface leading-relaxed pl-7" x-show="editingCommentId !== reply.id" x-text="reply.body"></p>

                                            <form
                                                x-show="editingCommentId === reply.id"
                                                x-cloak
                                                :action="'/comments/' + editingCommentId"
                                                method="post"
                                                class="pl-7 flex flex-col gap-2"
                                            >
                                                @csrf
                                                @method('PATCH')
                                                <textarea
                                                    x-model="editingCommentBody"
                                                    name="body"
                                                    rows="2"
                                                    required
                                                    maxlength="2000"
                                                    class="w-full bg-surface border border-outline-variant p-2 font-body text-body-md text-on-surface focus:outline-none focus:border-primary focus-visible:ring-2 focus-visible:ring-primary"
                                                ></textarea>
                                                <div class="flex items-center gap-2">
                                                    <button type="submit" class="px-4 py-1.5 bg-primary text-on-primary font-label text-label-sm uppercase hover:bg-secondary hover:text-on-secondary transition-colors">Simpan</button>
                                                    <button type="button" @click="cancelEditComment()" class="px-4 py-1.5 border border-outline-variant bg-surface font-label text-label-sm uppercase text-on-surface-variant hover:text-on-surface transition-colors">Batal</button>
                                                </div>
                                            </form>

                                            <div class="flex items-center gap-gutter-md pl-7">
                                                <template x-if="reply.canManage">
                                                    <div class="flex items-center gap-gutter-md">
                                                        <button
                                                            type="button"
                                                            @click="startEditComment(reply)"
                                                            class="font-label text-label-sm uppercase text-on-surface-variant hover:text-on-surface transition-colors"
                                                        >
                                                            Edit
                                                        </button>
                                                        <form :action="'/comments/' + reply.id" method="post" onsubmit="return confirm('Hapus komentar ini?')">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="font-label text-label-sm uppercase text-on-surface-variant hover:text-[#BA1A1A] transition-colors">Hapus</button>
                                                        </form>
                                                    </div>
                                                </template>
                                            </div>
                                        </div>
                                    </template>
                                </div>
                            </div>
                        </template>
                        @else
                        <a
                            href="{{ route('login') }}"
                            class="flex items-center justify-center gap-2 px-3 py-2.5 bg-surface border border-outline-variant font-label text-label-sm uppercase text-on-surface-variant no-underline hover:border-primary transition-colors"
                        >
                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">lock</span>
                            Masuk untuk melihat balasan
                        </a>
                        @endauth

                        {{-- Input komentar baru --}}
                        @auth
                            <form :action="'/forum/' + post.id + '/comments'" method="post" @submit="remember(post.id)" class="flex items-center gap-2 mt-1">
                                @csrf
                                <input
                                    type="text"
                                    name="body"
                                    required
                                    maxlength="2000"
                                    placeholder="Gabung dalam percakapan..."
                                    aria-label="Tulis komentar"
                                    class="flex-1 bg-surface border border-outline-variant px-3 py-2 font-body text-body-md text-on-surface focus:outline-none focus:border-primary focus-visible:ring-2 focus-visible:ring-primary"
                                />
                                <button
                                    type="submit"
                                    class="inline-flex items-center gap-1 px-4 py-2 bg-primary text-on-primary font-label text-label-sm uppercase hover:bg-secondary hover:text-on-secondary transition-colors shrink-0"
                                >
                                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">send</span>
                                    Kirim
                                </button>
                            </form>
                        @else
                            <a
                                href="{{ route('login') }}"
                                class="flex items-center gap-2 mt-1 px-3 py-2 bg-surface border border-outline-variant font-body text-body-md text-on-surface-variant no-underline hover:border-primary transition-colors"
                            >
                                <span class="material-symbols-outlined text-title-md" aria-hidden="true">chat_bubble_outline</span>
                                Gabung dalam percakapan... — masuk dulu
                            </a>
                        @endauth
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

    {{-- Modal: Buat Postingan Forum Baru --}}
    <div x-cloak x-show="showNew" class="fixed inset-0 z-50 flex items-center justify-center p-gutter-md" @keydown.escape.window="showNew = false" role="dialog" aria-modal="true" aria-labelledby="forum-new-title">
        <div class="absolute inset-0 bg-secondary/45" @click="showNew = false" aria-hidden="true"></div>
        <div class="relative bg-surface border border-outline-variant w-full max-w-lg max-h-[90vh] overflow-y-auto animate-fade-up">
            <div class="px-gutter-lg py-gutter-md border-b border-outline-variant flex items-center justify-between">
                <h3 id="forum-new-title" class="font-title text-title-lg uppercase text-on-surface">Buat Postingan Forum Baru</h3>
                <button type="button" @click="showNew = false" class="text-on-surface-variant hover:text-on-surface text-title-lg" aria-label="Tutup">&times;</button>
            </div>
            <form action="{{ route('forum.store') }}" method="post" class="p-gutter-lg flex flex-col gap-gutter-md">
                @csrf
                <div class="flex flex-col gap-1">
                    <label for="new-category" class="font-label text-label-sm uppercase text-on-surface-variant">Kategori</label>
                    <div class="flex items-center bg-surface border border-outline-variant px-3 py-1.5">
                        <select
                            id="new-category"
                            name="category"
                            x-model="newCategory"
                            class="w-full bg-transparent border-0 p-0 font-label text-label-sm uppercase text-on-surface focus:outline-none focus-visible:ring-2 focus-visible:ring-primary"
                        >
                            @foreach (\App\Models\ForumPost::CATEGORY_LABELS as $value => $label)
                                <option value="{{ $value }}" @selected(old('category') === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    @error('category') <p class="font-body text-body-sm text-[#BA1A1A]">{{ $message }}</p> @enderror
                </div>

                <div class="flex flex-col gap-1">
                    <label for="new-title" class="font-label text-label-sm uppercase text-on-surface-variant">Judul</label>
                    <input
                        id="new-title"
                        type="text"
                        name="title"
                        x-model="newTitle"
                        required
                        maxlength="150"
                        placeholder="Judul diskusi"
                        class="w-full bg-surface border border-outline-variant px-3 py-2 font-body text-body-md text-on-surface focus:outline-none focus:border-primary focus-visible:ring-2 focus-visible:ring-primary"
                    />
                    @error('title') <p class="font-body text-body-sm text-[#BA1A1A]">{{ $message }}</p> @enderror
                </div>

                <div class="flex flex-col gap-1">
                    <label for="new-body" class="font-label text-label-sm uppercase text-on-surface-variant">Isi Diskusi</label>
                    <textarea
                        id="new-body"
                        name="body"
                        x-model="newBody"
                        rows="5"
                        required
                        maxlength="5000"
                        placeholder="Tulis detail pertanyaan atau pengalamanmu..."
                        class="w-full bg-surface border border-outline-variant p-3 font-body text-body-md text-on-surface focus:outline-none focus:border-primary focus-visible:ring-2 focus-visible:ring-primary"
                    ></textarea>
                    @error('body') <p class="font-body text-body-sm text-[#BA1A1A]">{{ $message }}</p> @enderror
                </div>

                <div class="flex items-center justify-end gap-2 pt-1">
                    <button type="button" @click="showNew = false" class="px-5 py-2.5 border border-outline-variant bg-surface font-label text-label-lg uppercase text-on-surface-variant hover:text-on-surface transition-colors">Batal</button>
                    <button type="submit" class="px-5 py-2.5 bg-primary text-on-primary font-label text-label-lg uppercase hover:bg-secondary hover:text-on-secondary transition-colors">Publikasikan</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Modal: Edit Postingan Forum --}}
    <div x-cloak x-show="editingId !== null" class="fixed inset-0 z-50 flex items-center justify-center p-gutter-md" @keydown.escape.window="cancelEdit()" role="dialog" aria-modal="true" aria-labelledby="forum-edit-title">
        <div class="absolute inset-0 bg-secondary/45" @click="cancelEdit()" aria-hidden="true"></div>
        <div class="relative bg-surface border border-outline-variant w-full max-w-lg max-h-[90vh] overflow-y-auto animate-fade-up">
            <div class="px-gutter-lg py-gutter-md border-b border-outline-variant flex items-center justify-between">
                <h3 id="forum-edit-title" class="font-title text-title-lg uppercase text-on-surface">Edit Postingan Forum</h3>
                <button type="button" @click="cancelEdit()" class="text-on-surface-variant hover:text-on-surface text-title-lg" aria-label="Tutup">&times;</button>
            </div>
            <form :action="'/forum/' + editingId" method="post" class="p-gutter-lg flex flex-col gap-gutter-md">
                @csrf
                @method('PATCH')
                <div class="flex flex-col gap-1">
                    <label for="edit-category" class="font-label text-label-sm uppercase text-on-surface-variant">Kategori</label>
                    <div class="flex items-center bg-surface border border-outline-variant px-3 py-1.5">
                        <select
                            id="edit-category"
                            name="category"
                            x-model="editCategory"
                            class="w-full bg-transparent border-0 p-0 font-label text-label-sm uppercase text-on-surface focus:outline-none focus-visible:ring-2 focus-visible:ring-primary"
                        >
                            @foreach (\App\Models\ForumPost::CATEGORY_LABELS as $value => $label)
                                <option value="{{ $value }}">{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="flex flex-col gap-1">
                    <label for="edit-title" class="font-label text-label-sm uppercase text-on-surface-variant">Judul</label>
                    <input
                        id="edit-title"
                        type="text"
                        name="title"
                        x-model="editTitle"
                        required
                        maxlength="150"
                        class="w-full bg-surface border border-outline-variant px-3 py-2 font-body text-body-md text-on-surface focus:outline-none focus:border-primary focus-visible:ring-2 focus-visible:ring-primary"
                    />
                </div>

                <div class="flex flex-col gap-1">
                    <label for="edit-body" class="font-label text-label-sm uppercase text-on-surface-variant">Isi Diskusi</label>
                    <textarea
                        id="edit-body"
                        name="body"
                        x-model="editBody"
                        rows="5"
                        required
                        maxlength="5000"
                        class="w-full bg-surface border border-outline-variant p-3 font-body text-body-md text-on-surface focus:outline-none focus:border-primary focus-visible:ring-2 focus-visible:ring-primary"
                    ></textarea>
                </div>

                <div class="flex items-center justify-end gap-2 pt-1">
                    <button type="button" @click="cancelEdit()" class="px-5 py-2.5 border border-outline-variant bg-surface font-label text-label-lg uppercase text-on-surface-variant hover:text-on-surface transition-colors">Batal</button>
                    <button type="submit" class="px-5 py-2.5 bg-primary text-on-primary font-label text-label-lg uppercase hover:bg-secondary hover:text-on-secondary transition-colors">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</section>

<script>
    function forumSection() {
        return {
            posts: @json($forumPosts),
            cat: 'Semua',
            sort: 'top',
            q: '',
            showNew: @js(old('context') === 'post'),
            newCategory: @js(old('category') ?? 'teknis'),
            newTitle: @js(old('title') ?? ''),
            newBody: @js(old('body') ?? ''),
            editingId: null,
            editCategory: 'teknis',
            editTitle: '',
            editBody: '',
            editingCommentId: null,
            editingCommentBody: '',
            replyToId: null,
            replyToAuthor: '',
            copiedId: null,
            expanded: {},

            init() {
                // Buka kembali panel komentar post yang baru dituji/dikomentari (setelah redirect).
                try {
                    JSON.parse(sessionStorage.getItem('rr-forum-open') || '[]')
                        .forEach((id) => { this.expanded[id] = true; });
                    sessionStorage.removeItem('rr-forum-open');
                } catch (e) {}
            },

            get list() {
                const q = this.q.trim().toLowerCase();

                return this.posts
                    .filter((post) =>
                        (this.cat === 'Semua' || post.categoryLabel === this.cat) &&
                        (!q || (post.title + ' ' + post.body + ' ' + post.author + ' ' + post.chapter).toLowerCase().includes(q))
                    )
                    .sort((a, b) => (this.sort === 'top' ? b.upvotes - a.upvotes : b.id - a.id));
            },

            remember(id) {
                try {
                    const current = JSON.parse(sessionStorage.getItem('rr-forum-open') || '[]');
                    if (!current.includes(id)) current.push(id);
                    sessionStorage.setItem('rr-forum-open', JSON.stringify(current));
                } catch (e) {}
            },

            openEdit(post) {
                this.editingId = post.id;
                this.editCategory = post.category;
                this.editTitle = post.title;
                this.editBody = post.body;
            },

            cancelEdit() {
                this.editingId = null;
                this.editCategory = 'teknis';
                this.editTitle = '';
                this.editBody = '';
            },

            startEditComment(comment) {
                this.editingCommentId = comment.id;
                this.editingCommentBody = comment.body;
                this.replyToId = null;
            },

            cancelEditComment() {
                this.editingCommentId = null;
                this.editingCommentBody = '';
            },

            startReply(comment) {
                this.replyToId = comment.id;
                this.replyToAuthor = comment.author;
                this.editingCommentId = null;
            },

            cancelReply() {
                this.replyToId = null;
                this.replyToAuthor = '';
            },

            share(post) {
                const url = window.location.origin + window.location.pathname + '#faq';
                if (navigator.clipboard) {
                    navigator.clipboard.writeText(url).catch(() => {});
                }
                this.copiedId = post.id;
                setTimeout(() => { this.copiedId = null; }, 1600);
            },

            async vote(post, value) {
                try {
                    const res = await fetch('/forum/' + post.id + '/vote', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                            'X-Requested-With': 'XMLHttpRequest',
                        },
                        body: JSON.stringify({ value }),
                    });
                    if (!res.ok) return;
                    const data = await res.json();
                    post.upvotes = data.upvotes;
                    post.myVote = data.myVote;
                } catch (e) {
                    // Biarkan state tetap; user bisa mencoba lagi.
                }
            },
        };
    }
</script>
