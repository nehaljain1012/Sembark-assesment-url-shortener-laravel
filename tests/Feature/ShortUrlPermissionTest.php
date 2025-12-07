<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Company;
use App\Models\Role;
use App\Models\ShortUrl;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ShortUrlPermissionTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        
        $roles = ['SuperAdmin', 'Admin', 'Member', 'Sales', 'Manager'];
        foreach ($roles as $roleName) {
            Role::create(['name' => $roleName]);
        }
    }

    /** @test */
    public function test_admin_cannot_create_short_urls()
    {
        $company = Company::create(['name' => 'Test Company']);
        $adminRole = Role::where('name', 'Admin')->first();
        
        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@test.com',
            'password' => bcrypt('password'),
            'company_id' => $company->id,
            'role_id' => $adminRole->id,
        ]);

        $response = $this->actingAs($admin)->get('/short-urls/create');
        
        $response->assertStatus(403);
    }

    /** @test */
    public function test_member_cannot_create_short_urls()
    {
        $company = Company::create(['name' => 'Test Company']);
        $memberRole = Role::where('name', 'Member')->first();
        
        $member = User::create([
            'name' => 'Member User',
            'email' => 'member@test.com',
            'password' => bcrypt('password'),
            'company_id' => $company->id,
            'role_id' => $memberRole->id,
        ]);

        $response = $this->actingAs($member)->get('/short-urls/create');
        
        $response->assertStatus(403);
    }

    /** @test */
    public function test_superadmin_cannot_create_short_urls()
    {
        $superAdminRole = Role::where('name', 'SuperAdmin')->first();
        
        $superAdmin = User::create([
            'name' => 'Super Admin',
            'email' => 'superadmin@test.com',
            'password' => bcrypt('password'),
            'company_id' => null,
            'role_id' => $superAdminRole->id,
        ]);

        $response = $this->actingAs($superAdmin)->get('/short-urls/create');
        
        $response->assertStatus(403);
    }

    /** @test */
    public function test_admin_can_only_see_urls_not_created_in_their_company()
    {
        $company1 = Company::create(['name' => 'Company 1']);
        $company2 = Company::create(['name' => 'Company 2']);
        
        $adminRole = Role::where('name', 'Admin')->first();
        $salesRole = Role::where('name', 'Sales')->first();

        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@test.com',
            'password' => bcrypt('password'),
            'company_id' => $company1->id,
            'role_id' => $adminRole->id,
        ]);

        $salesUser1 = User::create([
            'name' => 'Sales User 1',
            'email' => 'sales1@test.com',
            'password' => bcrypt('password'),
            'company_id' => $company1->id,
            'role_id' => $salesRole->id,
        ]);

        $salesUser2 = User::create([
            'name' => 'Sales User 2',
            'email' => 'sales2@test.com',
            'password' => bcrypt('password'),
            'company_id' => $company2->id,
            'role_id' => $salesRole->id,
        ]);

        $urlInOwnCompany = ShortUrl::create([
            'short_code' => 'abc123',
            'original_url' => 'https://example1.com',
            'user_id' => $salesUser1->id,
            'company_id' => $company1->id,
        ]);

        $urlInOtherCompany = ShortUrl::create([
            'short_code' => 'xyz789',
            'original_url' => 'https://example2.com',
            'user_id' => $salesUser2->id,
            'company_id' => $company2->id,
        ]);

        $response = $this->actingAs($admin)->get('/short-urls');
        
        $response->assertStatus(200);
        $response->assertDontSee('abc123'); 
        $response->assertSee('xyz789'); 
    }

    /** @test */
    public function test_member_can_only_see_urls_not_created_by_themselves()
    {
        $company = Company::create(['name' => 'Test Company']);
        
        $memberRole = Role::where('name', 'Member')->first();
        $salesRole = Role::where('name', 'Sales')->first();

        $member = User::create([
            'name' => 'Member User',
            'email' => 'member@test.com',
            'password' => bcrypt('password'),
            'company_id' => $company->id,
            'role_id' => $memberRole->id,
        ]);

        $salesUser = User::create([
            'name' => 'Sales User',
            'email' => 'sales@test.com',
            'password' => bcrypt('password'),
            'company_id' => $company->id,
            'role_id' => $salesRole->id,
        ]);

        $urlByMember = ShortUrl::create([
            'short_code' => 'mem123',
            'original_url' => 'https://example1.com',
            'user_id' => $member->id,
            'company_id' => $company->id,
        ]);

        $urlByOther = ShortUrl::create([
            'short_code' => 'oth456',
            'original_url' => 'https://example2.com',
            'user_id' => $salesUser->id,
            'company_id' => $company->id,
        ]);

        $response = $this->actingAs($member)->get('/short-urls');
        
        $response->assertStatus(200);
        $response->assertDontSee('mem123'); 
        $response->assertSee('oth456'); 
    }

    /** @test */
    public function test_short_urls_are_not_publicly_accessible()
    {
        $company = Company::create(['name' => 'Test Company']);
        $salesRole = Role::where('name', 'Sales')->first();
        
        $salesUser = User::create([
            'name' => 'Sales User',
            'email' => 'sales@test.com',
            'password' => bcrypt('password'),
            'company_id' => $company->id,
            'role_id' => $salesRole->id,
        ]);

        $shortUrl = ShortUrl::create([
            'short_code' => 'test123',
            'original_url' => 'https://example.com',
            'user_id' => $salesUser->id,
            'company_id' => $company->id,
        ]);

        $response = $this->get('/s/test123');
        
        $response->assertRedirect('/login');
    }
}