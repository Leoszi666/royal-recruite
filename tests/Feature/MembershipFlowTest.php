<?php

namespace Tests\Feature;

use App\Models\Chapter;
use App\Models\JoinRequest;
use App\Models\Member;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class MembershipFlowTest extends TestCase
{
    use RefreshDatabase;

    private Chapter $chapter;

    protected function setUp(): void
    {
        parent::setUp();

        $this->chapter = Chapter::firstOrCreate(
            ['code' => 'BDG'],
            [
                'name' => 'Bandung',
                'city' => 'Bandung',
                'region' => 'Jawa Barat',
                'basecamp' => 'Garasi 350, Cisangkuy',
                'is_active' => true,
            ]
        );
    }

    public function test_guest_bisa_mengirim_pengajuan_gabung_chapter(): void
    {
        $response = $this->post('/join-request', [
            'name' => 'Andi Saputra',
            'email' => 'andi@contoh.id',
            'password' => 'password-rahasia',
            'password_confirmation' => 'password-rahasia',
            'phone' => '0812-3456-7890',
            'bike' => 'Classic 350',
            'chapter_id' => $this->chapter->id,
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('join_requests', [
            'name' => 'Andi Saputra',
            'request_code' => 'JR-0001',
            'status' => JoinRequest::STATUS_PENDING,
        ]);

        // Account registration is a membership request. The account starts as pending.
        $user = User::query()->where('email', 'andi@contoh.id')->firstOrFail();
        $this->assertNull($user->approved_at);
        $this->assertSame(User::ROLE_MEMBER, $user->role);
        $this->assertDatabaseHas('join_requests', [
            'request_code' => 'JR-0001',
            'user_id' => $user->id,
        ]);
    }

    public function test_akun_pending_tidak_bisa_login_sebelum_disetujui(): void
    {
        User::factory()->create([
            'email' => 'pending@contoh.id',
            'password' => 'password-rahasia',
            'approved_at' => null,
        ]);

        $this
            ->post('/login', [
                'email' => 'pending@contoh.id',
                'password' => 'password-rahasia',
            ])
            ->assertSessionHasErrors(['email' => 'Akun Anda belum diaktifkan — menunggu persetujuan pengurus.']);

        $this->assertGuest();
    }

    public function test_halaman_registrasi_mengarah_ke_form_keanggotaan(): void
    {
        $this->get('/register')->assertRedirect(route('home').'#iuran');
    }

    public function test_kode_pengajuan_berurutan(): void
    {
        JoinRequest::create([
            'request_code' => 'JR-0007',
            'name' => 'Lama',
            'phone' => '0812-0000-0000',
            'bike' => 'Hunter 350',
            'chapter_id' => $this->chapter->id,
            'status' => JoinRequest::STATUS_PENDING,
            'submitted_at' => now(),
        ]);

        $this->post('/join-request', [
            'name' => 'Baru',
            'email' => 'kode-berikut@contoh.id',
            'password' => 'password-rahasia',
            'password_confirmation' => 'password-rahasia',
            'phone' => '0813-1111-2222',
            'bike' => 'Meteor 350',
            'chapter_id' => $this->chapter->id,
        ]);

        $this->assertDatabaseHas('join_requests', ['request_code' => 'JR-0008', 'name' => 'Baru']);
    }

    public function test_admin_menyetujui_pengajuan_mengaktifkan_akun_dan_menerbitkan_profil(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $user = User::factory()->create([
            'name' => 'Budi Susilo',
            'email' => 'budi@contoh.id',
            'role' => User::ROLE_MEMBER,
            'approved_at' => null,
        ]);

        $joinRequest = JoinRequest::create([
            'request_code' => 'JR-0001',
            'user_id' => $user->id,
            'name' => 'Budi Susilo',
            'phone' => '0812-3456-7890',
            'bike' => 'Classic 350',
            'chapter_id' => $this->chapter->id,
            'status' => JoinRequest::STATUS_PENDING,
            'submitted_at' => now(),
        ]);

        $response = $this->actingAs($admin)->post("/admin/join-requests/{$joinRequest->id}/approve");

        $response->assertRedirect();
        $this->assertNotNull($user->fresh()->approved_at);
        $this->assertDatabaseHas('members', [
            'member_code' => 'RR-BDG-001',
            'name' => 'Budi Susilo',
            'user_id' => $user->id,
        ]);
        $this->assertDatabaseHas('join_requests', [
            'id' => $joinRequest->id,
            'status' => JoinRequest::STATUS_APPROVED,
        ]);
    }

    public function test_admin_menyetujui_pengajuan_legacy_tanpa_akun(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $joinRequest = JoinRequest::create([
            'request_code' => 'JR-0001',
            'name' => 'Andi Saputra',
            'phone' => '0812-3456-7890',
            'bike' => 'Classic 350',
            'chapter_id' => $this->chapter->id,
            'status' => JoinRequest::STATUS_PENDING,
            'submitted_at' => now(),
        ]);

        $response = $this->actingAs($admin)->post("/admin/join-requests/{$joinRequest->id}/approve");

        $response->assertRedirect();
        $this->assertDatabaseHas('members', [
            'member_code' => 'RR-BDG-001',
            'name' => 'Andi Saputra',
            'user_id' => null,
        ]);
        $this->assertDatabaseHas('join_requests', [
            'id' => $joinRequest->id,
            'status' => JoinRequest::STATUS_APPROVED,
        ]);
    }

    public function test_admin_menolak_pengajuan_dengan_catatan(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $joinRequest = JoinRequest::create([
            'request_code' => 'JR-0002',
            'name' => 'Cindy Halim',
            'phone' => '0812-9911-2233',
            'bike' => 'Shotgun 650',
            'chapter_id' => $this->chapter->id,
            'status' => JoinRequest::STATUS_PENDING,
            'submitted_at' => now(),
        ]);

        $this
            ->actingAs($admin)
            ->post("/admin/join-requests/{$joinRequest->id}/reject", ['note' => 'STNK belum diverifikasi'])
            ->assertRedirect();

        $this->assertDatabaseHas('join_requests', [
            'id' => $joinRequest->id,
            'status' => JoinRequest::STATUS_REJECTED,
            'note' => 'STNK belum diverifikasi',
        ]);
        $this->assertDatabaseCount('members', 0);
    }

    public function test_admin_menolak_pengajuan_menghapus_akun_pending(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $user = User::factory()->create([
            'email' => 'dewi@contoh.id',
            'role' => User::ROLE_MEMBER,
            'approved_at' => null,
        ]);

        $joinRequest = JoinRequest::create([
            'request_code' => 'JR-0003',
            'user_id' => $user->id,
            'name' => 'Dewi Anggraini',
            'phone' => '0812-9911-2233',
            'bike' => 'Shotgun 650',
            'chapter_id' => $this->chapter->id,
            'status' => JoinRequest::STATUS_PENDING,
            'submitted_at' => now(),
        ]);

        $this
            ->actingAs($admin)
            ->post("/admin/join-requests/{$joinRequest->id}/reject", ['note' => 'STNK belum diverifikasi'])
            ->assertRedirect();

        $this->assertDatabaseHas('join_requests', [
            'id' => $joinRequest->id,
            'status' => JoinRequest::STATUS_REJECTED,
        ]);
        $this->assertDatabaseMissing('users', ['id' => $user->id]);
        $this->assertDatabaseCount('members', 0);
    }

    public function test_admin_membuat_akun_login_untuk_member(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $member = Member::create([
            'chapter_id' => $this->chapter->id,
            'name' => 'Andi Saputra',
            'phone' => '0812-3456-7890',
            'bike' => 'Classic 350',
            'member_code' => 'RR-BDG-001',
            'jabatan' => 'member',
            'joined_at' => now()->toDateString(),
        ]);

        $this
            ->actingAs($admin)
            ->post("/admin/riders/{$member->id}/account", [
                'email' => 'andi@royalrecruite.id',
                'password' => 'password-aman',
            ])
            ->assertRedirect();

        $user = User::query()->where('email', 'andi@royalrecruite.id')->first();
        $this->assertNotNull($user);
        $this->assertSame(User::ROLE_MEMBER, $user->role);
        $this->assertSame($user->id, $member->fresh()->user_id);
    }

    public function test_rider_mengaktivasi_rider_pass_setelah_login(): void
    {
        Carbon::setTestNow(Carbon::create(2026, 12, 5));

        $user = User::factory()->create(['role' => User::ROLE_MEMBER]);
        $member = Member::create([
            'user_id' => $user->id,
            'chapter_id' => $this->chapter->id,
            'name' => 'Andi Saputra',
            'phone' => '0812-3456-7890',
            'bike' => 'Classic 350',
            'member_code' => 'RR-BDG-001',
            'joined_at' => now()->toDateString(),
        ]);

        $this
            ->actingAs($user)
            ->post('/rider-pass/activate', [
                'name' => 'Andi Saputra KTP',
                'phone' => '0812-3456-7890',
                'bike' => 'Hunter 350',
                'chapter_id' => $this->chapter->id,
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('membership_cards', [
            'member_id' => $member->id,
            'card_number' => 'RR-BDG-001',
            'status' => 'active',
        ]);
        $this->assertSame(
            '2027-12-05',
            $member->fresh()->cards()->first()->expired_at->toDateString()
        );
        $this->assertSame('Andi Saputra KTP', $member->fresh()->name);
        $this->assertSame('Hunter 350', $member->fresh()->bike);
    }

    public function test_aktivasi_dengan_pindah_chapter_menerbitkan_nomor_member_baru(): void
    {
        $user = User::factory()->create(['role' => User::ROLE_MEMBER]);
        $member = Member::create([
            'user_id' => $user->id,
            'chapter_id' => $this->chapter->id,
            'name' => 'Andi Saputra',
            'phone' => '0812-3456-7890',
            'bike' => 'Classic 350',
            'member_code' => 'RR-BDG-001',
            'joined_at' => now()->toDateString(),
        ]);

        $jakarta = Chapter::create([
            'code' => 'JKT',
            'name' => 'Jakarta',
            'city' => 'Jakarta',
            'region' => 'DKI Jakarta',
            'basecamp' => 'Jakarta',
            'is_active' => true,
        ]);

        $this
            ->actingAs($user)
            ->post('/rider-pass/activate', [
                'name' => 'Andi Saputra',
                'phone' => '0812-3456-7890',
                'bike' => 'Classic 350',
                'chapter_id' => $jakarta->id,
            ])
            ->assertRedirect();

        $this->assertSame('RR-JKT-001', $member->fresh()->member_code);
    }

    public function test_perpanjangan_menambah_satu_tahun_dari_masa_berlaku_aktif(): void
    {
        Carbon::setTestNow(Carbon::create(2026, 12, 5));

        $user = User::factory()->create(['role' => User::ROLE_MEMBER]);
        $member = Member::create([
            'user_id' => $user->id,
            'chapter_id' => $this->chapter->id,
            'name' => 'Andi Saputra',
            'phone' => '0812-3456-7890',
            'bike' => 'Classic 350',
            'member_code' => 'RR-BDG-001',
            'joined_at' => '2026-01-10',
        ]);
        $member->cards()->create([
            'card_number' => 'RR-BDG-001',
            'issued_at' => '2026-01-10',
            'expired_at' => '2027-01-10',
            'status' => 'active',
        ]);

        $this
            ->actingAs($user)
            ->post('/dashboard/membership/renew')
            ->assertRedirect();

        $this->assertSame('2028-01-10', $member->fresh()->cards()->first()->expired_at->toDateString());
    }

    public function test_tamu_tidak_bisa_mengaktivasi_rider_pass(): void
    {
        $this->post('/rider-pass/activate', [
            'name' => 'X',
            'phone' => '0812-0000-0000',
            'bike' => 'Classic 350',
            'chapter_id' => $this->chapter->id,
        ])->assertRedirect(route('login'));
    }

    public function test_pengguna_tanpa_profil_member_tidak_bisa_mengaktivasi(): void
    {
        $user = User::factory()->create(['role' => User::ROLE_MEMBER]);

        $this
            ->actingAs($user)
            ->post('/rider-pass/activate', [
                'name' => 'X',
                'phone' => '0812-0000-0000',
                'bike' => 'Classic 350',
                'chapter_id' => $this->chapter->id,
            ])
            ->assertSessionHas('error');
    }

    public function test_member_dilarang_mengakses_halaman_admin(): void
    {
        $user = User::factory()->create(['role' => User::ROLE_MEMBER]);

        $this->actingAs($user)->get('/admin/approvals')->assertForbidden();
        $this->actingAs($user)->get('/admin/riders')->assertForbidden();
    }

    public function test_halaman_keanggotaan_terrender_dengan_data_seed(): void
    {
        $this->seed();

        $this->get('/')->assertOk()->assertSee('Dapatkan Membership')->assertSee('Kirim Pengajuan');

        $admin = User::query()->where('email', 'admin@royalrecruite.id')->firstOrFail();
        $this->actingAs($admin)
            ->get('/admin/approvals')
            ->assertOk()
            ->assertSee('JR-0001')
            ->assertSee('Fajar Ramadhan');

        $this->actingAs($admin)
            ->get('/admin/riders')
            ->assertOk()
            ->assertSee('RR-BDG-001')
            ->assertSee('Raka Pratama');

        $raka = User::query()->where('email', 'raka@royalrecruite.id')->firstOrFail();
        $this->actingAs($raka)
            ->get('/')
            ->assertOk()
            ->assertSee('RR-BDG-001')
            ->assertSee('Raka Pratama')
            ->assertSee('Perpanjang Membership');
    }
}
