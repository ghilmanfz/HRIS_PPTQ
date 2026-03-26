<?php
/**
 * Fix all old route names in blade views.
 * Maps old route names → new route names.
 */

$replacements = [
    // Admin routes
    'admin.dashboard'                   => 'dashboard',
    'admin.employees.index'             => 'employees.index',
    'admin.employees.create'            => 'employees.create',
    'admin.employees.store'             => 'employees.store',
    'admin.employees.show'              => 'employees.show',
    'admin.employees.edit'              => 'employees.edit',
    'admin.employees.update'            => 'employees.update',
    'admin.employees.destroy'           => 'employees.destroy',
    'admin.schedules.index'             => 'schedules.index',
    'admin.schedules.store'             => 'schedules.store',
    'admin.schedules.destroy'           => 'schedules.destroy',
    'admin.attendance.index'            => 'attendance.index',
    'admin.attendance.store'            => 'attendance.store',
    'admin.attendance.approve-leave'    => 'attendance.approve-leave',
    'admin.attendance.reject-leave'     => 'attendance.reject-leave',
    'admin.reports.index'               => 'reports.index',
    'admin.announcements.index'         => 'announcements.index',
    'admin.announcements.store'         => 'announcements.store',
    'admin.announcements.edit'          => 'announcements.edit',
    'admin.announcements.update'        => 'announcements.update',
    'admin.announcements.destroy'       => 'announcements.destroy',
    'admin.users.index'                 => 'users.index',
    'admin.users.store'                 => 'users.store',
    'admin.users.update'                => 'users.update',
    'admin.users.reset-password'        => 'users.reset-password',
    'admin.users.destroy'               => 'users.destroy',
    'admin.roles.index'                 => 'roles.index',
    'admin.roles.store'                 => 'roles.store',
    'admin.roles.edit'                  => 'roles.edit',
    'admin.roles.update'                => 'roles.update',
    'admin.roles.destroy'               => 'roles.destroy',
    // Employee routes
    'employee.dashboard'                => 'dashboard',
    'employee.schedule'                 => 'my-schedule',
    'employee.attendance.index'         => 'my-attendance.index',
    'employee.attendance.check-in'      => 'my-attendance.check-in',
    'employee.attendance.check-out'     => 'my-attendance.check-out',
    'employee.attendance.leave-create'  => 'my-attendance.leave-create',
    'employee.attendance.leave-store'   => 'my-attendance.leave-store',
    'employee.attendance.leave-cancel'  => 'my-attendance.leave-cancel',
    'employee.profile'                  => 'profile',
    'employee.profile.password'         => 'profile.password',
];

$viewsDir = __DIR__ . '/resources/views';
$files = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($viewsDir));

$totalFixed = 0;
$filesChanged = [];

foreach ($files as $file) {
    if ($file->getExtension() !== 'php') continue;
    $path = $file->getPathname();
    $content = file_get_contents($path);
    $original = $content;

    foreach ($replacements as $old => $new) {
        // Match route('old.name') and route('old.name', ...) patterns
        $content = str_replace("route('{$old}')", "route('{$new}')", $content);
        $content = str_replace("route('{$old}',", "route('{$new}',", $content);
        // Also handle double-quoted route names (less common but possible)
        $content = str_replace("route(\"{$old}\")", "route(\"{$new}\")", $content);
        $content = str_replace("route(\"{$old}\",", "route(\"{$new}\",", $content);
    }

    if ($content !== $original) {
        file_put_contents($path, $content);
        $filesChanged[] = str_replace(__DIR__ . '/', '', $path);
        $totalFixed++;
    }
}

echo "Fixed {$totalFixed} file(s):\n";
foreach ($filesChanged as $f) {
    echo "  - {$f}\n";
}
echo "Done.\n";
