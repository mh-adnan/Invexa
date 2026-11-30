<?php

namespace App\Constants;

class Permissions
{
    // Section: System
    public const SECTION_SYSTEM = 'system_section';
    public const DASHBOARD_VIEW = 'dashboard_view';
    public const ACTIVITY_LOG = 'activity_log';

    // Section: Account
    public const SECTION_ACCOUNT = 'account_section';
    public const MEMBER_DIRECTORY = 'member_directory';
    public const ACCESS_ROLES = 'access_roles';

    // Section: Business
    public const SECTION_BUSINESS = 'business_settings';
    public const BUSINESS_BRANDING = 'business_branding';
    public const LEGAL_MANAGEMENT = 'legal_management';
    public const BUSINESS_LOGIC = 'business_logic';

    // Section: Catalog
    public const SECTION_CATALOG = 'catalog_section';
    public const PRODUCTS_view = 'products_view';
    public const CATEGORIES_VIEW = 'categories_view';
    public const UNITS_VIEW = 'units_view';
    public const TAX_CONFIG_VIEW = 'tax_config_view';

    // Section: Inventory
    public const SECTION_INVENTORY = 'inventory_section';
    public const ACCESS_INVENTORY = 'access_inventory';
    public const WAREHOUSES_VIEW = 'warehouses_view';
    public const STOCK_VIEW = 'stock_view';
    public const TRANSFERS_VIEW = 'transfers_view';
    public const ADJUSTMENTS_VIEW = 'adjustments_view';
    public const BATCHES_VIEW = 'batches_view';
    public const SERIALS_VIEW = 'serials_view';

    // Section: Purchase
    public const SECTION_PURCHASE = 'purchase_section';
    public const SUPPLIERS_VIEW = 'suppliers_view';
    public const PURCHASE_ORDERS_VIEW = 'purchase_orders_view';
    public const PURCHASE_RECEIVES_VIEW = 'purchase_receives_view';

    // Section: Sales
    public const SECTION_SALES = 'sales_section';
    public const CUSTOMERS_VIEW = 'customers_view';
    public const SALES_ORDERS_VIEW = 'sales_orders_view';
    public const SALES_INVOICES_VIEW = 'sales_invoices_view';

    // Section: Reports
    public const SECTION_REPORTS = 'reports_section';
    public const REPORT_STOCK_STATUS = 'report_stock_status';
    public const REPORT_MOVEMENTS = 'report_movements';
    public const REPORT_EXPIRY = 'report_expiry';
    public const REPORT_LOW_STOCK = 'report_low_stock';


    public static function getAll(): array
    {
        return [
            self::SECTION_SYSTEM => [
                'label' => 'Dashboard',
                'icon' => 'LayoutDashboard',
                'sub_modules' => [
                    self::DASHBOARD_VIEW => [
                        'label' => 'Dashboard',
                        'description' => 'View system health and metrics',
                        'route' => 'admin.dashboard',
                        'icon' => 'Activity',
                    ],
                    self::CATEGORIES_VIEW => [
                        'label' => 'Categories',
                        'route' => 'admin.inventory.categories.index',
                        'icon' => 'Tags',
                    ],
                    self::UNITS_VIEW => [
                        'label' => 'Units',
                        'route' => 'admin.inventory.units.index',
                        'icon' => 'Scale',
                    ],
                    self::TAX_CONFIG_VIEW => [
                        'label' => 'Tax Settings',
                        'route' => 'admin.inventory.tax-configs.index',
                        'icon' => 'Settings',
                    ],
                    self::PRODUCTS_view => [
                        'label' => 'Products',
                        'route' => 'admin.inventory.products.index',
                        'icon' => 'Package',
                    ],
                ],
            ],

            self::SECTION_INVENTORY => [
                'label' => 'Inventory',
                'icon' => 'Layers',
                'sub_modules' => [
                    self::WAREHOUSES_VIEW => [
                        'label' => 'Warehouses',
                        'route' => 'admin.inventory.warehouses.index',
                        'icon' => 'Factory', // Or Building
                    ],
                    self::STOCK_VIEW => [
                        'label' => 'In Stock',
                        'route' => 'admin.inventory.stock.index',
                        'icon' => 'Package',
                    ],
                    self::TRANSFERS_VIEW => [
                        'label' => 'Transfers',
                        'route' => 'admin.inventory.transfers.index',
                        'icon' => 'ArrowRightLeft',
                    ],
                    self::ADJUSTMENTS_VIEW => [
                        'label' => 'Adjustments',
                        'route' => 'admin.inventory.adjustments.index',
                        'icon' => 'Scale',
                    ],
                    self::BATCHES_VIEW => [
                        'label' => 'Batches',
                        'route' => 'admin.inventory.batches.index',
                        'icon' => 'Layers',
                    ],
                    self::SERIALS_VIEW => [
                        'label' => 'Serials',
                        'route' => 'admin.inventory.serials.index',
                        'icon' => 'History', // Or something else
                    ],
                ]
            ],
            self::SECTION_PURCHASE => [
                'label' => 'Purchase',
                'icon' => 'Truck',
                'sub_modules' => [
                    self::SUPPLIERS_VIEW => [
                        'label' => 'Suppliers',
                        'route' => 'admin.purchase.suppliers.index',
                        'icon' => 'Users',
                    ],
                    self::PURCHASE_ORDERS_VIEW => [
                        'label' => 'Orders',
                        'route' => 'admin.purchase.orders.index',
                        'icon' => 'FileText',
                    ],
                    self::PURCHASE_RECEIVES_VIEW => [
                        'label' => 'Receives',
                        'route' => 'admin.purchase.receives.index',
                        'icon' => 'ClipboardList',
                    ],
                ]
            ],
            self::SECTION_SALES => [
                'label' => 'Sales',
                'icon' => 'ShoppingCart',
                'sub_modules' => [
                    self::CUSTOMERS_VIEW => [
                        'label' => 'Customers',
                        'route' => 'admin.sales.customers.index',
                        'icon' => 'Users',
                    ],
                    self::SALES_ORDERS_VIEW => [
                        'label' => 'Orders',
                        'route' => 'admin.sales.orders.index',
                        'icon' => 'FileText',
                    ],
                    self::SALES_INVOICES_VIEW => [
                        'label' => 'Invoices',
                        'route' => 'admin.sales.invoices.index',
                        'icon' => 'FileStack', // Or FileText
                    ],
                ]
            ],
            self::SECTION_REPORTS => [
                'label' => 'Reports',
                'icon' => 'BarChart2',
                'sub_modules' => [
                    self::REPORT_STOCK_STATUS => [
                        'label' => 'Stock Status',
                        'route' => 'admin.inventory.reports.stock-status',
                        'icon' => 'BarChart2',
                    ],
                    self::REPORT_MOVEMENTS => [
                        'label' => 'Movements',
                        'route' => 'admin.inventory.reports.stock-movements',
                        'icon' => 'Activity',
                    ],
                    self::REPORT_EXPIRY => [
                        'label' => 'Expiry',
                        'route' => 'admin.inventory.reports.expiry',
                        'icon' => 'History',
                    ],
                    self::REPORT_LOW_STOCK => [
                        'label' => 'Low Stock',
                        'route' => 'admin.inventory.reports.low-stock',
                        'icon' => 'Zap',
                    ],
                ]
            ],
            self::SECTION_ACCOUNT => [
                'label' => 'Account',
                'icon' => 'Users',
                'sub_modules' => [
                    self::MEMBER_DIRECTORY => [
                        'label' => 'Member Directory',
                        'description' => 'Manage member identities and access levels',
                        'route' => 'admin.users.index',
                        'icon' => 'Users',
                    ],
                    self::ACCESS_ROLES => [
                        'label' => 'Access Roles',
                        'description' => 'Configure roles and security boundaries',
                        'route' => 'admin.roles.index',
                        'icon' => 'ShieldCheck',
                    ],
                ],
            ],
            self::SECTION_BUSINESS => [
                'label' => 'Settings',
                'icon' => 'Briefcase',
                'sub_modules' => [
                    self::BUSINESS_BRANDING => [
                        'label' => 'Branding',
                        'description' => 'Manage organization visual identity',
                        'route' => 'admin.business.branding',
                        'icon' => 'Palette',
                    ],
                    self::LEGAL_MANAGEMENT => [
                        'label' => 'Legal',
                        'description' => 'Manage legal documents (Privacy, Terms, etc.)',
                        'route' => 'admin.legal.index',
                        'icon' => 'Scale',
                    ],
                    self::BUSINESS_LOGIC => [
                        'label' => 'Business',
                        'description' => 'Manage business settings (Currency, Timezone, Country)',
                        'route' => 'admin.business.settings.index',
                        'icon' => 'Settings',
                    ],
                    self::ACTIVITY_LOG => [
                        'label' => 'Activity Logs',
                        'description' => 'View system activity logs and audit trail',
                        'route' => 'admin.activity_logs.index',
                        'icon' => 'History',
                    ],

                ],
            ],
        ];
    }
}
