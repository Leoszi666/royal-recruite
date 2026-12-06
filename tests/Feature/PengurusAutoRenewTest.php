<?php

namespace Tests\Feature;

use App\Models\Chapter;
use App\Models\Member;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Testing\File;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class PengurusAutoRenewTest extends TestCase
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

    private function createMember(User $user, string $code): Member
    {
        return Member::create([
            'user_id' => $user->id,
            'chapter_id' => $this->chapter->id,
            'name' => 'Andi Saputra',
            'phone' => '0812-3456-7890',
            'bike' => 'Classic 350',
            'member_code' => $code,
            'joined_at' => '2026-01-10',
        ]);
    }

    public function test_pengurus_melihat_perpanjangan_otomatis_dan_tanpa_tombol_perpanjang(): void
    {
        Carbon::setTestNow(Carbon::create(2026, 12, 6));

        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $member = $this->createMember($admin, 'RN-ADM-01');
        $card = $member->cards()->create([
            'card_number' => 'RN-ADM-01',
            'issued_at' => '2026-01-10',
            'expired_at' => '2027-12-06',
            'status' => 'active',
        ]);

        $this->actingAs($admin)->get('/')->assertOk()
            ->assertSee('Perpanjangan Otomatis')
            ->assertDontSee('Perpanjang 1 Tahun');

        // A far from expiry card stays untouched and no notice is made.
        $card->refresh();
        $this->assertSame('2027-12-06', $card->expired_at->toDateString());
        $this->assertDatabaseCount('member_notices', 0);
    }

    public function test_kartu_pengurus_mau_lunas_diperpanjang_otomatis(): void
    {
        Carbon::setTestNow(Carbon::create(2026, 12, 6));

        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $member = $this->createMember($admin, 'RN-ADM-01');
        $card = $member->cards()->create([
            'card_number' => 'RN-ADM-01',
            'issued_at' => '2026-01-10',
            'expired_at' => '2026-12-20',
            'status' => 'active',
        ]);

        $this->actingAs($admin)->get('/')->assertOk();

        // Still valid, so the new term extends from the old expiry date.
        $card->refresh();
        $this->assertSame('2027-12-20', $card->expired_at->toDateString());
        $this->assertSame('active', $card->status);
        $this->assertDatabaseHas('member_notices', [
            'user_id' => $admin->id,
            'type' => 'renewal_auto',
        ]);

        $this->get('/')->assertOk()
            ->assertSee('diperpanjang otomatis hingga 20 December 2027');
    }

    public function test_kartu_pengurus_yang_sudah_lunas_diperpanjang_dari_hari_ini(): void
    {
        Carbon::setTestNow(Carbon::create(2026, 12, 6));

        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $member = $this->createMember($admin, 'RN-ADM-01');
        $card = $member->cards()->create([
            'card_number' => 'RN-ADM-01',
            'issued_at' => '2025-01-10',
            'expired_at' => '2026-12-01',
            'status' => 'active',
        ]);

        $this->actingAs($admin)->get('/')->assertOk();

        // A lapsed card starts its new term from today.
        $card->refresh();
        $this->assertSame('2027-12-06', $card->expired_at->toDateString());
        $this->assertSame('active', $card->status);
    }

    public function test_member_biasa_tidak_menerima_perpanjangan_otomatis(): void
    {
        Carbon::setTestNow(Carbon::create(2026, 12, 6));

        $user = User::factory()->create(['role' => User::ROLE_MEMBER]);
        $member = $this->createMember($user, 'RR-BDG-002');
        $card = $member->cards()->create([
            'card_number' => 'RR-BDG-002',
            'issued_at' => '2026-01-10',
            'expired_at' => '2026-12-20',
            'status' => 'active',
        ]);

        $this->actingAs($user)->get('/')->assertOk()
            ->assertSee('Perpanjang 1 Tahun')
            ->assertDontSee('Perpanjangan Otomatis');

        $card->refresh();
        $this->assertSame('2026-12-20', $card->expired_at->toDateString());
        $this->assertDatabaseCount('member_notices', 0);
    }

    public function test_pengurus_tidak_dapat_mengajukan_bukti_perpanjangan(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $member = $this->createMember($admin, 'RN-ADM-01');
        $member->cards()->create([
            'card_number' => 'RN-ADM-01',
            'issued_at' => '2026-01-10',
            'expired_at' => '2027-01-10',
            'status' => 'active',
        ]);

        $proof = File::fake()->createWithContent(
            'bukti.png',
            base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8z8BQDwAEhQGAhKmMIQAAAABJRU5ErkJggg==')
        );

        $this->actingAs($admin)
            ->post('/dashboard/membership/renewal', ['proof' => $proof])
            ->assertRedirect()
            ->assertSessionHas('error', 'Perpanjangan pengurus diproses otomatis oleh sistem.');

        $this->assertDatabaseCount('renewal_requests', 0);
    }
}
