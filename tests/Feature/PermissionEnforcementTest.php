<?php

namespace Tests\Feature;

use App\Models\User;
use App\Support\RolePermissions;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/**
 * भूमिका अनुमति, option A (2026-11-26): every switch on the page is enforced.
 * Until 1.10.0, 28 of the 58 switches did nothing — routes were decided by
 * hard-coded roles alone. The role is now the ceiling and the switch narrows it.
 */
class PermissionEnforcementTest extends TestCase
{
    use RefreshDatabase;

    private int $lgId;
    private int $ward;

    protected function setUp(): void
    {
        parent::setUp();
        $p = DB::table('provinces')->insertGetId(['name_np' => 'प', 'name_en' => 'P', 'code' => 'PE1']);
        $d = DB::table('districts')->insertGetId(['province_id' => $p, 'name_np' => 'ज', 'name_en' => 'D', 'code' => 'PE1']);
        $this->lgId = DB::table('local_governments')->insertGetId([
            'district_id' => $d, 'name_np' => 'ग', 'name_en' => 'LG', 'type' => 'rural_municipality', 'code' => 'PE1', 'is_active' => true,
        ]);
        $this->ward = DB::table('wards')->insertGetId(['local_government_id' => $this->lgId, 'ward_number' => 1]);
    }

    private function user(string $role): User
    {
        $u = User::create(['name' => "$role user", 'email' => uniqid($role, true) . '@x.test', 'password' => bcrypt('secret-pass-1'),
            'role' => $role, 'local_government_id' => $this->lgId, 'is_active' => true]);
        DB::table('user_ward_assignments')->insert(['user_id' => $u->id, 'ward_id' => $this->ward]);
        return $u->fresh();
    }

    /** Save a role's list the way the permission page does: defaults minus $revoke. */
    private function revoke(string $role, array $revoke): void
    {
        $this->actingAs($this->user('super_admin'))->withoutMiddleware([
            \App\Http\Middleware\CheckLicense::class, \App\Http\Middleware\RequireTwoFactor::class,
        ])->patch('/admin/role-permissions', [
            'role'        => $role,
            'permissions' => array_values(array_diff(RolePermissions::defaults()[$role], $revoke)),
        ])->assertRedirect();
    }

    private function as(User $u)
    {
        return $this->actingAs($u->fresh())->withoutMiddleware([
            \App\Http\Middleware\CheckLicense::class, \App\Http\Middleware\RequireTwoFactor::class,
        ]);
    }

    // ── the switches that used to do nothing ─────────────────────────────────

    public function test_unticking_users_view_closes_the_users_page(): void
    {
        $admin = $this->user('municipal_admin');
        $this->as($admin)->get('/admin/users')->assertOk();

        $this->revoke('municipal_admin', ['users.view']);
        $this->as($admin)->get('/admin/users')->assertForbidden();
        $this->as($admin)->get('/admin/ward-assignments')->assertForbidden();
    }

    public function test_unticking_users_reset_password_blocks_only_that_action(): void
    {
        $admin  = $this->user('municipal_admin');
        $target = $this->user('enumerator');
        $this->revoke('municipal_admin', ['users.reset_password']);

        $this->as($admin)->patch("/admin/users/{$target->id}/reset-password", ['password' => 'NewPass-123', 'password_confirmation' => 'NewPass-123'])
            ->assertForbidden();
        $this->as($admin)->get('/admin/users')->assertOk();
    }

    public function test_review_queue_action_needs_the_review_switch_and_the_record_switch(): void
    {
        $reviewer = $this->user('ward_reviewer');
        $hh = DB::table('households')->insertGetId(['unique_code' => 'HH-PE-1', 'ward_id' => $this->ward,
            'respondent_name' => 'क', 'status' => 'submitted', 'created_at' => now(), 'updated_at' => now()]);

        $this->revoke('ward_reviewer', ['review.approve']);
        $this->as($reviewer)->patch("/review/households/{$hh}/approve")->assertForbidden();
        $this->assertSame('submitted', DB::table('households')->where('id', $hh)->value('status'));
    }

    public function test_a_reviewer_without_review_view_lands_on_the_household_list(): void
    {
        $reviewer = $this->user('ward_reviewer');
        $this->as($reviewer)->get('/dashboard')->assertRedirect(route('review.index'));

        $this->revoke('ward_reviewer', ['review.view']);
        $this->as($reviewer)->get('/review')->assertForbidden();
        $this->as($reviewer)->get('/dashboard')->assertRedirect(route('households.index'));
    }

    public function test_unticking_create_closes_the_form_and_hides_it_from_the_menu(): void
    {
        $enum = $this->user('enumerator');
        $this->revoke('enumerator', ['households.create']);

        $this->as($enum)->get('/households/create')->assertForbidden();
        $page = $this->as($enum)->get('/households');
        $page->assertOk();
        $perms = $page->getOriginalContent()->getData()['page']['props']['auth']['perms'];
        $this->assertNotContains('households.create', $perms);
        $this->assertContains('households.view', $perms);
    }

    public function test_google_sync_apply_and_import_follow_their_switches(): void
    {
        $admin = $this->user('municipal_admin');
        $this->revoke('municipal_admin', ['google_sync.apply', 'import.households', 'reports.export']);

        $this->as($admin)->post('/admin/google-sync/apply')->assertForbidden();
        $this->as($admin)->get('/admin/bulk-import')->assertForbidden();
        $this->as($admin)->get('/admin/data-export')->assertForbidden();
        $this->as($admin)->get('/admin/progress')->assertOk();
    }

    // ── settings: one switch per tab ─────────────────────────────────────────

    public function test_each_settings_tab_is_its_own_switch(): void
    {
        $admin = $this->user('municipal_admin');
        $this->revoke('municipal_admin', ['settings.wards']);

        $this->as($admin)->post('/admin/settings/wards', ['ward_number' => 9])->assertForbidden();
        $this->assertSame(0, DB::table('wards')->where('ward_number', 9)->count());
        $this->as($admin)->get('/admin/settings')->assertOk();
    }

    public function test_settings_page_is_closed_with_no_settings_switch_at_all(): void
    {
        $admin = $this->user('municipal_admin');
        $this->revoke('municipal_admin', RolePermissions::SETTINGS_PAGE);

        $this->as($admin)->get('/admin/settings')->assertForbidden();
    }

    public function test_settings_import_refuses_a_section_the_role_may_not_edit(): void
    {
        $admin = $this->user('municipal_admin');
        $this->revoke('municipal_admin', ['settings.employees']);

        $file = \Illuminate\Http\UploadedFile::fake()->createWithContent('s.json', json_encode(['version' => 1, 'employees' => []]));
        $this->as($admin)->post('/admin/settings/import', ['file' => $file, 'sections' => ['employees']])
            ->assertSessionHasErrors('sections');
    }

    // ── the ceiling ──────────────────────────────────────────────────────────

    public function test_a_saved_list_can_never_lift_a_role_above_its_ceiling(): void
    {
        $saved = ['enumerator' => ['households.view', 'households.publish', 'users.delete'], '_known' => RolePermissions::allPermissions()];

        $this->assertSame(['households.view'], RolePermissions::effective('enumerator', $saved));
    }

    public function test_saving_drops_switches_beyond_the_ceiling_and_never_saves_super_admin(): void
    {
        $super = $this->user('super_admin');
        $http  = $this->as($super);

        $http->patch('/admin/role-permissions', ['role' => 'enumerator', 'permissions' => ['households.view', 'households.publish']])
            ->assertRedirect();
        $saved = json_decode(DB::table('local_governments')->where('id', $this->lgId)->value('role_permissions'), true);
        $this->assertSame(['households.view'], $saved['enumerator']);

        $http->patch('/admin/role-permissions', ['role' => 'super_admin', 'permissions' => []])->assertSessionHasErrors('role');
    }

    public function test_defaults_sit_inside_each_roles_ceiling(): void
    {
        foreach (RolePermissions::defaults() as $role => $perms) {
            $this->assertSame([], array_values(array_diff($perms, RolePermissions::ceiling($role))), "$role default beyond ceiling");
        }
    }

    /**
     * The regression guard for option A: a switch any role can be given must be
     * checked somewhere. If someone adds a permission without wiring it, this fails.
     */
    public function test_every_grantable_switch_is_checked_somewhere(): void
    {
        $code = file_get_contents(base_path('routes/web.php'));
        foreach (new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator(app_path())) as $f) {
            if ($f->isFile() && $f->getExtension() === 'php' && !str_ends_with($f->getPathname(), 'RolePermissions.php')) {
                $code .= file_get_contents($f->getPathname());
            }
        }

        $grantable = [];
        foreach (RolePermissions::roles() as $r) {
            if ($r['name'] !== 'super_admin') $grantable = array_merge($grantable, RolePermissions::ceiling($r['name']));
        }

        // quoted as 'x.y' or inside a perm:… list
        $unchecked = array_values(array_filter(array_unique($grantable), fn ($p) =>
            !preg_match('/[\'":|,]' . preg_quote($p, '/') . '[\'"|,]/', $code)
        ));
        $this->assertSame([], $unchecked, 'These switches are never checked: ' . implode(', ', $unchecked));
    }
}
