<?php

namespace App\Support;

use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PermissionRegistry
{
    /**
     * Ordered display labels for every supported permission action.
     *
     * @var array<string, string>
     */
    public const ACTION_LABELS = [
        'view' => 'View / Show',
        'create' => 'Create',
        'edit' => 'Edit',
        'delete' => 'Delete',
        'status' => 'Status',
        'import' => 'Import',
        'template' => 'Template',
    ];

    /**
     * URL aliases that share the same canonical menu permission.
     *
     * @var array<string, string>
     */
    private const URL_ALIASES = [
        'Master-Data-Setup/factory-main' => 'Master-Data-Setup/masters-kind-factory',
        'Master-Data-Setup/floor-main' => 'Master-Data-Setup/masters-kind-floor',
        'Master-Data-Setup/line-main' => 'Master-Data-Setup/masters-kind-line',
        'Master-Data-Setup/pm-main' => 'Master-Data-Setup/masters-kind-pm',
        'Master-Data-Setup/setup-guide-main' => 'Master-Data-Setup/masters-setup',
    ];

    /**
     * Extra routes that exist in routes/web.php but are not directly listed in config/menu.php.
     *
     * @var array<int, array{group: string, url: string, label: string}>
     */
    private const EXTRA_ROUTES = [
        ['group' => 'Accounts', 'url' => 'Accounts/accounts-gl', 'label' => 'General Ledger (GL)'],
        ['group' => 'Accounts', 'url' => 'Accounts/accounts-income-statement', 'label' => 'Income Statement'],
        ['group' => 'Accounts', 'url' => 'Accounts/accounts-ledger', 'label' => 'Accounts Ledger'],
        ['group' => 'Accounts', 'url' => 'Accounts/accounts-pl', 'label' => 'Profit & Loss (Legacy)'],
        ['group' => 'Accounts', 'url' => 'Accounts/accounts-tb', 'label' => 'Trial Balance'],
        ['group' => 'Admin Panel', 'url' => 'Admin-Panel/settings-erpnext-sync', 'label' => 'ERPNext Sync'],
        ['group' => 'Commercial', 'url' => 'Commercial/commercial-invoice-register', 'label' => 'Invoice Register'],
        ['group' => 'Material Procurement', 'url' => 'Material-Procurement/merch-po-status', 'label' => 'PO Status'],
        ['group' => 'Material Procurement', 'url' => 'Material-Procurement/merch-ref-status', 'label' => 'Ref Status'],
        ['group' => 'Merchandising', 'url' => 'Merchandising/buyer-main', 'label' => 'Buyer Main'],
        ['group' => 'Merchandising', 'url' => 'Merchandising/merch-m-bill-accounts', 'label' => 'Bill Accounts'],
        ['group' => 'Merchandising', 'url' => 'Merchandising/merch-m-po-color', 'label' => 'PO Color'],
        ['group' => 'Planning', 'url' => 'Planning/planning-capacity-report', 'label' => 'Capacity Report'],
        ['group' => 'Planning', 'url' => 'Planning/planning-capacity-sheets', 'label' => 'Capacity Sheets'],
    ];

    /**
     * Exact action sets for pages whose actions differ from the default heuristic.
     *
     * @var array<string, list<string>>
     */
    private const ACTION_OVERRIDES = [
        'Dashboard/approvals' => ['view', 'edit'],
        'Dashboard/planning-page' => ['view', 'create', 'edit', 'delete'],
        'Management-MIS/approvals-limits' => ['view', 'edit'],
        'Master-Data-Setup/masters-setup' => ['view'],
        'Master-Data-Setup/lineqr-sheet' => ['view'],
        'Master-Data-Setup/masters-kind-factory' => ['view', 'create', 'edit', 'delete', 'status', 'import', 'template'],
        'Master-Data-Setup/masters-kind-floor' => ['view', 'create', 'edit', 'delete', 'import', 'template'],
        'Master-Data-Setup/masters-kind-pm' => ['view', 'create', 'edit', 'delete', 'import', 'template'],
        'Master-Data-Setup/masters-kind-line' => ['view', 'create', 'edit', 'delete', 'status', 'import', 'template'],
        'Master-Data-Setup/masters-kind-buyer' => ['view', 'create', 'edit', 'delete', 'status', 'import', 'template'],
        'Master-Data-Setup/masters-kind-item' => ['view', 'create', 'edit', 'delete', 'import', 'template'],
        'Master-Data-Setup/masters-kind-merchandiser' => ['view', 'create', 'edit', 'delete', 'status', 'import', 'template'],
        'Master-Data-Setup/masters-kind-cost' => ['view', 'create', 'edit', 'delete', 'import', 'template'],
        'Master-Data-Setup/masters-kind-defaults' => ['view', 'create', 'edit', 'delete', 'import', 'template'],
        'Master-Data-Setup/capacity-employees' => ['view', 'create', 'edit', 'delete', 'import', 'template'],
        'System-Settings/item-category' => ['view', 'create', 'edit', 'delete', 'import', 'template'],
        'System-Settings/garment-type' => ['view', 'create', 'edit', 'delete', 'import', 'template'],
        'System-Settings/fabric-type' => ['view', 'create', 'edit', 'delete', 'import', 'template'],
        'System-Settings/order-type' => ['view', 'create', 'edit', 'delete', 'import', 'template'],
        'System-Settings/incoterm-type' => ['view', 'create', 'edit', 'delete', 'import', 'template'],
        'System-Settings/unit' => ['view', 'create', 'edit', 'delete', 'import', 'template'],
        'System-Settings/order-process' => ['view', 'create', 'edit', 'delete', 'import', 'template'],
        'System-Settings/color' => ['view', 'create', 'edit', 'delete', 'import', 'template'],
        'System-Settings/size' => ['view', 'create', 'edit', 'delete', 'import', 'template'],
        'Admin-Panel/settings-index' => ['view', 'create', 'edit', 'delete', 'status'],
        'Admin-Panel/settings-roles-page' => ['view', 'create', 'edit'],
        'Admin-Panel/settings-system' => ['view', 'edit'],
        'Admin-Panel/settings-verification' => ['view'],
        'Admin-Panel/databank-index' => ['view'],
        'Admin-Panel/settings-erpnext-sync' => ['view'],
    ];

    /**
     * Special non-URL permissions that mirror legacy screen entries.
     *
     * @var array<int, array{group: string, menu_key: string, submenu_key: string, submenu_label: string, legacy_screen: string, actions: list<string>}>
     */
    private const SPECIAL_PERMISSIONS = [
        [
            'group' => 'Special Access',
            'menu_key' => 'special',
            'submenu_key' => 'unlock-old-dates',
            'submenu_label' => 'Unlock old dates',
            'legacy_screen' => 'Unlock old dates',
            'actions' => ['view', 'edit'],
        ],
        [
            'group' => 'Special Access',
            'menu_key' => 'special',
            'submenu_key' => 'quality-approval',
            'submenu_label' => 'Quality approval',
            'legacy_screen' => 'Quality approval',
            'actions' => ['view', 'edit'],
        ],
    ];

    /**
     * View-only groups where pages default to view permission only.
     *
     * @var list<string>
     */
    private const VIEW_ONLY_GROUPS = [
        'Dashboard',
        'Audit',
        'Management & MIS',
        'Registers',
        'Reports',
        'Efficiency',
    ];

    /**
     * Build the full canonical list of grouped permission definitions.
     *
     * @return list<array{
     *     name: string,
     *     group_name: string,
     *     menu_key: string,
     *     submenu_key: string,
     *     submenu_label: string,
     *     action: string,
     *     display_name: string,
     *     url: ?string,
     *     legacy_screen: ?string,
     *     sort: int
     * }>
     */
    public static function definitions(): array
    {
        $entries = [];
        $seenUrls = [];

        foreach ((array) config('menu.top', []) as $link) {
            self::addEntry($entries, $seenUrls, 'Dashboard', $link['url'], $link['label']);
        }

        foreach ((array) config('menu.groups', []) as $group) {
            $groupName = $group['label'];

            foreach ($group['links'] as $link) {
                self::addEntry($entries, $seenUrls, $groupName, $link['url'], $link['label']);
            }
        }

        foreach (self::EXTRA_ROUTES as $extra) {
            self::addEntry($entries, $seenUrls, $extra['group'], $extra['url'], $extra['label']);
        }

        foreach (self::SPECIAL_PERMISSIONS as $special) {
            $entries[] = [
                'group_name' => $special['group'],
                'menu_key' => $special['menu_key'],
                'submenu_key' => $special['submenu_key'],
                'submenu_label' => $special['submenu_label'],
                'url' => null,
                'legacy_screen' => $special['legacy_screen'],
                'actions' => $special['actions'],
            ];
        }

        $permissions = [];
        $sort = 1;

        foreach ($entries as $entry) {
            foreach ($entry['actions'] as $action) {
                $permissions[] = [
                    'name' => self::permissionName($entry['menu_key'], $entry['submenu_key'], $action),
                    'group_name' => $entry['group_name'],
                    'menu_key' => $entry['menu_key'],
                    'submenu_key' => $entry['submenu_key'],
                    'submenu_label' => $entry['submenu_label'],
                    'action' => $action,
                    'display_name' => self::ACTION_LABELS[$action] ?? Str::headline($action),
                    'url' => $entry['url'],
                    'legacy_screen' => $entry['legacy_screen'],
                    'sort' => $sort++,
                ];
            }
        }

        return $permissions;
    }

    /**
     * Resolve the canonical base permission prefix for a URL path (without action).
     *
     * @return array{menu_key: string, submenu_key: string, actions: list<string>, url: string}|null
     */
    public static function resolvePage(string $path): ?array
    {
        $normalized = self::normalizePath($path);

        if ($normalized === '') {
            return null;
        }

        if (isset(self::URL_ALIASES[$normalized])) {
            $normalized = self::URL_ALIASES[$normalized];
        }

        $index = self::pageIndex();

        if (isset($index[$normalized])) {
            return $index[$normalized];
        }

        $segments = explode('/', $normalized);

        if (count($segments) >= 2) {
            $base = $segments[0].'/'.$segments[1];

            if (isset(self::URL_ALIASES[$base])) {
                $base = self::URL_ALIASES[$base];
            }

            if (isset($index[$base])) {
                return $index[$base];
            }
        }

        return null;
    }

    /**
     * Build the Spatie permission name for a given URL and action.
     */
    public static function permissionForUrl(string $url, string $action = 'view'): ?string
    {
        $page = self::resolvePage($url);

        if ($page === null) {
            return null;
        }

        return self::permissionName($page['menu_key'], $page['submenu_key'], $action);
    }

    /**
     * Resolve the exact Spatie permission name required for an incoming HTTP request.
     */
    public static function permissionForRequest(Request $request): ?string
    {
        $path = self::normalizePath($request->path());
        $method = strtoupper($request->method());

        // Admin Panel API endpoints map directly to their parent screen
        if (str_starts_with($path, 'Admin-Panel/users')) {
            if (str_ends_with($path, '/toggle')) {
                return 'admin-panel.settings-index.status';
            }

            return match ($method) {
                'POST' => 'admin-panel.settings-index.create',
                'PUT', 'PATCH' => 'admin-panel.settings-index.edit',
                'DELETE' => 'admin-panel.settings-index.delete',
                default => 'admin-panel.settings-index.view',
            };
        }

        if (str_starts_with($path, 'Admin-Panel/roles')) {
            return match ($method) {
                'POST' => 'admin-panel.settings-roles-page.create',
                'PUT', 'PATCH' => 'admin-panel.settings-roles-page.edit',
                default => 'admin-panel.settings-roles-page.view',
            };
        }

        $page = self::resolvePage($path);

        if ($page === null) {
            return null;
        }

        $action = self::inferAction($path, $method, $page['actions']);

        return self::permissionName($page['menu_key'], $page['submenu_key'], $action);
    }

    /**
     * Return all available permission names belonging to a given legacy screen name.
     *
     * @return list<string>
     */
    public static function permissionsForLegacyScreen(string $screenName, string $ability = 'view'): array
    {
        $names = [];

        foreach (self::definitions() as $def) {
            if ($def['legacy_screen'] !== $screenName) {
                continue;
            }

            if ($ability === 'view' && $def['action'] === 'view') {
                $names[] = $def['name'];
            } elseif ($ability === 'edit' && $def['action'] !== 'view') {
                $names[] = $def['name'];
            }
        }

        return $names;
    }

    /**
     * Format the canonical Spatie permission name.
     */
    public static function permissionName(string $menuKey, string $submenuKey, string $action): string
    {
        return "{$menuKey}.{$submenuKey}.{$action}";
    }

    /**
     * Determine the action suffix for a route path and HTTP method.
     *
     * @param  list<string>  $allowedActions
     */
    private static function inferAction(string $path, string $method, array $allowedActions): string
    {
        $segments = explode('/', $path);
        $sub = $segments[2] ?? '';

        if ($sub === 'getdata') {
            return 'view';
        }

        if ($sub === 'template' && in_array('template', $allowedActions, true)) {
            return 'template';
        }

        if ($sub === 'import' && in_array('import', $allowedActions, true)) {
            return 'import';
        }

        if ($sub === 'status' && in_array('status', $allowedActions, true)) {
            return 'status';
        }

        if (($sub === 'edit' || $sub === 'update') && in_array('edit', $allowedActions, true)) {
            return 'edit';
        }

        if ($sub === 'store' && in_array('create', $allowedActions, true)) {
            return 'create';
        }

        if (($sub === 'distroy' || $sub === 'destroy') && in_array('delete', $allowedActions, true)) {
            return 'delete';
        }

        if (in_array($method, ['GET', 'HEAD', 'OPTIONS'], true)) {
            return 'view';
        }

        if ($method === 'POST') {
            return self::fallbackAction(['create', 'edit', 'view'], $allowedActions);
        }

        if (in_array($method, ['PUT', 'PATCH'], true)) {
            return self::fallbackAction(['edit', 'create', 'view'], $allowedActions);
        }

        if ($method === 'DELETE') {
            return self::fallbackAction(['delete', 'edit', 'view'], $allowedActions);
        }

        return 'view';
    }

    /**
     * Pick the first preferred action that exists on the target page.
     *
     * @param  list<string>  $preferred
     * @param  list<string>  $allowed
     */
    private static function fallbackAction(array $preferred, array $allowed): string
    {
        foreach ($preferred as $action) {
            if (in_array($action, $allowed, true)) {
                return $action;
            }
        }

        return $allowed[0] ?? 'view';
    }

    /**
     * Add a canonical page entry to the registry list.
     *
     * @param  array<int, array{group_name: string, menu_key: string, submenu_key: string, submenu_label: string, url: ?string, legacy_screen: ?string, actions: list<string>}>  $entries
     * @param  array<string, bool>  $seenUrls
     */
    private static function addEntry(array &$entries, array &$seenUrls, string $groupName, string $url, string $label): void
    {
        $normalized = self::normalizePath($url);

        if ($normalized === '' || isset($seenUrls[$normalized])) {
            return;
        }

        $seenUrls[$normalized] = true;

        $segments = explode('/', $normalized);
        $menuKey = Str::slug($segments[0] ?? $groupName);
        $submenuKey = Str::slug($segments[1] ?? $label);

        $entries[] = [
            'group_name' => $groupName,
            'menu_key' => $menuKey,
            'submenu_key' => $submenuKey,
            'submenu_label' => $label,
            'url' => $normalized,
            'legacy_screen' => screen_for($normalized),
            'actions' => self::actionsFor($groupName, $normalized),
        ];
    }

    /**
     * Determine which actions should be generated for a given page.
     *
     * @return list<string>
     */
    private static function actionsFor(string $groupName, string $url): array
    {
        if (isset(self::ACTION_OVERRIDES[$url])) {
            return self::ACTION_OVERRIDES[$url];
        }

        if (str_starts_with($url, 'Merchandising-Masters/')) {
            return ['view', 'create', 'edit', 'delete', 'status', 'import', 'template'];
        }

        if (in_array($groupName, self::VIEW_ONLY_GROUPS, true)) {
            return ['view'];
        }

        return ['view', 'create', 'edit', 'delete'];
    }

    /**
     * Build a lookup map of canonical URL => page metadata.
     *
     * @return array<string, array{menu_key: string, submenu_key: string, actions: list<string>, url: string}>
     */
    private static function pageIndex(): array
    {
        static $index = null;

        if ($index !== null) {
            return $index;
        }

        $index = [];

        foreach (self::definitions() as $def) {
            if ($def['url'] === null) {
                continue;
            }

            if (! isset($index[$def['url']])) {
                $index[$def['url']] = [
                    'menu_key' => $def['menu_key'],
                    'submenu_key' => $def['submenu_key'],
                    'actions' => [],
                    'url' => $def['url'],
                ];
            }

            $index[$def['url']]['actions'][] = $def['action'];
        }

        return $index;
    }

    private static function normalizePath(string $path): string
    {
        return trim($path, '/');
    }
}
