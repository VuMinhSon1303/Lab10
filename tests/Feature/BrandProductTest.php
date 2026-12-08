<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Brand;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class BrandProductTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_from_brand_pages(): void
    {
        $this->get('/add-brand-product')->assertRedirect('/admin');
        $this->get('/all-brand-product')->assertRedirect('/admin');
    }

    public function test_admin_can_create_and_view_a_brand(): void
    {
        $session = $this->adminSession();

        $this->withSession($session)
            ->post('/save-brand-product', [
                'brand_name' => 'Nike',
                'brand_slug' => 'nike',
                'brand_desc' => 'Thương hiệu thể thao.',
                'brand_status' => '1',
            ])
            ->assertRedirect(route('brand-product.index'));

        $this->assertDatabaseHas('tbl_brand', [
            'brand_name' => 'Nike',
            'brand_slug' => 'nike',
            'brand_desc' => 'Thương hiệu thể thao.',
            'brand_status' => 1,
        ]);

        $this->withSession($session)
            ->get('/all-brand-product')
            ->assertOk()
            ->assertSeeText('Nike')
            ->assertSeeText('nike');
    }

    public function test_homepage_shows_only_active_brands_in_newest_first_order(): void
    {
        Brand::create([
            'brand_name' => 'Nike',
            'brand_slug' => 'nike',
            'brand_desc' => 'Thương hiệu thể thao.',
            'brand_status' => true,
        ]);
        Brand::create([
            'brand_name' => 'Thương hiệu đã ẩn',
            'brand_slug' => 'thuong-hieu-da-an',
            'brand_desc' => 'Thương hiệu không hiển thị.',
            'brand_status' => false,
        ]);
        Brand::create([
            'brand_name' => 'Adidas',
            'brand_slug' => 'adidas',
            'brand_desc' => 'Thương hiệu thể thao khác.',
            'brand_status' => true,
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSeeInOrder(['Adidas', 'Nike'])
            ->assertDontSeeText('Thương hiệu đã ẩn');
    }

    public function test_brand_slug_must_be_unique(): void
    {
        Brand::create([
            'brand_name' => 'Nike',
            'brand_slug' => 'nike',
            'brand_desc' => 'Thương hiệu thể thao.',
            'brand_status' => true,
        ]);

        $this->withSession($this->adminSession())
            ->from('/add-brand-product')
            ->post('/save-brand-product', [
                'brand_name' => 'Nike khác',
                'brand_slug' => 'nike',
                'brand_desc' => 'Mô tả.',
                'brand_status' => '1',
            ])
            ->assertRedirect('/add-brand-product')
            ->assertSessionHasErrors('brand_slug');
    }

    public function test_admin_can_update_toggle_and_delete_a_brand(): void
    {
        $brand = Brand::create([
            'brand_name' => 'Nike',
            'brand_slug' => 'nike',
            'brand_desc' => 'Thương hiệu thể thao.',
            'brand_status' => true,
        ]);
        $session = $this->adminSession();

        $this->withSession($session)
            ->get('/edit-brand-product/'.$brand->brand_id)
            ->assertOk()
            ->assertSeeText('Sửa thương hiệu sản phẩm')
            ->assertSee('value="Nike"', false)
            ->assertSee('value="nike"', false);

        $this->withSession($session)
            ->put('/update-brand-product/'.$brand->brand_id, [
                'brand_name' => 'Nike Sportswear',
                'brand_slug' => 'nike-sportswear',
                'brand_desc' => 'Quần áo và phụ kiện thể thao.',
                'brand_status' => '1',
            ])
            ->assertRedirect(route('brand-product.index'));

        $this->assertDatabaseHas('tbl_brand', [
            'brand_id' => $brand->brand_id,
            'brand_name' => 'Nike Sportswear',
            'brand_slug' => 'nike-sportswear',
        ]);

        $this->withSession($session)
            ->patch('/toggle-brand-product/'.$brand->brand_id)
            ->assertRedirect(route('brand-product.index'));
        $this->assertDatabaseHas('tbl_brand', [
            'brand_id' => $brand->brand_id,
            'brand_status' => 0,
        ]);

        $this->withSession($session)
            ->delete('/delete-brand-product/'.$brand->brand_id)
            ->assertRedirect(route('brand-product.index'));
        $this->assertDatabaseMissing('tbl_brand', [
            'brand_id' => $brand->brand_id,
        ]);
    }

    private function adminSession(): array
    {
        $admin = Admin::create([
            'admin_email' => 'brand-admin@example.test',
            'admin_password' => Hash::make('correct-password'),
            'admin_name' => 'Brand Admin',
            'admin_phone' => '0123456789',
        ]);

        return [
            'admin_id' => $admin->admin_id,
            'admin_name' => $admin->admin_name,
        ];
    }
}
