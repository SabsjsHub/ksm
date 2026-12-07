<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    public const ROLE_SUPER_ADMIN = 'super_admin';
    public const ROLE_DEPT_USER = 'dept_user';
    public const ROLE_OFFICE_STAFF = 'office_staff';
    public const ROLE_REPORT_VIEWER = 'report_viewer';

    public const ALL_DEPARTMENTS = [
        'SHRI SANGH' => 'श्री संघ (Shree Sangh)',
        'MAHILA SAMITI' => 'महिला समिति (Mahila Samiti)',
        'YUVA SANGH' => 'युवा संघ (Yuva Sangh)',
    ];

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'allowed_departments',
        'is_active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'allowed_departments' => 'array',
        'is_active' => 'boolean',
    ];

    public function isSuperAdmin(): bool
    {
        return $this->role === self::ROLE_SUPER_ADMIN;
    }

    public function isDeptUser(): bool
    {
        return $this->role === self::ROLE_DEPT_USER;
    }

    public function isOfficeStaff(): bool
    {
        return $this->role === self::ROLE_OFFICE_STAFF;
    }

    public function isReportViewer(): bool
    {
        return $this->role === self::ROLE_REPORT_VIEWER;
    }

    public function canViewCallingReport(): bool
    {
        return $this->isSuperAdmin() || $this->isReportViewer();
    }

    public function getAllowedDepartments(): array
    {
        $allKeys = array_keys(self::ALL_DEPARTMENTS);
        if ($this->isSuperAdmin()) {
            return $allKeys;
        }

        $depts = is_array($this->allowed_departments) ? $this->allowed_departments : [];
        $valid = array_values(array_intersect($allKeys, $depts));

        return $valid;
    }

    public function hasAllDepartments(): bool
    {
        if ($this->isSuperAdmin()) {
            return true;
        }

        return count($this->getAllowedDepartments()) === count(self::ALL_DEPARTMENTS);
    }

    public function canAccessForm(Form $form, ?Event $activeEvent = null): bool
    {
        if ($this->isSuperAdmin()) {
            return true;
        }

        $activeEvent = $activeEvent ?? Event::getActiveEvent();
        if (!$activeEvent || (int) $form->event_id !== (int) $activeEvent->id) {
            return false;
        }

        if (!$this->hasAllDepartments()) {
            return in_array($form->department, $this->getAllowedDepartments(), true);
        }

        return true;
    }

    public function canEditForm(Form $form, ?Event $activeEvent = null): bool
    {
        if ($this->isReportViewer()) {
            return false;
        }

        return $this->canAccessForm($form, $activeEvent);
    }

    public function roleLabel(): string
    {
        return match ($this->role) {
            self::ROLE_SUPER_ADMIN => 'Super Admin',
            self::ROLE_DEPT_USER => 'Department User',
            self::ROLE_OFFICE_STAFF => 'Office Calling Staff',
            self::ROLE_REPORT_VIEWER => 'Registration & Calling Viewer',
            default => ucfirst((string) $this->role),
        };
    }

    public function departmentsSummary(): string
    {
        if ($this->hasAllDepartments()) {
            return 'तीनों इकाई (All 3: श्री संघ, महिला समिति, युवा संघ)';
        }

        $labels = [];
        foreach ($this->getAllowedDepartments() as $dept) {
            $labels[] = self::ALL_DEPARTMENTS[$dept] ?? $dept;
        }

        return empty($labels) ? 'None Assigned' : implode(', ', $labels);
    }
}
