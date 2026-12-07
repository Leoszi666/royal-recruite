<?php

namespace Database\Seeders;

use App\Models\Chapter;
use App\Models\JoinRequest;
use App\Models\Member;
use App\Models\MembershipCard;
use App\Models\RegistrationPayment;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class UserAndMemberSeeder extends Seeder
{
    public function run(): void
    {
        $chapters = Chapter::query()->whereIn('code', ['BDG', 'JKT', 'YGY', 'BAL'])->get()->keyBy('code');

        // Admin account. It links to member profile RN-ADM-01.
        // The profile stays a plain member: users.role=admin grants the
        // admin dashboard, and BDG already has its one allowed ketua.
        $admin = User::create([
            'name' => 'Pengurus Royal Recruite',
            'email' => 'admin@royalrecruite.id',
            'password' => 'password',
            'phone' => '0811-1000-0001',
            'role' => User::ROLE_ADMIN,
            'approved_at' => now(),
        ]);

        $this->createMember($admin, $chapters['BDG'], 'Pengurus Royal Recruite', 'Bullet 350', 'RN-ADM-01', 'member', '2024-08-17', '2026-01-01', '2027-01-01');

        // 24 sample riders: 6 per chapter, one per jabatan so every
        // chapter has a complete hierarchy. Member codes follow
        // RR-{CODE}-{SEQ} in chapter order.
        $riders = [
            // Bandung
            ['code' => 'BDG', 'name' => 'Raka Pratama', 'bike' => 'Classic 350', 'phone' => '0813-2219-4405', 'jabatan' => 'ketua_chapter', 'joined' => '2025-02-10', 'email' => 'raka@royalrecruite.id', 'issued' => '2026-01-10', 'expired' => '2027-01-10'],
            ['code' => 'BDG', 'name' => 'Bima Santoso', 'bike' => 'Meteor 350', 'phone' => '0819-1028-3349', 'jabatan' => 'road_captain', 'joined' => '2025-03-21', 'email' => 'bima@royalrecruite.id', 'issued' => '2026-01-10', 'expired' => '2027-01-10'],
            ['code' => 'BDG', 'name' => 'Yoga Permadi', 'bike' => 'Guerrilla 450', 'phone' => '0813-7745-2019', 'jabatan' => 'wakil_ketua', 'joined' => '2025-03-02', 'email' => 'yoga@royalrecruite.id', 'issued' => '2026-01-10', 'expired' => '2027-01-10'],
            ['code' => 'BDG', 'name' => 'Reza Firmansyah', 'bike' => 'Hunter 350', 'phone' => '0819-6637-8842', 'jabatan' => 'sweeper', 'joined' => '2025-04-18', 'email' => 'reza@royalrecruite.id', 'issued' => '2026-01-10', 'expired' => '2027-01-10'],
            ['code' => 'BDG', 'name' => 'Iwan Kurniawan', 'bike' => 'Bullet 350', 'phone' => '0821-3358-7710', 'jabatan' => 'mekanik', 'joined' => '2025-05-09', 'email' => 'iwan@royalrecruite.id', 'issued' => '2026-01-10', 'expired' => '2027-01-10'],
            ['code' => 'BDG', 'name' => 'Farel Abdillah', 'bike' => 'Classic 350', 'phone' => '0812-9904-6673', 'jabatan' => 'member', 'joined' => '2025-08-14', 'email' => 'farel@royalrecruite.id', 'issued' => '2026-01-10', 'expired' => '2027-01-10'],
            // Jakarta
            ['code' => 'JKT', 'name' => 'Dimas Mahendra', 'bike' => 'Interceptor 650', 'phone' => '0811-9420-1182', 'jabatan' => 'member', 'joined' => '2025-01-18', 'email' => 'dimas@royalrecruite.id', 'issued' => '2026-01-12', 'expired' => '2027-01-12'],
            ['code' => 'JKT', 'name' => 'Nadia Kusuma', 'bike' => 'Hunter 350', 'phone' => '0812-8840-2190', 'jabatan' => 'wakil_ketua', 'joined' => '2025-06-02', 'email' => 'nadia@royalrecruite.id', 'issued' => '2026-01-12', 'expired' => '2027-01-12'],
            ['code' => 'JKT', 'name' => 'Arif Wibisono', 'bike' => 'Super Meteor 650', 'phone' => '0811-5523-8096', 'jabatan' => 'ketua_chapter', 'joined' => '2025-01-25', 'email' => 'arif@royalrecruite.id', 'issued' => '2026-01-12', 'expired' => '2027-01-12'],
            ['code' => 'JKT', 'name' => 'Satria Halim', 'bike' => 'Interceptor 650', 'phone' => '0812-3347-9950', 'jabatan' => 'road_captain', 'joined' => '2025-02-17', 'email' => 'satria@royalrecruite.id', 'issued' => '2026-01-12', 'expired' => '2027-01-12'],
            ['code' => 'JKT', 'name' => 'Tomi Susanto', 'bike' => 'Bullet 350', 'phone' => '0813-8876-1124', 'jabatan' => 'mekanik', 'joined' => '2025-04-05', 'email' => 'tomi@royalrecruite.id', 'issued' => '2026-01-12', 'expired' => '2027-01-12'],
            ['code' => 'JKT', 'name' => 'Hendra Wijaya', 'bike' => 'Meteor 350', 'phone' => '0819-4458-3371', 'jabatan' => 'sweeper', 'joined' => '2025-05-23', 'email' => 'hendra@royalrecruite.id', 'issued' => '2026-01-12', 'expired' => '2027-01-12'],
            // Yogyakarta
            ['code' => 'YGY', 'name' => 'Aditya Nugroho', 'bike' => 'Bullet 350', 'phone' => '0857-2910-6632', 'jabatan' => 'wakil_ketua', 'joined' => '2025-04-11', 'email' => 'aditya@royalrecruite.id', 'issued' => '2026-01-15', 'expired' => '2027-01-15'],
            ['code' => 'YGY', 'name' => 'Bagas Wibowo', 'bike' => 'Classic 350', 'phone' => '0856-4312-9081', 'jabatan' => 'sweeper', 'joined' => '2025-05-25', 'email' => 'bagas@royalrecruite.id', 'issued' => '2026-01-15', 'expired' => '2027-01-15'],
            ['code' => 'YGY', 'name' => 'Dwi Cahyono', 'bike' => 'Classic 350', 'phone' => '0857-1129-4478', 'jabatan' => 'ketua_chapter', 'joined' => '2025-01-20', 'email' => 'dwi@royalrecruite.id', 'issued' => '2026-01-15', 'expired' => '2027-01-15'],
            ['code' => 'YGY', 'name' => 'Rangga Saputra', 'bike' => 'Himalayan 450', 'phone' => '0856-7734-2215', 'jabatan' => 'road_captain', 'joined' => '2025-03-08', 'email' => 'rangga@royalrecruite.id', 'issued' => '2026-01-15', 'expired' => '2027-01-15'],
            ['code' => 'YGY', 'name' => 'Slamet Riyadi', 'bike' => 'Bullet 350', 'phone' => '0857-9961-3340', 'jabatan' => 'mekanik', 'joined' => '2025-04-29', 'email' => 'slamet@royalrecruite.id', 'issued' => '2026-01-15', 'expired' => '2027-01-15'],
            ['code' => 'YGY', 'name' => 'Bayu Aji', 'bike' => 'Hunter 350', 'phone' => '0813-2286-5594', 'jabatan' => 'member', 'joined' => '2025-07-12', 'email' => 'bayu@royalrecruite.id', 'issued' => '2026-01-15', 'expired' => '2027-01-15'],
            // Bali
            ['code' => 'BAL', 'name' => 'Putu Arya', 'bike' => 'Himalayan 450', 'phone' => '0818-0552-9104', 'jabatan' => 'mekanik', 'joined' => '2025-07-30', 'email' => 'putu@royalrecruite.id', 'issued' => '2026-02-01', 'expired' => '2027-02-01'],
            ['code' => 'BAL', 'name' => 'Gede Mahesa', 'bike' => 'Super Meteor 650', 'phone' => '0817-9901-3321', 'jabatan' => 'member', 'joined' => '2024-12-15', 'email' => 'gede@royalrecruite.id', 'issued' => '2025-01-15', 'expired' => '2026-01-15'],
            ['code' => 'BAL', 'name' => 'Wayan Sudira', 'bike' => 'Classic 350', 'phone' => '0818-6693-7702', 'jabatan' => 'ketua_chapter', 'joined' => '2024-12-20', 'email' => 'wayan@royalrecruite.id', 'issued' => '2026-02-01', 'expired' => '2027-02-01'],
            ['code' => 'BAL', 'name' => 'Made Wirawan', 'bike' => 'Guerrilla 450', 'phone' => '0817-2251-8849', 'jabatan' => 'wakil_ketua', 'joined' => '2025-01-11', 'email' => 'made@royalrecruite.id', 'issued' => '2026-02-01', 'expired' => '2027-02-01'],
            ['code' => 'BAL', 'name' => 'Komang Adnyana', 'bike' => 'Shotgun 650', 'phone' => '0818-9937-4416', 'jabatan' => 'road_captain', 'joined' => '2025-02-27', 'email' => 'komang@royalrecruite.id', 'issued' => '2026-02-01', 'expired' => '2027-02-01'],
            ['code' => 'BAL', 'name' => 'Agus Devayana', 'bike' => 'Meteor 350', 'phone' => '0817-6614-2295', 'jabatan' => 'sweeper', 'joined' => '2025-03-16', 'email' => 'agus@royalrecruite.id', 'issued' => '2026-02-01', 'expired' => '2027-02-01'],
        ];

        $sequence = [];

        foreach ($riders as $rider) {
            $code = $rider['code'];
            $sequence[$code] = ($sequence[$code] ?? 0) + 1;

            $user = User::create([
                'name' => $rider['name'],
                'email' => $rider['email'],
                'password' => 'password',
                'phone' => $rider['phone'],
                'role' => User::ROLE_MEMBER,
                'approved_at' => now(),
            ]);

            $memberCode = sprintf('RR-%s-%03d', $code, $sequence[$code]);
            $this->createMember($user, $chapters[$code], $rider['name'], $rider['bike'], $memberCode, $rider['jabatan'], $rider['joined'], $rider['issued'], $rider['expired']);
        }

        // Demo rider whose join request was approved but whose registration
        // payment still waits for verification: no card is issued yet and
        // the admin approval queue has one entry to decide on.
        $candra = User::create([
            'name' => 'Candra Dwiputra',
            'email' => 'candra@royalrecruite.id',
            'password' => 'password',
            'phone' => '0813-4455-8812',
            'role' => User::ROLE_MEMBER,
            'approved_at' => now(),
        ]);

        $candraMember = Member::create([
            'user_id' => $candra->id,
            'chapter_id' => $chapters['BDG']->id,
            'name' => 'Candra Dwiputra',
            'phone' => $candra->phone,
            'bike' => 'Hunter 350',
            'member_code' => 'RR-BDG-007',
            'jabatan' => 'member',
            'joined_at' => now()->toDateString(),
        ]);

        // The demo proof reuses the public QRIS image so the admin
        // "Lihat Bukti" link opens a real file.
        if (! Storage::disk('public')->exists('registrations/demo-candra.png')) {
            Storage::disk('public')->put(
                'registrations/demo-candra.png',
                file_get_contents(public_path('assets/payment-qr.png'))
            );
        }

        RegistrationPayment::create([
            'member_id' => $candraMember->id,
            'amount' => config('royalrecruite.registration_fee'),
            'proof_path' => 'registrations/demo-candra.png',
            'status' => RegistrationPayment::STATUS_PENDING,
        ]);

        // Sample pending approval queue.
        JoinRequest::create([
            'request_code' => 'JR-0001',
            'name' => 'Fajar Ramadhan',
            'phone' => '0813-5566-7788',
            'bike' => 'Guerrilla 450',
            'chapter_id' => $chapters['BDG']->id,
            'status' => JoinRequest::STATUS_PENDING,
            'submitted_at' => now()->subHours(5),
        ]);

        JoinRequest::create([
            'request_code' => 'JR-0002',
            'name' => 'Cindy Halim',
            'phone' => '0812-9911-2233',
            'bike' => 'Shotgun 650',
            'chapter_id' => $chapters['JKT']->id,
            'status' => JoinRequest::STATUS_PENDING,
            'submitted_at' => now()->subDays(1),
        ]);
    }

    private function createMember(User $user, Chapter $chapter, string $name, string $bike, string $memberCode, string $jabatan, string $joinedAt, string $issuedAt, string $expiredAt): Member
    {
        $member = Member::create([
            'user_id' => $user->id,
            'chapter_id' => $chapter->id,
            'name' => $name,
            'phone' => $user->phone,
            'bike' => $bike,
            'member_code' => $memberCode,
            'jabatan' => $jabatan,
            'joined_at' => $joinedAt,
        ]);

        MembershipCard::create([
            'member_id' => $member->id,
            'card_number' => $memberCode,
            'issued_at' => $issuedAt,
            'expired_at' => $expiredAt,
            'status' => 'active',
        ]);

        return $member;
    }
}
