<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\CategoryProduct;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class CategoryProductTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_from_category_pages(): void
    {
        $this->get('/add-category-product')->assertRedirect('/admin');
        $this->get('/all-category-product')->assertRedirect('/admin');
    }

    public function test_admin_can_create_and_view_a_category(): void
    {
        $admin = $this->createAdmin();
        $session = [
            'admin_id' => $admin->admin_id,
            'admin_name' => $admin->admin_name,
        ];

        $this->withSession($session)
            ->post('/save-category-product', [
                'category_product_name' => 'Áo thun',
                'slug_category_product' => 'ao-thun',
                'category_product_desc' => 'Danh mục áo thun',
                'category_product_keywords' => 'áo, thun',
                'category_product_status' => '1',
            ])
            ->assertRedirect(route('category-product.index'));

        $this->assertDatabaseHas('tbl_category_product', [
            'category_product_name' => 'Áo thun',
            'slug_category_product' => 'ao-thun',
            'category_product_keywords' => 'áo, thun',
            'category_product_status' => 1,
        ]);

        $this->withSession($session)
            ->get('/all-category-product')
            ->assertOk()
            ->assertSeeText('Áo thun')
            ->assertSeeText('ao-thun');
    }

    public function test_homepage_shows_only_active_categories_in_newest_first_order(): void
    {
        CategoryProduct::create([
            'category_product_name' => 'Danh mục cũ',
            'slug_category_product' => 'danh-muc-cu',
            'category_product_status' => true,
        ]);
        CategoryProduct::create([
            'category_product_name' => 'Danh mục đã ẩn',
            'slug_category_product' => 'danh-muc-da-an',
            'category_product_status' => false,
        ]);
        CategoryProduct::create([
            'category_product_name' => 'Danh mục mới',
            'slug_category_product' => 'danh-muc-moi',
            'category_product_status' => true,
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSeeInOrder(['Danh mục mới', 'Danh mục cũ'])
            ->assertDontSeeText('Danh mục đã ẩn')
            ->assertSee('/danh-muc-san-pham/danh-muc-moi');
    }

    public function test_category_link_opens_only_for_active_categories(): void
    {
        CategoryProduct::create([
            'category_product_name' => 'Phụ kiện',
            'slug_category_product' => 'phu-kien',
            'category_product_status' => true,
        ]);
        CategoryProduct::create([
            'category_product_name' => 'Danh mục ẩn',
            'slug_category_product' => 'danh-muc-an',
            'category_product_status' => false,
        ]);

        $this->get('/danh-muc-san-pham/phu-kien')
            ->assertOk()
            ->assertSeeText('Sản phẩm thuộc danh mục: Phụ kiện');
        $this->get('/danh-muc-san-pham/danh-muc-an')->assertNotFound();
    }

    public function test_category_slug_must_be_unique(): void
    {
        $admin = $this->createAdmin();
        CategoryProduct::create([
            'category_product_name' => 'Áo',
            'slug_category_product' => 'ao',
            'category_product_status' => true,
        ]);

        $this->withSession([
            'admin_id' => $admin->admin_id,
            'admin_name' => $admin->admin_name,
        ])->from('/add-category-product')
            ->post('/save-category-product', [
                'category_product_name' => 'Áo khác',
                'slug_category_product' => 'ao',
                'category_product_status' => '1',
            ])
            ->assertRedirect('/add-category-product')
            ->assertSessionHasErrors('slug_category_product');
    }

    public function test_admin_can_update_toggle_and_delete_a_category(): void
    {
        $admin = $this->createAdmin();
        $category = CategoryProduct::create([
            'category_product_name' => 'Áo',
            'slug_category_product' => 'ao',
            'category_product_status' => true,
        ]);
        $session = [
            'admin_id' => $admin->admin_id,
            'admin_name' => $admin->admin_name,
        ];

        $this->withSession($session)
            ->put('/update-category-product/'.$category->category_id, [
                'category_product_name' => 'Áo thun',
                'slug_category_product' => 'ao-thun',
                'category_product_status' => '1',
            ])
            ->assertRedirect(route('category-product.index'));
        $this->assertDatabaseHas('tbl_category_product', [
            'category_id' => $category->category_id,
            'category_product_name' => 'Áo thun',
            'slug_category_product' => 'ao-thun',
        ]);

        $this->withSession($session)
            ->patch('/toggle-category-product/'.$category->category_id)
            ->assertRedirect(route('category-product.index'));
        $this->assertDatabaseHas('tbl_category_product', [
            'category_id' => $category->category_id,
            'category_product_status' => 0,
        ]);

        $this->withSession($session)
            ->delete('/delete-category-product/'.$category->category_id)
            ->assertRedirect(route('category-product.index'));
        $this->assertDatabaseMissing('tbl_category_product', [
            'category_id' => $category->category_id,
        ]);
    }

    private function createAdmin(): Admin
    {
        return Admin::create([
            'admin_email' => 'category-admin@example.test',
            'admin_password' => Hash::make('correct-password'),
            'admin_name' => 'Category Admin',
            'admin_phone' => '0123456789',
        ]);
    }
}
