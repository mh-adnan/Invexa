<?php

namespace Tests\Feature\Admin;

use App\Constants\Permissions;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SidebarTest extends TestCase
{
    use RefreshDatabase;

    public function test_super_admin_sees_all_sidebar_items()
    {
        $admin = User::factory()->create(['user_type' => 'admin']);
        $this->actingAs($admin);

        $response = $this->get(route('admin.dashboard'));
        $response->assertStatus(200);

        // Inertia props should contain the new permissions structure
        $page = $response->inertiaPage();
        $auth = $page['props']['auth'];
        $availablePermissions = collect($auth['available_permissions']);

        // Check for new sections
        $this->assertTrue($availablePermissions->contains('label', 'Catalog'));
        $this->assertTrue($availablePermissions->contains('label', 'Inventory'));
        $this->assertTrue($availablePermissions->contains('label', 'Purchase'));
        $this->assertTrue($availablePermissions->contains('label', 'Sales'));
        $this->assertTrue($availablePermissions->contains('label', 'Reports'));

        // Check for specific sub-modules
        $catalog = $availablePermissions->firstWhere('label', 'Catalog');
        $this->assertNotEmpty($catalog['sub_modules']);
        // Check keys exist in sub_modules (Permissions.php uses constants as keys)
        $this->assertArrayHasKey(Permissions::PRODUCTS_view, $catalog['sub_modules']);

        // Verify URL is relative
        $productModule = $catalog['sub_modules'][Permissions::PRODUCTS_view];
        $this->assertStringStartsWith('/', $productModule['url']);
        $this->assertStringNotContainsString('http', $productModule['url']);
    }
}
