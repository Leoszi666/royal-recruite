# Dokumentasi Database — Royal Recruite

Referensi struktur & logika database aplikasi web Royal Recruite (Laravel, SQLite di development).

---

## 1. Gambaran Umum

Database dibagi menjadi 4 domain:

| Domain       | Tabel                                                        | Tanggung jawab                                    |
| ------------ | ------------------------------------------------------------ | ------------------------------------------------- |
| Keanggotaan  | `users`, `members`, `membership_cards`, `join_requests`, `registration_payments`, `renewal_requests` | Akun login, profil rider, kartu member, pendaftaran, iuran registrasi & perpanjangan |
| Organisasi   | `chapters`, `events`, `announcements`                        | Struktur chapter, agenda sunmori/turing, pengumuman |
| Forum        | `forum_posts`, `forum_comments`, `votes`                     | Diskusi rider, balasan, upvote/downvote            |
| Notifikasi   | `member_notices`                                             | "Kabar Komunitas" — notifikasi untuk member        |
| Infrastruktur| `cache`, `jobs`, `sessions` (bawaan Laravel)                 | Session/cache/queue ber-driver database            |

Diagram relasi (ERD) ada di bagian [2](#2-erd-entity-relationship-diagram), aturan integritas di [4](#4-aturan-integritas--foreign-key), dan keputusan desain (denormalisasi, soft delete) di [5](#5-keputusan-desain).

---

## 2. ERD (Entity Relationship Diagram)

```mermaid
erDiagram
    users ||--o| members : "1-1 (data rider)"
    chapters ||--o{ members : "1-N"
    members ||--o{ membership_cards : "1-N (riwayat kartu)"
    members ||--o{ registration_payments : "1-N (iuran registrasi)"
    chapters ||--o{ join_requests : "1-N"
    users |o--o{ join_requests : "1-N (opsional)"
    members ||--o{ renewal_requests : "1-N"
    chapters ||--o{ events : "1-N"
    users ||--o{ announcements : "1-N"
    users ||--o{ forum_posts : "1-N"
    chapters |o--o{ forum_posts : "1-N (opsional)"
    forum_posts ||--o{ forum_comments : "1-N"
    forum_comments |o--o{ forum_comments : "parent_id (self-ref)"
    users ||--o{ forum_comments : "1-N"
    users ||--o{ votes : "1-N"
    users ||--o{ member_notices : "1-N"

    users {
        id id
        string name
        string email
        string role "guest | member | admin"
        string phone
        string avatar_path
        timestamp approved_at
        timestamp email_verified_at
    }
    members {
        id id
        id user_id "nullable"
        id chapter_id
        string name "copy dari users.name"
        string phone "sync dgn users.phone"
        string bike
        string member_code "unik, cth RR-BDG-001"
        string jabatan "lihat 3.2"
        string photo_path
        string signature_path "ttd kartu member"
        date joined_at
        timestamp deleted_at "soft delete"
    }
    membership_cards {
        id id
        id member_id
        string card_number "copy member_code"
        date issued_at
        date expired_at
        string status "pending | active"
    }
    chapters {
        id id
        string code "unik, cth BDG"
        string name "unik, cth Bandung"
        string city
        string basecamp
        boolean is_active
    }
    join_requests {
        id id
        string request_code "unik"
        id user_id "nullable"
        id chapter_id
        string name
        string phone
        string bike
        string stnk_path
        string status "pending | approved | rejected"
        timestamp submitted_at
        timestamp decided_at
        text note
    }
    renewal_requests {
        id id
        id member_id
        string proof_path "bukti bayar"
        string status "pending | approved | rejected"
        timestamp decided_at
        text note
    }
    registration_payments {
        id id
        id member_id
        int amount "snapshot iuran saat submit"
        string proof_path "bukti QRIS"
        string status "pending | approved | rejected"
        timestamp decided_at
        text note "alasan penolakan"
    }
    events {
        id id
        id chapter_id
        string title
        string subtitle
        int vol_number
        date event_date
        string meeting_point
        string location
        text maps_url
        string image_path
        text description
        boolean is_published
    }
    announcements {
        id id
        id user_id "penulis"
        string title
        text body
        boolean is_pinned
        timestamp published_at
    }
    forum_posts {
        id id
        id user_id
        id chapter_id "nullable"
        string category "teknis | touring | keanggotaan"
        string title
        text body
        string image_path
        int upvotes "counter live"
        boolean is_solved
        boolean is_pinned
        boolean is_flagged
        text official_reply
        timestamp deleted_at "soft delete"
    }
    forum_comments {
        id id
        id forum_post_id
        id user_id
        id parent_id "nullable, self-ref"
        text body
        boolean is_edited
        timestamp deleted_at "soft delete"
    }
    votes {
        id id
        id user_id
        string votable_type "post | comment (morph map)"
        id votable_id
        tinyint value "1 | -1"
    }
    member_notices {
        id id
        id user_id
        string type "lihat 3.5"
        string title
        text body
    }
```

> Catatan: `votes` adalah **relasi polimorfik** — satu baris vote bisa menunjuk ke `forum_posts` maupun `forum_comments` lewat pasangan `votable_type` + `votable_id`. Alias morph didaftarkan di `AppServiceProvider` (`Relation::enforceMorphMap`): `post` → `ForumPost`, `comment` → `ForumComment`.

---

## 3. Kamus Data & Nilai Enum

### 3.1 `users.role`
| Nilai    | Arti                                                                 |
| -------- | -------------------------------------------------------------------- |
| `guest`  | Default saat registrasi. Belum disetujui admin (`approved_at` null)   |
| `member` | Rider yang sudah aktif                                                |
| `admin`  | Pengurus/pengelola (akses dashboard admin)                            |

Akun baru dibuat **saat submit form gabung chapter** dengan status pending (`approved_at` null). Admin approval mengisi `approved_at`, yang menandakan akun aktif (`User::isApproved()`).

### 3.2 `members.jabatan`
`member` (default), `ketua_chapter`, `wakil_ketua`, `road_captain`, `sweeper`, `mekanik`.

Aturan struktural (di-enforce lewat validasi app di `RiderController::update`, lihat `Member::JABATAN_SINGLE`):

| Jabatan         | Batas per chapter | Alasan                                                     |
| --------------- | ----------------- | ---------------------------------------------------------- |
| `ketua_chapter` | Maks. 1           | Satu chapter satu ketua — hierarki kepengurusan            |
| `wakil_ketua`   | Maks. 1           | Satu wakil per ketua                                       |
| Lainnya         | Tanpa batas       | `road_captain`/`sweeper`/`mekanik` boleh lebih dari satu   |

Pelanggaran ditolak validasi closure (pesan: "Ketua Chapter untuk Chapter X sudah diisi rider lain."). Member soft-deleted tidak menghitung — posisi otomatis terbebas saat ketua keluar. Batas bersifat **per chapter**: chapter berbeda boleh punya ketua masing-masing.

Profil member milik akun admin (`users.role = admin`, seed `RN-ADM-01`) **di luar hierarki jabatan**: jabatannya `member` di database, tetapi landing page menampilkannya dengan chip khusus **Admin** (hitam, ikon `admin_panel_settings`, diposisikan paling atas, urutan diatur `Member::isAdminProfile()`). Jadi admin tidak pernah tampil sebagai ketua/wakil dan tidak mengambil kuota struktural chapter mana pun.

### 3.3 Status & alurnya

| Tabel                 | Kolom     | Nilai                                    | Kapan berubah                                                        |
| --------------------- | --------- | ---------------------------------------- | -------------------------------------------------------------------- |
| `join_requests`       | `status`  | `pending` → `approved` / `rejected`      | Admin menyetujui/menolak di panel approval                            |
| `registration_payments` | `status` | `pending` → `approved` / `rejected`     | Admin memverifikasi bukti iuran registrasi; ditolak → rider unggah ulang |
| `membership_cards`    | `status`  | `pending` (default DB) / `active`        | Kartu baru terbit setelah pembayaran registrasi disetujui            |
| `renewal_requests`    | `status`  | `pending` → `approved` / `rejected`      | Admin menyetujui bukti bayar perpanjangan                             |

Alur utama keanggotaan:

```mermaid
flowchart LR
    A[Form Gabung Chapter] --> B[join_requests pending + users role=guest approved_at=null]
    B --> C{Admin approval}
    C -- approve --> D[members dibuat TANPA kartu]
    C -- reject --> E[join_requests rejected]
    D --> F[Aktivasi Rider Pass + unggah bukti QRIS]
    F --> G[registration_payments pending]
    G --> H{Admin approval}
    H -- approve --> I[membership_cards active, berlaku 1 tahun]
    H -- reject --> J[registration_payments rejected + notice, rider unggah ulang]
    I --> K{Kartu mau habis masa berlaku?}
    K -- ya --> L[renewal_requests pending + upload bukti bayar]
    L --> M{Admin approval}
    M -- approve --> N[expired_at +1 tahun, kartu active]
    M -- reject --> O[renewal_requests rejected + notice]
```

Gerbang pembayaran (F–J) menjaga `membership_cards`: kartu hanya terbit setelah iuran registrasi (snapshot `config('royalrecruite.registration_fee')` disimpan ke `registration_payments.amount` saat submit) terverifikasi admin.

Rider dengan akun `users.role = admin` (pengurus) **tidak lewat gerbang F–J**: aktivasi langsung menerbitkan kartu gratis (`MembershipController::activate`), konsisten dengan perpanjangan otomatis yang tidak lewat K–O.

### 3.4 `forum_posts.category`
`teknis`, `touring`, `keanggotaan`.

### 3.5 `member_notices.type`
`renewal_approved`, `renewal_rejected`, `renewal_auto`, `registration_approved`, `registration_rejected`, `forum_post_deleted`.

---

## 4. Aturan Integritas & Foreign Key

Semua relasi dideklarasikan sebagai FK database asli (bukan hanya level aplikasi). Dua strategi `ON DELETE` yang dipakai:

| Strategi          | Dipakai untuk                                                                                        | Alasan                                                                 |
| ----------------- | ---------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------- |
| `cascadeOnDelete` | `members.chapter_id`, `membership_cards.member_id`, `join_requests.chapter_id`, `events.chapter_id`, `forum_posts.user_id`, `forum_comments.forum_post_id`, `forum_comments.user_id`, `votes.user_id`, `announcements.user_id`, `member_notices.user_id`, `registration_payments.member_id`, `renewal_requests.member_id` | Anak tidak bermakna tanpa induk — mis. kartu member harus ikut terhapus bersama member |
| `nullOnDelete`    | `members.user_id`, `join_requests.user_id`, `forum_posts.chapter_id`, `forum_comments.parent_id`      | Data tetap bernilai meski induk hilang — mis. komentar induk dihapus, balasan tetap ada (thread jadi top-level) |

Kolom nullable ber-FK:

- `members.user_id` — member bisa dibuat admin tanpa akun login (`RiderController::storeAccount` membuat akun belakangan).
- `join_requests.user_id` — pengunjung submit form sebelum punya relasi ke user; sistem membuat `users` dalam satu transaksi.
- `forum_posts.chapter_id` — topik umum boleh tak terikat chapter.
- `forum_comments.parent_id` — komentar top-level tanpa induk.

**Unique constraint** yang menjaga logika bisnis:

- `users.email`, `chapters.code`, `chapters.name`, `members.member_code`
- `votes (user_id, votable_id, votable_type)` — satu user satu vote per objek (upvote/downvote/toggle).

### 4.1 Index performa

Migration `..._000016_optimize_database_performance` menambahkan index untuk semua pola filter/sort yang dipakai query aplikasi, sehingga listing dan lookup tidak full-scan saat data tumbuh:

| Tabel | Index | Query yang dilindungi |
| --- | --- | --- |
| `members` | `chapter_id` | Listing rider per chapter + validasi kuota jabatan |
| `membership_cards` | `member_id` | Lookup kartu aktif/terakhir per member (home, aktivasi, renewal). Index `card_number` lama dihapus — kolom itu tidak pernah dipakai filter |
| `join_requests` | `chapter_id`, `(status, submitted_at)` | Panel approval (pending → order submitted_at) + cascade delete per chapter |
| `registration_payments` | `(member_id, status)`, `(status, created_at)` | Cek iuran pending per member (tiap load home) + panel approval admin |
| `renewal_requests` | `(member_id, status)`, `(status, created_at)` | Sama seperti di atas — gerbang perpanjangan |
| `member_notices` | `user_id` | "Kabar Komunitas" per user |
| `events` | `chapter_id`, `(is_published, event_date)` | Landing rides: agenda terpublish per chapter, urut tanggal |
| `forum_posts` | `chapter_id`, `upvotes` | Forum per chapter + sort `ORDER BY upvotes DESC` |
| `forum_comments` | `forum_post_id`, `parent_id` | `withCount(allComments)` + thread balasan (`parent_id` self-ref) |

`votes` tidak butuh index tambahan: `morphs('votable')` sudah membuat index `(votable_type, votable_id)` dan unique `(user_id, votable_id, votable_type)` mencakup sisa polanya. `announcements` sengaja tanpa index tambahan — tabelnya kecil dan tidak pernah difilter.

---

## 5. Keputusan Desain

### 5.1 Soft delete
`members`, `forum_posts`, `forum_comments` memakai `deleted_at`. Riwayat keanggotaan dan diskusi forum jangan hilang fisik saat dihapus — admin bisa memulihkannya, dan notice `forum_post_deleted` memberi tahu penulis bahwa postingannya dihapus.

### 5.2 Denormalisasi yang disengaja
| Data | Kolum | Kenapa disimpan ulang |
| --- | --- | --- |
| Nama & telepon rider | `members.name`, `members.phone` | Kartu member & RIDER PASS harus tetap benar walau profil login diubah; `ProfileController` men-sinkronkan keduanya dari `users` |
| Nomor kartu | `membership_cards.card_number` | Kartu bersifat dokumen historis — jika `member_code` berubah, kartu yang sudah tercetak tidak ikut berubah |
| Jumlah upvote | `forum_posts.upvotes` | Counter live agar listing forum tidak perlu agregasi `COUNT(*)` per baris |

### 5.3 Konsistensi counter vote
`forum_posts.upvotes` adalah **cache agregat** dari baris tabel `votes`. Keduanya diperbarui dalam **satu transaksi dengan `lockForUpdate`** (`ForumPostController::vote`) supaya dua user yang vote bersamaan tidak saling menimpa hitungan (lost update). Pola: baca baris post dengan lock → tulis/update `votes` → hitung delta → simpan `upvotes`.

### 5.4 Transaksi multi-tabel
Operasi yang menyentuh lebih dari satu tabel selalu dibungkus `DB::transaction`:

| Aksi                                  | Tabel yang berubah                              | Kode |
| ------------------------------------- | ----------------------------------------------- | ---- |
| Submit form gabung chapter            | `join_requests` + `users` (akun pending)        | `JoinRequestController::store` |
| Approval pendaftaran                  | `join_requests` + `users` + `members`           | `ApprovalController::approve` |
| Aktivasi Rider Pass member            | `members` (data/NK baru) + `registration_payments` | `MembershipController::activate` |
| Approval iuran registrasi             | `membership_cards` + `registration_payments` + `member_notices` | `ApprovalController::approveRegistration` |
| Approval perpanjangan                 | `renewal_requests` + `membership_cards` + `member_notices` | `ApprovalController::approveRenewal` |
| Auto-renewal pengurus                 | `membership_cards` + `member_notices`           | `HomeController::autoRenewPengurus` |
| Buat akun untuk member tanpa akun     | `users` + `members.user_id`                     | `RiderController::storeAccount` |
| Vote forum                            | `votes` + `forum_posts.upvotes`                 | `ForumPostController::vote` |

### 5.5 Kolom yang dihapus dari desain awal
Beberapa kolom hasil iterasi awal tidak dipakai fitur mana pun dan sudah dibuang dari migration agar skema hanya memuat data yang benar-benar dipakai: `users.signature_path`, `membership_cards.note`, `forum_posts.views`, `forum_comments.upvotes`, `chapters.region`. Kolom serupa di tabel lain tetap dipakai dan dipertahankan: `members.signature_path` (unggahan tanda tangan di panel Kelola Kartu, tampil di RIDER PASS), `join_requests.note` dan `renewal_requests.note` (catatan keputusan admin).

---

## 6. Migrasi & Seed

- Urutan file migration membaca alur domain: bawaan Laravel (`users`, `cache`, `jobs`) → `chapters` → `members` → `membership_cards` → `join_requests` → `events` → `announcements` → `forum_posts` → `forum_comments` → `votes` → penambahan alur registrasi (`approved_at`, `join_requests.user_id`) → `renewal_requests` → `member_notices` → `registration_payments` → optimasi performa (drop `chapters.region` + index FK, lihat [4.1](#41-index-performa)).
- Seeder (dijalankan `php artisan migrate:fresh --seed`):
  | Seeder | Isi |
  | --- | --- |
  | `ChapterSeeder` | 6 chapter (Bandung, Jakarta, Bali, Yogyakarta, Surabaya, Makassar) |
  | `UserAndMemberSeeder` | Akun admin + member contoh lengkap dengan kartunya + 1 rider demo tanpa kartu dengan iuran registrasi pending (`registration_payments`) |
  | `EventSeeder` | Agenda sunmori/turing per chapter |
  | `AnnouncementSeeder` | Pengumuman halaman depan |
  | `ForumSeeder` | 4 diskusi + komentar + vote contoh (counter `upvotes` di-set agar nilai seed deterministik) |
