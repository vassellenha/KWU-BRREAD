<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'username', 'email', 'password', 'role'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    public const ROLE_ADMIN = 'admin';

    public const ROLE_WAREHOUSE = 'warehouse';

    public const ROLE_HR = 'hr';

    public const ROLE_ACCOUNTANT = 'accountant';

    public const ROLES = [
        self::ROLE_ADMIN => 'Admin',
        self::ROLE_WAREHOUSE => 'MRP Staff',
        self::ROLE_HR => 'HR Staff',
        self::ROLE_ACCOUNTANT => 'Accounting Staff',
    ];

    public const MODULE_MRP = 'mrp';

    public const MODULE_ORDERS = 'orders';

    public const MODULE_HR = 'hr';

    public const MODULE_ACCOUNTING = 'accounting';

    public const MODULE_SALES = 'sales';

    public const MODULE_SECURITY = 'security';

    public const MODULE_MENU = 'menu';

    /** The public site's contact person and the customer photos shown on it. */
    public const MODULE_SITE = 'site';

    /** Every customer review: hide, take a photo down, or delete. */
    public const MODULE_REVIEWS = 'reviews';

    /**
     * The single source of truth for RBAC: routes and the sidebar both read this map.
     *
     * @var array<string, list<string>>
     */
    public const MODULE_ROLES = [
        self::MODULE_MRP => [self::ROLE_ADMIN, self::ROLE_WAREHOUSE],
        self::MODULE_ORDERS => [self::ROLE_ADMIN, self::ROLE_WAREHOUSE],
        self::MODULE_HR => [self::ROLE_ADMIN, self::ROLE_HR],
        self::MODULE_ACCOUNTING => [self::ROLE_ADMIN, self::ROLE_ACCOUNTANT],
        self::MODULE_SALES => [self::ROLE_ADMIN],
        self::MODULE_SECURITY => [self::ROLE_ADMIN],
        self::MODULE_MENU => [self::ROLE_ADMIN],
        self::MODULE_SITE => [self::ROLE_ADMIN],
        self::MODULE_REVIEWS => [self::ROLE_ADMIN],
    ];

    /**
     * @var array<string, string>
     */
    private const MODULE_HOME_ROUTES = [
        self::MODULE_ORDERS => 'staff.orders.index',
        self::MODULE_MRP => 'staff.mrp.index',
        self::MODULE_HR => 'staff.hr.index',
        self::MODULE_ACCOUNTING => 'staff.accounting.index',
        self::MODULE_SALES => 'staff.sales.index',
    ];

    public function hasRole(string ...$roles): bool
    {
        return in_array($this->role, $roles, true);
    }

    public function isAdmin(): bool
    {
        return $this->hasRole(self::ROLE_ADMIN);
    }

    /**
     * Whether a module is switched off on the web (see config/staff.php).
     */
    public static function isModuleHidden(string $module): bool
    {
        return in_array($module, config('staff.hidden_modules', []), true);
    }

    public function canAccessModule(string $module): bool
    {
        return ! self::isModuleHidden($module) && $this->hasRole(...self::MODULE_ROLES[$module]);
    }

    /**
     * Where this account lands after signing in: the first module its role can open.
     */
    public function homeRouteName(): string
    {
        foreach (self::MODULE_HOME_ROUTES as $module => $routeName) {
            if ($this->canAccessModule($module)) {
                return $routeName;
            }
        }

        abort(403);
    }

    public function loginRouteName(): string
    {
        return $this->isAdmin() ? 'admin.login' : 'staff.login';
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}
