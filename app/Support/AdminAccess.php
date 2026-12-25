<?php

namespace App\Support;

use App\Models\Admin;
use Illuminate\Validation\ValidationException;

final class AdminAccess
{
    public const ACTION_SCHEMA = '@actions:v2';

    public static function modules(): array
    {
        return config('admin_permissions', []);
    }

    public static function routePermission(?string $name): ?array
    {
        foreach (self::modules() as $module => $definition) {
            foreach ($definition['routes'] as $action => $routes) {
                if (in_array($name, $routes, true)) {
                    return [$module, $action];
                }
            }
        }
        return null;
    }

    public static function storedPermissions(?Admin $admin): array
    {
        $stored = $admin?->roleRelation?->permissions;
        $permissions = is_array($stored) ? $stored : json_decode($stored ?? '[]', true);
        return is_array($permissions) ? $permissions : [];
    }

    public static function permitsSelection(array $permissions, string $module, string $action = 'view'): bool
    {
        $definition = self::modules()[$module] ?? null;
        if (!$definition || !array_key_exists($action, self::actions($module))) {
            return false;
        }
        foreach (array_merge([$definition['legacy']], $definition['legacy_aliases']) as $legacy) {
            if (in_array($legacy, $permissions, true)) {
                return true;
            }
        }
        if (!in_array($module.'.view', $permissions, true)) return false;
        if (in_array($module.'.'.$action, $permissions, true)) return true;
        // Old CRUD grants covered these buttons and table exports. Keep that
        // access until the role is explicitly saved through the action editor.
        if (in_array(self::ACTION_SCHEMA, $permissions, true)) return false;
        $parent = $definition['legacy_actions'][$action] ?? null;
        if (in_array($action, $definition['ui_actions'] ?? [], true)) $parent = 'view';
        return $parent !== null && in_array($module.'.'.$parent, $permissions, true);
    }

    public static function actions(string $module): array
    {
        $definition = self::modules()[$module] ?? [];
        $labels = ['view'=>'View', 'create'=>'Create', 'update'=>'Update', 'edit'=>'Update', 'delete'=>'Delete',
            'submit'=>'Submit for review', 'restore'=>'Restore', 'download_template'=>'Download CSV template',
            'import_data'=>'Import data', 'approve'=>'Approve', 'approve_batch'=>'Approve batch',
            'reject'=>'Reject', 'publish'=>'Publish', 'unpublish'=>'Unpublish', 'publish_batch'=>'Publish batch',
            'block'=>'Block', 'unblock'=>'Unblock', 'change_password'=>'Change password',
            'activate'=>'Activate', 'deactivate'=>'Deactivate', 'expire'=>'Mark expired', 'fail'=>'Mark failed',
            'delete_file'=>'Remove listing file', 'verify'=>'Verify', 'feature'=>'Feature', 'unfeature'=>'Unfeature',
            'export_excel'=>'Export Excel', 'export_csv'=>'Export CSV', 'export_pdf'=>'Export PDF', 'print'=>'Print', 'copy'=>'Copy'];
        $actions = array_unique(array_merge(array_keys($definition['routes'] ?? []), $definition['ui_actions'] ?? []));
        return array_combine($actions, array_map(fn ($action) => $labels[$action] ?? ucfirst($action), $actions));
    }

    public static function forStorage(array $permissions, bool $actionSchema): array
    {
        return $actionSchema ? array_merge([self::ACTION_SCHEMA], $permissions) : $permissions;
    }

    public static function allows(?Admin $admin, string $module, string $action = 'view'): bool
    {
        return self::permitsSelection(self::storedPermissions($admin), $module, $action);
    }

    public static function allowsRoute(?Admin $admin, ?string $route): bool
    {
        $permission = self::routePermission($route);
        return $permission !== null && self::allows($admin, ...$permission);
    }

    public static function validPermissions(): array
    {
        $permissions = [];
        foreach (self::modules() as $module => $definition) {
            $permissions[] = $definition['legacy'];
            foreach (array_unique(array_merge(array_keys(self::actions($module)), array_values($definition['legacy_actions'] ?? []))) as $action) {
                $permissions[] = $module.'.'.$action;
            }
        }
        return array_values(array_unique($permissions));
    }

    public static function validateSelection(array $permissions): void
    {
        foreach (self::modules() as $module => $definition) {
            foreach (array_unique(array_merge(array_keys(self::actions($module)), array_values($definition['legacy_actions'] ?? []))) as $action) {
                if (in_array($module.'.'.$action, $permissions, true)
                    && !self::permitsSelection($permissions, $module, 'view')) {
                    throw ValidationException::withMessages([
                        'permissions' => 'Select View before assigning other actions for '.$definition['label'].'.',
                    ]);
                }
            }
        }
    }
}
