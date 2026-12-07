<?php

namespace Tests\Feature;

use App\Models\Chapter;
use App\Models\Member;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminRiderJabatanTest extends TestCase
{
    use RefreshDatabase;

    private Chapter $chapter;

    private Chapter $otherChapter;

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

        $this->otherChapter = Chapter::firstOrCreate(
            ['code' => 'JKT'],
            [
                'name' => 'Jakarta',
                'city' => 'Jakarta',
                'region' => 'DKI Jakarta',
                'basecamp' => 'Kemang Timur Pitstop',
                'is_active' => true,
            ]
        );

        $this->admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
    }

    private function createMember(string $name, string $jabatan = 'member', ?Chapter $chapter = null): Member
    {
        return Member::create([
            'chapter_id' => ($chapter ?? $this->chapter)->id,
            'name' => $name,
            'phone' => '0812-0000-0000',
            'bike' => 'Classic 350',
            'member_code' => 'RR-TEST-'.uniqid(),
            'jabatan' => $jabatan,
            'joined_at' => now()->toDateString(),
        ]);
    }

    public function test_ketua_chapter_hanya_satu_per_chapter(): void
    {
        $this->createMember('Raka Pratama', 'ketua_chapter');
        $rider = $this->createMember('Bima Nugraha');

        $this
            ->actingAs($this->admin)
            ->patch("/admin/riders/{$rider->id}", ['jabatan' => 'ketua_chapter'])
            ->assertSessionHasErrors('jabatan');

        $this->assertSame('member', $rider->fresh()->jabatan);
    }

    public function test_wakil_ketua_hanya_satu_per_chapter(): void
    {
        $this->createMember('Yoga Saputra', 'wakil_ketua');
        $rider = $this->createMember('Reza Fahlevi');

        $this
            ->actingAs($this->admin)
            ->patch("/admin/riders/{$rider->id}", ['jabatan' => 'wakil_ketua'])
            ->assertSessionHasErrors('jabatan');

        $this->assertSame('member', $rider->fresh()->jabatan);
    }

    public function test_member_tetap_bisa_menyimpan_jabatan_sama(): void
    {
        $ketua = $this->createMember('Raka Pratama', 'ketua_chapter');

        $this
            ->actingAs($this->admin)
            ->patch("/admin/riders/{$ketua->id}", ['jabatan' => 'ketua_chapter'])
            ->assertRedirect()
            ->assertSessionHas('status');

        $this->assertSame('ketua_chapter', $ketua->fresh()->jabatan);
    }

    public function test_jabatan_non_struktural_tidak_dibatasi(): void
    {
        $this->createMember('Iwan Setiawan', 'road_captain');
        $rider = $this->createMember('Farel Ramadhan');

        $this
            ->actingAs($this->admin)
            ->patch("/admin/riders/{$rider->id}", ['jabatan' => 'road_captain'])
            ->assertRedirect()
            ->assertSessionHas('status');

        $this->assertSame('road_captain', $rider->fresh()->jabatan);
    }

    public function test_batas_satu_ketua_berlaku_per_chapter(): void
    {
        $this->createMember('Raka Pratama', 'ketua_chapter', $this->chapter);
        $rider = $this->createMember('Doni Hermawan', 'member', $this->otherChapter);

        $this
            ->actingAs($this->admin)
            ->patch("/admin/riders/{$rider->id}", ['jabatan' => 'ketua_chapter'])
            ->assertRedirect()
            ->assertSessionHas('status');

        $this->assertSame('ketua_chapter', $rider->fresh()->jabatan);
    }
}
