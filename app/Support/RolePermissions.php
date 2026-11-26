<?php

namespace App\Support;

class RolePermissions
{
    /** All permission groups and their individual permissions. */
    public static function groups(): array
    {
        return [
            [
                'key'   => 'households',
                'label' => 'घरधुरी',
                'icon'  => 'fa-solid fa-house',
                'perms' => [
                    'households.view'    => ['label' => 'हेर्ने',           'en' => 'View'],
                    'households.create'  => ['label' => 'नयाँ थप्ने',       'en' => 'Create'],
                    'households.edit'    => ['label' => 'सम्पादन गर्ने',    'en' => 'Edit'],
                    'households.delete'  => ['label' => 'मेट्ने',           'en' => 'Delete'],
                    'households.submit'        => ['label' => 'पेस गर्ने',             'en' => 'Submit'],
                    'households.approve'       => ['label' => 'स्वीकृत गर्ने',      'en' => 'Approve'],
                    'households.reject'        => ['label' => 'अस्वीकार गर्ने',     'en' => 'Reject'],
                    'households.publish'       => ['label' => 'प्रकाशित गर्ने',     'en' => 'Publish'],
                    'households.mark_deceased' => ['label' => 'मृत्यु दर्ज गर्ने', 'en' => 'Mark Member Deceased'],
                ],
            ],
            [
                'key'   => 'institutions',
                'label' => 'संस्था',
                'icon'  => 'fa-solid fa-building',
                'perms' => [
                    'institutions.view'    => ['label' => 'हेर्ने',           'en' => 'View'],
                    'institutions.create'  => ['label' => 'नयाँ थप्ने',       'en' => 'Create'],
                    'institutions.edit'    => ['label' => 'सम्पादन गर्ने',    'en' => 'Edit'],
                    'institutions.delete'  => ['label' => 'मेट्ने',           'en' => 'Delete'],
                    'institutions.submit'  => ['label' => 'पेस गर्ने',        'en' => 'Submit'],
                    'institutions.approve' => ['label' => 'स्वीकृत गर्ने',   'en' => 'Approve'],
                    'institutions.reject'  => ['label' => 'अस्वीकार गर्ने',  'en' => 'Reject'],
                    'institutions.publish' => ['label' => 'प्रकाशित गर्ने',  'en' => 'Publish'],
                ],
            ],
            [
                'key'   => 'businesses',
                'label' => 'व्यवसाय',
                'icon'  => 'fa-solid fa-briefcase',
                'perms' => [
                    'businesses.view'    => ['label' => 'हेर्ने',           'en' => 'View'],
                    'businesses.create'  => ['label' => 'नयाँ थप्ने',       'en' => 'Create'],
                    'businesses.edit'    => ['label' => 'सम्पादन गर्ने',    'en' => 'Edit'],
                    'businesses.delete'  => ['label' => 'मेट्ने',           'en' => 'Delete'],
                    'businesses.submit'  => ['label' => 'पेस गर्ने',        'en' => 'Submit'],
                    'businesses.approve' => ['label' => 'स्वीकृत गर्ने',   'en' => 'Approve'],
                    'businesses.reject'  => ['label' => 'अस्वीकार गर्ने',  'en' => 'Reject'],
                    'businesses.publish' => ['label' => 'प्रकाशित गर्ने',  'en' => 'Publish'],
                ],
            ],
            [
                'key'   => 'members',
                'label' => 'सदस्य खोज',
                'icon'  => 'fa-solid fa-magnifying-glass',
                'perms' => [
                    'members.search'           => ['label' => 'खोज्ने (तोकिएको वडा)', 'en' => 'Search (assigned wards)'],
                    'members.search_all_wards' => ['label' => 'सबै वडामा खोज्ने',     'en' => 'Search all wards'],
                ],
            ],
            [
                'key'   => 'shramdaan',
                'label' => 'श्रमदान पासबुक',
                'icon'  => 'fa-solid fa-hand-holding-heart',
                'perms' => [
                    'shramdaan.view'    => ['label' => 'पासबुक हेर्ने',              'en' => 'View passbooks'],
                    'shramdaan.edit'    => ['label' => 'विवरण तथा श्रमदान भर्ने',   'en' => 'Enter details & work'],
                    'shramdaan.verify'  => ['label' => 'श्रमदान प्रमाणित गर्ने',    'en' => 'Verify work'],
                    'shramdaan.manage'  => ['label' => 'संयोजक तथा योजना व्यवस्थापन', 'en' => 'Manage coordinators & projects'],
                    'shramdaan.reports' => ['label' => 'रिपोर्ट तथा निर्यात',       'en' => 'Reports & export'],
                ],
            ],
            [
                'key'   => 'users',
                'label' => 'प्रयोगकर्ता',
                'icon'  => 'fa-solid fa-users',
                'perms' => [
                    'users.view'           => ['label' => 'हेर्ने',             'en' => 'View'],
                    'users.create'         => ['label' => 'नयाँ थप्ने',         'en' => 'Create'],
                    'users.edit'           => ['label' => 'सम्पादन गर्ने',      'en' => 'Edit'],
                    'users.delete'         => ['label' => 'मेट्ने',             'en' => 'Delete'],
                    'users.toggle_active'  => ['label' => 'सक्रिय/निष्क्रिय', 'en' => 'Toggle Active'],
                    'users.reset_password' => ['label' => 'पासवर्ड रिसेट',     'en' => 'Reset Password'],
                ],
            ],
            [
                'key'   => 'review',
                'label' => 'समीक्षा',
                'icon'  => 'fa-solid fa-magnifying-glass-chart',
                'perms' => [
                    'review.view'     => ['label' => 'समीक्षा हेर्ने',   'en' => 'View Queue'],
                    'review.approve'  => ['label' => 'स्वीकृत गर्ने',   'en' => 'Approve'],
                    'review.reject'   => ['label' => 'अस्वीकार गर्ने', 'en' => 'Reject'],
                    'review.escalate' => ['label' => 'माथि पठाउने',     'en' => 'Escalate'],
                ],
            ],
            [
                'key'   => 'edit_requests',
                'label' => 'सम्पादन अनुरोध',
                'icon'  => 'fa-solid fa-pen-to-square',
                'perms' => [
                    'edit_requests.view'    => ['label' => 'हेर्ने',           'en' => 'View'],
                    'edit_requests.request' => ['label' => 'अनुरोध गर्ने',    'en' => 'Submit Request'],
                    'edit_requests.approve' => ['label' => 'स्वीकृत गर्ने',   'en' => 'Approve'],
                    'edit_requests.reject'  => ['label' => 'अस्वीकार गर्ने', 'en' => 'Reject'],
                ],
            ],
            [
                'key'   => 'reports',
                'label' => 'रिपोर्ट',
                'icon'  => 'fa-solid fa-chart-column',
                'perms' => [
                    'reports.view'   => ['label' => 'हेर्ने',        'en' => 'View'],
                    'reports.export' => ['label' => 'निर्यात गर्ने', 'en' => 'Export'],
                ],
            ],
            [
                'key'   => 'import',
                'label' => 'बल्क आयात',
                'icon'  => 'fa-solid fa-file-import',
                'perms' => [
                    'import.households'   => ['label' => 'घरधुरी आयात',  'en' => 'Import Households'],
                    'import.institutions' => ['label' => 'संस्था आयात',  'en' => 'Import Institutions'],
                    'import.businesses'   => ['label' => 'व्यवसाय आयात', 'en' => 'Import Businesses'],
                ],
            ],
            [
                'key'   => 'google_sync',
                'label' => 'गुगल शीट सिंक',
                'icon'  => 'fa-brands fa-google',
                'perms' => [
                    'google_sync.view'    => ['label' => 'हेर्ने',       'en' => 'View Sync Page'],
                    'google_sync.preview' => ['label' => 'पूर्वावलोकन', 'en' => 'Preview Diff'],
                    'google_sync.apply'   => ['label' => 'लागू गर्ने',  'en' => 'Apply Changes'],
                ],
            ],
            [
                'key'   => 'feedback',
                'label' => 'नागरिक सुझाव',
                'icon'  => 'fa-solid fa-lightbulb',
                'perms' => [
                    'feedback.view'   => ['label' => 'सुझाव हेर्ने',           'en' => 'View Feedback'],
                    'feedback.manage' => ['label' => 'स्थिति परिवर्तन गर्ने', 'en' => 'Change Status / Add Note'],
                    'feedback.delete' => ['label' => 'सुझाव मेट्ने',          'en' => 'Delete Feedback'],
                ],
            ],
            [
                'key'   => 'settings',
                'label' => 'सेटिङ्ग',
                'icon'  => 'fa-solid fa-gear',
                'perms' => [
                    'settings.general'        => ['label' => 'सामान्य सेटिङ्ग',                  'en' => 'General Settings'],
                    'settings.wards'          => ['label' => 'वडा व्यवस्थापन',                   'en' => 'Ward Management'],
                    'settings.survey_options' => ['label' => 'सर्वेक्षण विकल्प',                'en' => 'Survey Options'],
                    'settings.representatives'=> ['label' => 'जनप्रतिनिधि',                      'en' => 'Representatives'],
                    'settings.employees'      => ['label' => 'कर्मचारी',                          'en' => 'Employees'],
                    'settings.gallery'        => ['label' => 'फोटो ग्यालरी',                     'en' => 'Photo Gallery'],
                    'settings.downloads'      => ['label' => 'डाउनलोड लिंक',                    'en' => 'Download Links'],
                    'settings.content'        => ['label' => 'सामग्री (प्रोफाइल/नक्सा/स्वागत)', 'en' => 'Content (Profile/Map/Welcome)'],
                    'settings.maintenance'    => ['label' => 'मर्मत मोड',                        'en' => 'Maintenance Mode'],
                    'settings.lock_unlock'    => ['label' => 'लक/अनलक',                          'en' => 'Lock / Unlock'],
                ],
            ],
        ];
    }

    /** Default permissions for each role. */
    public static function defaults(): array
    {
        return [
            'super_admin' => self::allPermissions(),

            'municipal_admin' => [
                // Households
                'households.view','households.create','households.edit','households.delete',
                'households.submit','households.approve','households.reject','households.publish',
                'households.mark_deceased',
                // Member search
                'members.search','members.search_all_wards',
                // श्रमदान (only active where the module is switched on)
                'shramdaan.view','shramdaan.edit','shramdaan.verify','shramdaan.manage','shramdaan.reports',
                // Institutions
                'institutions.view','institutions.create','institutions.edit','institutions.delete',
                'institutions.submit','institutions.approve','institutions.reject','institutions.publish',
                // Businesses
                'businesses.view','businesses.create','businesses.edit','businesses.delete',
                'businesses.submit','businesses.approve','businesses.reject','businesses.publish',
                // Users
                'users.view','users.create','users.edit','users.delete',
                'users.toggle_active','users.reset_password',
                // Review
                'review.view','review.approve','review.reject','review.escalate',
                // Edit Requests
                'edit_requests.view','edit_requests.approve','edit_requests.reject',
                // Reports
                'reports.view','reports.export',
                // Import
                'import.households','import.institutions','import.businesses',
                // Google Sync
                'google_sync.view','google_sync.preview','google_sync.apply',
                // Feedback
                'feedback.view','feedback.manage','feedback.delete',
                // Settings
                // (survey options are super admin only — not in this role's ceiling)
                'settings.general','settings.wards',
                'settings.representatives','settings.employees','settings.gallery',
                'settings.downloads','settings.content','settings.maintenance',
                'settings.lock_unlock',
            ],

            'ward_admin' => [
                // Households
                'households.view','households.create','households.edit','households.delete',
                'households.submit','households.approve','households.reject','households.publish',
                'households.mark_deceased',
                // Member search
                'members.search',
                // श्रमदान — the ward assigns coordinators and verifies their entries
                'shramdaan.view','shramdaan.edit','shramdaan.verify','shramdaan.manage','shramdaan.reports',
                // Institutions
                'institutions.view','institutions.create','institutions.edit','institutions.delete',
                'institutions.submit','institutions.approve','institutions.reject','institutions.publish',
                // Businesses
                'businesses.view','businesses.create','businesses.edit','businesses.delete',
                'businesses.submit','businesses.approve','businesses.reject','businesses.publish',
                // Review queue
                'review.view','review.approve','review.reject','review.escalate',
                // Edit requests
                'edit_requests.view','edit_requests.approve','edit_requests.reject',
                // Feedback
                'feedback.view','feedback.manage',
            ],

            'ward_reviewer' => [
                // Households
                'households.view','households.approve','households.reject','households.mark_deceased',
                // Member search
                'members.search',
                // Institutions
                'institutions.view','institutions.approve','institutions.reject',
                // Businesses
                'businesses.view','businesses.approve','businesses.reject',
                // Review (includes bulk approve/reject via queue)
                'review.view','review.approve','review.reject','review.escalate',
                // Edit Requests (the request list itself is ward admin and up)
                'edit_requests.request',
            ],

            'enumerator' => [
                // Households
                'households.view','households.create','households.edit','households.submit',
                // Member search
                'members.search',
                // Institutions
                'institutions.view','institutions.create','institutions.edit','institutions.submit',
                // Businesses
                'businesses.view','businesses.create','businesses.edit','businesses.submit',
            ],

            // Keeps the श्रमदान passbooks of their assigned toles — nothing else.
            'tole_coordinator' => [
                'shramdaan.view','shramdaan.edit',
            ],
        ];
    }

    /** Any one of these opens the settings page; it then shows only the tabs granted. */
    public const SETTINGS_PAGE = [
        'settings.general', 'settings.wards', 'settings.representatives', 'settings.employees',
        'settings.gallery', 'settings.downloads', 'settings.content', 'settings.maintenance',
        'settings.lock_unlock',
    ];

    /**
     * The most each role can ever be given — what its pages and routes allow.
     *
     * A checkbox outside this list could never do anything for that role (an
     * enumerator cannot reach the publish queue however its list is ticked),
     * so the permission page shows it disabled and effective() never grants
     * it. Inside this list every checkbox is enforced. super_admin is absent
     * on purpose: it always has everything.
     */
    public static function ceiling(string $role): array
    {
        $record = fn (string $entity, array $actions) => array_map(fn ($a) => "$entity.$a", $actions);
        $all    = self::allPermissions();

        return match ($role) {
            'super_admin'     => $all,
            // Survey options stay super-admin only (they drive the sync mapping).
            'municipal_admin' => array_values(array_diff($all, ['settings.survey_options'])),
            'ward_admin'      => array_merge(
                $record('households',   ['view', 'create', 'edit', 'delete', 'submit', 'approve', 'reject', 'publish', 'mark_deceased']),
                $record('institutions', ['view', 'create', 'edit', 'delete', 'submit', 'approve', 'reject', 'publish']),
                $record('businesses',   ['view', 'create', 'edit', 'delete', 'submit', 'approve', 'reject', 'publish']),
                ['members.search', 'members.search_all_wards'],
                ['shramdaan.view', 'shramdaan.edit', 'shramdaan.verify', 'shramdaan.manage', 'shramdaan.reports'],
                ['review.view', 'review.approve', 'review.reject', 'review.escalate'],
                ['edit_requests.view', 'edit_requests.approve', 'edit_requests.reject'],
                ['feedback.view', 'feedback.manage', 'feedback.delete'],
            ),
            // Policies never let a reviewer delete or publish.
            'ward_reviewer'   => array_merge(
                $record('households',   ['view', 'create', 'edit', 'submit', 'approve', 'reject', 'mark_deceased']),
                $record('institutions', ['view', 'create', 'edit', 'submit', 'approve', 'reject']),
                $record('businesses',   ['view', 'create', 'edit', 'submit', 'approve', 'reject']),
                ['members.search', 'members.search_all_wards'],
                ['shramdaan.view', 'shramdaan.edit', 'shramdaan.verify', 'shramdaan.manage', 'shramdaan.reports'],
                ['review.view', 'review.approve', 'review.reject', 'review.escalate'],
                ['edit_requests.request'],
            ),
            'enumerator'      => array_merge(
                $record('households',   ['view', 'create', 'edit', 'submit']),
                $record('institutions', ['view', 'create', 'edit', 'submit']),
                $record('businesses',   ['view', 'create', 'edit', 'submit']),
                ['members.search', 'members.search_all_wards'],
            ),
            'tole_coordinator' => ['shramdaan.view', 'shramdaan.edit'],
            default            => [],
        };
    }

    /**
     * Permissions added after sites had already started saving their own lists.
     *
     * A saved list holds only what is granted, so a permission it does not
     * mention reads as refused. For a permission that did not exist when the
     * list was saved that is wrong: nobody refused it, nobody was ever asked.
     * Lists saved before `_known` was recorded are taken to have decided every
     * permission except these.
     */
    private const INTRODUCED_LATER = [
        'members.search', 'members.search_all_wards',
        'shramdaan.view', 'shramdaan.edit', 'shramdaan.verify', 'shramdaan.manage', 'shramdaan.reports',
    ];

    /**
     * The permissions a role actually has: its saved list, plus the defaults for
     * any permission that list was saved without knowing about.
     *
     * @param array|null $saved local_governments.role_permissions
     */
    public static function effective(string $role, ?array $saved): array
    {
        $defaults = self::defaults()[$role] ?? [];

        if (isset($saved[$role])) {
            $known     = $saved['_known'] ?? array_diff(self::allPermissions(), self::INTRODUCED_LATER);
            $undecided = array_diff(self::allPermissions(), $known);
            $granted   = array_merge($saved[$role], array_intersect($defaults, $undecided));
        } else {
            $granted = $defaults;
        }

        // Never more than the role's pages allow, whatever a saved list says.
        return array_values(array_unique(array_intersect($granted, self::ceiling($role))));
    }

    /**
     * Prepare role_permissions for saving: every saved role resolved to what it
     * effectively has today, and `_known` stamped, so that from now on a
     * permission missing from a list really does mean the admin unticked it.
     */
    public static function forSaving(array $all): array
    {
        foreach (self::roles() as $role) {
            if (isset($all[$role['name']])) {
                $all[$role['name']] = self::effective($role['name'], $all);
            }
        }
        $all['_known'] = self::allPermissions();

        return $all;
    }

    public static function allPermissions(): array
    {
        $all = [];
        foreach (self::groups() as $group) {
            $all = array_merge($all, array_keys($group['perms']));
        }
        return $all;
    }

    /** Roles available in the system. */
    public static function roles(): array
    {
        return [
            ['name' => 'super_admin',     'label' => 'Super Admin',     'icon' => 'fa-solid fa-crown'],
            ['name' => 'municipal_admin', 'label' => 'Municipal Admin', 'icon' => 'fa-solid fa-shield-halved'],
            ['name' => 'ward_admin',      'label' => 'Ward Admin',      'icon' => 'fa-solid fa-user-shield'],
            ['name' => 'ward_reviewer',   'label' => 'Ward Reviewer',   'icon' => 'fa-solid fa-eye'],
            ['name' => 'enumerator',      'label' => 'Enumerator',      'icon' => 'fa-solid fa-clipboard-user'],
            ['name' => 'tole_coordinator','label' => 'Tole Coordinator','icon' => 'fa-solid fa-people-roof'],
        ];
    }
}
