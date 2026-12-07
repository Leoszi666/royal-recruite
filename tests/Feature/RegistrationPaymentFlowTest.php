<?php

namespace Tests\Feature;

use App\Models\Chapter;
use App\Models\Member;
use App\Models\MemberNotice;
use App\Models\RegistrationPayment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Testing\File;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class RegistrationPaymentFlowTest extends TestCase
{
    use RefreshDatabase;

    private Chapter $chapter;

    private User $admin;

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

        $this->admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
    }

    private function proofFile(): File
    {
        return File::fake()->createWithContent(
            'bukti.png',
            base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8z8BQDwAEhQGAhKmMIQAAAABJRU5ErkJggg==')
        );
    }

    private function createMember(User $user, string $memberCode = 'RR-BDG-001'): Member
    {
        return Member::create([
            'user_id' => $user->id,
            'chapter_id' => $this->chapter->id,
            'name' => 'Andi Saputra',
            'phone' => '0812-3456-7890',
            'bike' => 'Classic 350',
            'member_code' => $memberCode,
            'jabatan' => 'member',
            'joined_at' => now()->toDateString(),
        ]);
    }

    private function submitActivation(User $user, array $extra = [])
    {
        return $this->actingAs($user)->post('/rider-pass/activate', array_merge([
            'name' => 'Andi Saputra',
            'phone' => '0812-3456-7890',
            'bike' => 'Classic 350',
            'chapter_id' => $this->chapter->id,
        ], $extra));
    }

    public function test_member_mengunggah_bukti_registrasi_dan_kartu_belum_terbit(): void
    {
        Storage::fake('public');

        $user = User::factory()->create(['role' => User::ROLE_MEMBER]);
        $member = $this->createMember($user);

        $this
            ->submitActivation($user, ['proof' => $this->proofFile()])
            ->assertRedirect(route('home').'#iuran');

        $payment = RegistrationPayment::query()->firstOrFail();
        $this->assertSame(RegistrationPayment::STATUS_PENDING, $payment->status);
        $this->assertSame($member->id, $payment->member_id);
        $this->assertSame(config('royalrecruite.registration_fee'), $payment->amount);
        $this->assertTrue(Storage::disk('public')->exists($payment->proof_path));
        $this->assertDatabaseMissing('membership_cards', ['member_id' => $member->id]);
    }

    public function test_admin_menyetujui_pembayaran_dan_menerbitkan_kartu(): void
    {
        Carbon::setTestNow(Carbon::create(2026, 12, 7));
        Storage::fake('public');

        $user = User::factory()->create(['role' => User::ROLE_MEMBER]);
        $member = $this->createMember($user);

        $this->submitActivation($user, ['proof' => $this->proofFile()])->assertRedirect();

        $payment = RegistrationPayment::query()->firstOrFail();

        $this
            ->actingAs($this->admin)
            ->post("/admin/registration-payments/{$payment->id}/approve")
            ->assertRedirect();

        $this->assertDatabaseHas('membership_cards', [
            'member_id' => $member->id,
            'card_number' => 'RR-BDG-001',
            'status' => 'active',
        ]);
        $this->assertSame(
            '2027-12-07',
            $member->fresh()->cards()->first()->expired_at->toDateString()
        );
        $this->assertSame(RegistrationPayment::STATUS_APPROVED, $payment->fresh()->status);
        $this->assertNotNull($payment->fresh()->decided_at);
        $this->assertDatabaseHas('member_notices', [
            'user_id' => $user->id,
            'type' => MemberNotice::TYPE_REGISTRATION_APPROVED,
        ]);
    }

    public function test_admin_menolak_pembayaran_dengan_catatan_tanpa_menerbitkan_kartu(): void
    {
        Storage::fake('public');

        $user = User::factory()->create(['role' => User::ROLE_MEMBER]);
        $member = $this->createMember($user);

        $this->submitActivation($user, ['proof' => $this->proofFile()])->assertRedirect();

        $payment = RegistrationPayment::query()->firstOrFail();

        $this
            ->actingAs($this->admin)
            ->post("/admin/registration-payments/{$payment->id}/reject", ['note' => 'Bukti tidak jelas'])
            ->assertRedirect();

        $this->assertSame(RegistrationPayment::STATUS_REJECTED, $payment->fresh()->status);
        $this->assertSame('Bukti tidak jelas', $payment->fresh()->note);
        $this->assertNotNull($payment->fresh()->decided_at);
        $this->assertDatabaseMissing('membership_cards', ['member_id' => $member->id]);
        $this->assertDatabaseHas('member_notices', [
            'user_id' => $user->id,
            'type' => MemberNotice::TYPE_REGISTRATION_REJECTED,
        ]);
    }

    public function test_member_bisa_mengunggah_ulang_setelah_penolakan(): void
    {
        Storage::fake('public');

        $user = User::factory()->create(['role' => User::ROLE_MEMBER]);
        $member = $this->createMember($user);

        $this->submitActivation($user, ['proof' => $this->proofFile()])->assertRedirect();

        $payment = RegistrationPayment::query()->firstOrFail();

        $this
            ->actingAs($this->admin)
            ->post("/admin/registration-payments/{$payment->id}/reject", ['note' => 'Nominal kurang'])
            ->assertRedirect();

        // Rejected proofs stay as history; the rider can submit a new one.
        $this
            ->submitActivation($user, ['proof' => $this->proofFile()])
            ->assertRedirect(route('home').'#iuran');

        $this->assertSame(2, RegistrationPayment::query()->where('member_id', $member->id)->count());
        $this->assertSame(1, RegistrationPayment::query()
            ->where('member_id', $member->id)
            ->where('status', RegistrationPayment::STATUS_PENDING)
            ->count());
    }

    public function test_member_tidak_bisa_mengirim_bukti_kedua_selagi_menunggu_verifikasi(): void
    {
        Storage::fake('public');

        $user = User::factory()->create(['role' => User::ROLE_MEMBER]);
        $member = $this->createMember($user);

        $this->submitActivation($user, ['proof' => $this->proofFile()])->assertRedirect();

        $this
            ->submitActivation($user, ['proof' => $this->proofFile()])
            ->assertSessionHas('error');

        $this->assertSame(1, RegistrationPayment::query()->where('member_id', $member->id)->count());
    }

    public function test_member_dengan_kartu_aktif_tidak_bisa_registrasi_ulang(): void
    {
        Storage::fake('public');

        $user = User::factory()->create(['role' => User::ROLE_MEMBER]);
        $member = $this->createMember($user);
        $member->cards()->create([
            'card_number' => 'RR-BDG-001',
            'issued_at' => now(),
            'expired_at' => now()->addYear(),
            'status' => 'active',
        ]);

        $this
            ->submitActivation($user, ['proof' => $this->proofFile()])
            ->assertSessionHas('error');

        $this->assertSame(0, RegistrationPayment::query()->count());
    }

    public function test_admin_melihat_antrian_pembayaran_registrasi(): void
    {
        Storage::fake('public');

        $user = User::factory()->create(['role' => User::ROLE_MEMBER]);
        $this->createMember($user);

        $this->submitActivation($user, ['proof' => $this->proofFile()])->assertRedirect();

        $this
            ->actingAs($this->admin)
            ->get('/admin/approvals')
            ->assertOk()
            ->assertSee('Pembayaran Registrasi')
            ->assertSee('RR-BDG-001')
            ->assertSee('Andi Saputra');
    }

    public function test_pengurus_aktivasi_tanpa_bukti_dan_kartu_langsung_terbit(): void
    {
        Storage::fake('public');

        $member = Member::create([
            'user_id' => $this->admin->id,
            'chapter_id' => $this->chapter->id,
            'name' => 'Pengurus Royal Recruite',
            'phone' => '0812-3456-7890',
            'bike' => 'Classic 350',
            'member_code' => 'RR-BDG-099',
            'jabatan' => 'member',
            'joined_at' => now()->toDateString(),
        ]);

        $this
            ->submitActivation($this->admin)
            ->assertRedirect(route('home').'#iuran');

        $this->assertDatabaseHas('membership_cards', [
            'member_id' => $member->id,
            'card_number' => 'RR-BDG-099',
            'status' => 'active',
        ]);
        $this->assertSame(0, RegistrationPayment::query()->count());
    }
}
