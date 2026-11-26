<?php
/**
 * Verify a deploy ZIP by CONTENT before uploading it.
 *
 *   php deploy/verify-zip.php aamchowk-deploy.zip
 *   php deploy/verify-zip.php aamchowk-deploy.zip --target=aamchowk
 *
 * Why this exists: on 12 September 2026 the ZIPs shipped were built at 06:31
 * while the fixes they were supposed to carry were committed at 13:52 and
 * 14:10. Nothing in the process caught it, and a deploy went out without the
 * fixes. A ZIP's timestamp says when it was zipped, not what is inside it.
 *
 * Structural checks below are permanent. RELEASE_CHECKS is per release: replace
 * it each time with a few strings that exist only in the commits being shipped.
 * Vue changes are checked twice — once in the source and once inside the built
 * bundle, because forgetting `npm run build` produces a ZIP whose source is
 * right and whose behaviour is not.
 *
 * Exit code 0 = safe to upload, 1 = do not upload.
 */

// ── Per-release checks — edit these for each deploy ──────────────────────────
// Release of 2026-09-22: ee0558e health mapping, 21b2974 ward scoping,
// d82af2d pagination + institution filters.
const RELEASE_CHECKS = [
    'app/Services/GoogleSheetsSyncService.php'              => ['extractHealthData', 'हो अथवा छ'],
    'app/Console/Commands/BackfillHealthSection.php'        => ['health:backfill'],
    'database/seeders/FixCorruptedSurveyOptionsSeeder.php'  => ["'hospital'"],
    'app/Support/ScopesWardAccess.php'                      => ['wardRule', 'selectableWards'],
    'app/Http/Controllers/HouseholdController.php'          => ['ScopesWardAccess', 'wardRule('],
    'app/Http/Controllers/InstitutionController.php'        => ['ScopesWardAccess', 'settlement_id'],
    'app/Support/InertiaPaginator.php'                      => ['last_page'],
    'app/Http/Controllers/ReviewController.php'             => ['InertiaPaginator::format'],
    'app/Http/Controllers/Admin/PublishQueueController.php' => ['InertiaPaginator::format'],
    'resources/js/pages/Institutions/Index.vue'             => ['visibleSettlements'],
    'resources/js/pages/Households/Form.vue'                => ['hasSingleWard'],
    'deploy/run-health.php'                                 => ['health:backfill'],
    // ── 8fba0ca + 767f2c9  health facility report ────────────────────────────
    'app/Http/Controllers/Public/InstitutionReportController.php'
        => ['HEALTH_INSTITUTION_TYPES', 'facilities_with_detail'],
    'resources/js/pages/Public/InstitutionReports/Show.vue' => ['healthDetailMissing'],
    'resources/js/i18n/ne.js'                               => ['healthDetailMissingTitle'],
    // ── 1.8.0  one-file updater (must reach every site via this full ZIP) ────
    'VERSION'                                               => ['1.10.1'],
    'config/updates.php'                                    => ["'public_key' => 'lcQX"],
    'app/Services/Updates/UpdateApplier.php'                => ['stepSwap'],
    'app/Http/Controllers/Admin/SystemUpdateController.php' => ['setMaintenance', 'recordFromState'],
    'routes/web.php'                                        => ["Route::middleware('password.confirm')", 'system-update/step'],
    'database/migrations/2026_10_10_000001_create_system_updates_table.php' => ['system_updates'],
    // ── 1.8.1  सदस्य खोज member search ───────────────────────────────────────
    'app/Http/Controllers/MemberSearchController.php'       => ['members.search_all_wards', 'settlement_id'],
    'app/Support/RolePermissions.php'                       => ['INTRODUCED_LATER', 'forSaving'],
    'public/manifest.webmanifest'                           => ['/member-search'],
    // ── 1.8.2  permission audit fixes ────────────────────────────────────────
    'app/Http/Controllers/Admin/UserController.php'         => ['guardTarget'],
    'app/Support/GuardsSettingsLock.php'                    => ['abortIfSettingsLocked'],
    'app/Http/Controllers/BusinessController.php'           => ['public function destroy', '$memberWardId'],
    'resources/js/utils/escapeHtml.js'                      => ['highlightHtml'],
    // ── 1.8.3  update page fix + institution empty counts ───────────────────
    'resources/js/pages/Admin/SystemUpdate.vue'              => ['import axios from', 'describeForeignReply', 'isHistory'],
    'app/Services/InstitutionService.php'                   => ['forNewRow'],
    // ── 1.9.0  श्रमदान module, phases 1+2 (off by default) ──────────────────
    'app/Support/Modules.php'                               => ['SHRAMDAAN'],
    'app/Support/BsDate.php'                                => ['fiscalYear', 'ENCODED_MONTH_LENGTHS'],
    'app/Http/Controllers/ShramdaanController.php'          => ['storeEntry', 'authorizeHousehold'],
    'app/Http/Controllers/ShramdaanManageController.php'    => ['updateCoordinatorToles'],
    'database/migrations/2026_11_02_000004_create_shramdaan_tables.php' => ['shramdaan_entries'],
    'routes/web.php'                                        => ['module:shramdaan'],
    // ── 1.9.2  श्रमदान verification + reports; Excel formula-injection fix ───
    'app/Http/Controllers/ShramdaanReviewController.php'    => ['nobody verifies an entry they entered', 'shramdaan_export'],
    'app/Exports/ShramdaanExport.php'                       => ['WithMultipleSheets'],
    'app/Providers/AppServiceProvider.php'                  => ['excel.value_binder.default'],
    // ── 1.10.0  भूमिका अनुमति option A — every switch enforced ──────────────
    'app/Http/Middleware/RequirePermission.php'             => ['explode(\'|\''],
    'app/Support/RolePermissions.php'                       => ['function ceiling', 'SETTINGS_PAGE'],
    'bootstrap/app.php'                                     => ["'perm'"],
    'app/Livewire/Admin/BulkImport.php'                     => ['public function boot', "hasPermission('import.households')"],
    // ── 1.10.1  seeder can no longer delete the live municipality ───────────
    'database/seeders/NepalMasterDataSeeder.php'            => ['Wards exist — live database', 'LocalGovernment::firstOrCreate('],
];

/** Strings that must appear in the COMPILED bundle, proving npm run build ran. */
const BUILT_BUNDLE_CHECKS = [
    'सबै टोल'                                      => 'institution tole filter',
    'तपाईंलाई तोकिएको वडा'                        => 'single-ward auto-select hint',
    'संस्थाको विस्तृत विवरण अभिलेख भएको छैन'      => 'health "not recorded" notice',
    'प्रणाली अद्यावधिक'                            => 'system update page',
    'टोलका सबै घरधुरी हेर्नुहोस्'                 => 'member search with tole filter',
    'The page failed before contacting the server' => 'update page error reporting (1.8.3)',
    'पासबुक खोल्नुहोस्'                             => 'श्रमदान passbook page (1.9.0)',
    'श्रमदान प्रमाणीकरण'                            => 'श्रमदान verification page (1.9.2)',
    'यो भूमिकाका लागि उपलब्ध छैन'                    => 'permission page ceilings (1.10.0)',
];

// ── Arguments ────────────────────────────────────────────────────────────────
$zipPath = null;
$target  = null;
foreach (array_slice($argv, 1) as $arg) {
    if (str_starts_with($arg, '--target=')) { $target = substr($arg, 9); continue; }
    $zipPath ??= $arg;
}
if (!$zipPath) {
    fwrite(STDERR, "usage: php deploy/verify-zip.php <zip> [--target=aamchowk]\n");
    exit(1);
}
if ($target === null && preg_match('/^([a-z]+)-deploy\.zip$/i', basename($zipPath), $m)) {
    $target = strtolower($m[1]);
}

/** Laravel root each per-site run script must point at. */
const SITE_ROOTS = [
    'aamchowk' => '/home2/prayaspr/aamchowk',
    'aathrai'  => '/home2/prayaspr/aathrai',
    'rongdata' => '/home2/prayaspr/rong',
    'apprmp'   => '/home2/prayasne/apprmp',
    'ajirkot'  => '/home2/prayaspr/ajirkot',   // moved to the prayaspr account 2026-09-26
];

$zip = new ZipArchive();
if ($zip->open($zipPath) !== true) {
    fwrite(STDERR, "FAIL: cannot open {$zipPath}\n");
    exit(1);
}

printf("ZIP    : %s  (%.1f MB, %d entries)\n", basename($zipPath), filesize($zipPath) / 1048576, $zip->numFiles);
printf("Target : %s\n\n", $target ?? '(unknown — pass --target=)');

// Compress-Archive writes Windows separators, so index everything normalised.
$index = [];
for ($i = 0; $i < $zip->numFiles; $i++) {
    $index[str_replace('\\', '/', $zip->getNameIndex($i))] = $i;
}
$read = fn(string $p) => isset($index[$p]) ? $zip->getFromIndex($index[$p]) : false;

$ok = true;
$fail = function (string $msg) use (&$ok) { $ok = false; return $msg; };

// ── 1. Release content ───────────────────────────────────────────────────────
echo "Release content\n";
foreach (RELEASE_CHECKS as $path => $needles) {
    $data = $read($path);
    if ($data === false) {
        printf("  %-5s %s\n", $fail('GONE'), $path);
        continue;
    }
    $missing = array_values(array_filter($needles, fn($n) => !str_contains($data, $n)));
    printf("  %-5s %-56s%s\n", $missing ? $fail('NO') : 'ok', $path,
        $missing ? '  missing: ' . implode(', ', $missing) : '');
}

// ── 2. Built frontend ────────────────────────────────────────────────────────
echo "\nBuilt frontend\n";
$publicBuild = $webBuild = 0;
foreach (array_keys($index) as $n) {
    if (str_starts_with($n, 'public/build/assets/'))  $publicBuild++;
    if (str_starts_with($n, 'webroot/build/assets/')) $webBuild++;
}
printf("  %-5s public/build=%d  webroot/build=%d\n",
    ($publicBuild && $webBuild) ? 'ok' : $fail('NO'), $publicBuild, $webBuild);

$bundle = '';
foreach (array_keys($index) as $n) {
    if (preg_match('#^public/build/assets/.*\.js$#', $n)) $bundle .= $zip->getFromIndex($index[$n]);
}
foreach (BUILT_BUNDLE_CHECKS as $needle => $label) {
    $found = str_contains($bundle, $needle);
    printf("  %-5s compiled bundle carries %s%s\n", $found ? 'ok' : $fail('NO'), $label,
        $found ? '' : '  <-- run npm run build, then rebuild the ZIP');
}

// ── 3. Nothing sensitive ─────────────────────────────────────────────────────
echo "\nSafety\n";
$leaks = array_values(array_filter(array_keys($index), fn($n) =>
    preg_match('/\.(sql|sqlite|sqlite-journal)(\.gz)?$/i', $n) || basename($n) === '.env'));
printf("  %-5s database dumps / .env: %s\n", $leaks ? $fail('NO') : 'ok',
    $leaks ? implode(' | ', $leaks) : 'none');

printf("  %-5s dev dependencies: %s\n",
    isset($index['vendor/phpunit/phpunit/composer.json']) ? $fail('NO') : 'ok',
    isset($index['vendor/phpunit/phpunit/composer.json'])
        ? 'phpunit present — rebuild after composer install --no-dev'
        : 'absent');

$installers = array_values(array_filter(array_keys($index), fn($n) => basename($n) === 'install.php'));
// Shipping it is normal; leaving it on the server is not, so this is a reminder.
printf("  note  install.php ships at: %s\n", $installers ? implode(', ', $installers) : 'none');
printf("        DELETE it from the web root after extracting — it can rewrite .env and\n");
printf("        regenerate APP_KEY, which destroys every stored 2FA secret.\n");

// ── 4. Per-site run script points at the right root ──────────────────────────
if ($target && isset(SITE_ROOTS[$target])) {
    echo "\nRun scripts\n";
    $expected = SITE_ROOTS[$target];
    $runFile  = "deploy/run-{$target}.php";
    $data     = $read($runFile);
    if ($data === false) {
        printf("  %-5s %s not in ZIP\n", $fail('NO'), $runFile);
    } else {
        $right = str_contains($data, $expected);
        printf("  %-5s %s -> %s\n", $right ? 'ok' : $fail('NO'), $runFile, $expected);
        // An upgrade must never seed: NepalMasterDataSeeder used to delete and
        // recreate the live municipality row (2026-11-26).
        $seeds = str_contains($data, 'db:seed');
        printf("  %-5s %s runs no seeders%s\n", $seeds ? $fail('NO') : 'ok', $runFile,
            $seeds ? '  <-- remove db:seed from deploy/run.php and rebuild' : '');
        // ea-php84 CLI lost pdo_mysql etc. after the host's 8.4.28 patch; a runner
        // that picks it shows every step green while running nothing (2026-11-26).
        $altFirst = strpos($data, '/opt/alt/php84') !== false
            && strpos($data, '/opt/alt/php84') < (int) strpos($data, '/opt/cpanel/ea-php84')
            && str_contains($data, '$exitCode');
        printf("  %-5s %s uses ALT-PHP first and checks exit codes\n", $altFirst ? 'ok' : $fail('NO'), $runFile);
    }
    printf("  %-5s deploy/run-health.php (site-agnostic, works on every site)\n",
        $read('deploy/run-health.php') !== false ? 'ok' : $fail('NO'));
}

$zip->close();

echo "\n";
echo $ok
    ? "==> VERIFIED. Safe to upload.\n"
    : "==> PROBLEMS FOUND. Do not upload.\n";

exit($ok ? 0 : 1);
