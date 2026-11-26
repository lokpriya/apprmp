<?php

namespace Tests\Feature;

use Database\Seeders\NepalMasterDataSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/**
 * Found 2026-11-26 while writing deploy steps: the upgrade runner seeded
 * NepalMasterDataSeeder, which deleted every NLP-coded local government with FK
 * checks off and recreated it inactive under a new id. Each live site's own
 * municipality is an NLP row (rong = NLP0001, id 1), so one run would have cut it
 * loose from its wards, users and households.
 */
class NepalMasterDataSeederSafetyTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_live_municipality_survives_the_seeder_untouched(): void
    {
        $p = DB::table('provinces')->insertGetId(['name_np' => 'कोशी प्रदेश', 'name_en' => 'Koshi Province', 'code' => 'Koshi']);
        $d = DB::table('districts')->insertGetId(['province_id' => $p, 'name_np' => 'ताप्लेजुङ', 'name_en' => 'Taplejung', 'code' => 'TAP']);
        $lg = DB::table('local_governments')->insertGetId([
            'district_id' => $d, 'name_np' => 'रोङ गाउँपालिका', 'name_en' => 'Rong Rural Municipality',
            'type' => 'rural_municipality', 'code' => 'NLP0001', 'ward_count' => 6, 'is_active' => true,
            'role_permissions' => json_encode(['_known' => []]),
        ]);
        $ward = DB::table('wards')->insertGetId(['local_government_id' => $lg, 'ward_number' => 1]);

        $this->seed(NepalMasterDataSeeder::class);

        $row = DB::table('local_governments')->where('code', 'NLP0001')->first();
        $this->assertSame($lg, (int) $row->id, 'same row, not a recreated one');
        $this->assertSame(1, (int) $row->is_active);
        $this->assertSame(6, (int) $row->ward_count);
        $this->assertSame('रोङ गाउँपालिका', $row->name_np);
        $this->assertNotNull($row->role_permissions, 'settings kept');
        $this->assertSame($lg, (int) DB::table('wards')->where('id', $ward)->value('local_government_id'));
        $this->assertSame(1, DB::table('local_governments')->where('code', 'NLP0001')->count());
        $this->assertGreaterThan(700, DB::table('local_governments')->where('code', 'like', 'NLP%')->count(),
            'the missing reference rows are still added');
    }
}
