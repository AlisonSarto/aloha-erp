<?php

namespace Tests\Feature;

use App\Filament\Resources\Products\Pages\CreateProduct;
use App\Filament\Resources\Products\Pages\EditProduct;
use App\Filament\Resources\Products\Pages\ListProducts;
use App\Filament\Resources\Products\ProductResource;
use App\Models\Product;
use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Livewire\Livewire;
use Tests\TestCase;

class ProductManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Filament::setCurrentPanel('admin');
        $this->actingAs(User::factory()->create());
    }

    public function test_product_list_uses_portuguese_by_default_and_preserves_an_explicit_locale(): void
    {
        $this->assertSame('pt_BR', app()->getLocale());
        $this->assertSame('Produtos', ProductResource::getNavigationLabel());

        Livewire::test(ListProducts::class)
            ->assertSee('Nenhum produto cadastrado');

        app()->setLocale('en');

        $this->assertSame('Products', ProductResource::getNavigationLabel());
        $this->assertSame('No products yet', __('products.empty.heading'));
    }

    public function test_valid_product_is_persisted_from_the_create_page(): void
    {
        Livewire::test(CreateProduct::class)
            ->fillForm([
                'name' => 'Café especial',
                'code' => 'CAFE-001',
                'description' => 'Grãos torrados',
                'price' => '29.90',
                'is_active' => true,
            ])
            ->assertSchemaStateSet([
                'name' => 'Café especial',
                'code' => 'CAFE-001',
                'description' => 'Grãos torrados',
                'price' => '29.90',
                'is_active' => true,
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $this->assertDatabaseHas('products', [
            'name' => 'Café especial',
            'code' => 'CAFE-001',
            'description' => 'Grãos torrados',
            'price' => 29.90,
            'is_active' => true,
        ]);
    }

    public function test_product_name_is_required(): void
    {
        Livewire::test(CreateProduct::class)
            ->fillForm([
                'name' => '',
                'code' => 'CAFE-002',
                'price' => '0.00',
            ])
            ->call('create')
            ->assertHasFormErrors(['name' => 'required']);

        $this->assertDatabaseCount('products', 0);
    }

    public function test_product_code_must_be_unique(): void
    {
        $product = Product::factory()->create(['code' => 'CAFE-003']);

        Livewire::test(CreateProduct::class)
            ->fillForm([
                'name' => 'Produto duplicado',
                'code' => $product->code,
                'price' => '12.00',
            ])
            ->call('create')
            ->assertHasFormErrors(['code' => 'unique']);

        $this->assertDatabaseCount('products', 1);
    }

    public function test_product_price_cannot_be_negative(): void
    {
        Livewire::test(CreateProduct::class)
            ->fillForm([
                'name' => 'Preço inválido',
                'code' => 'CAFE-004',
                'price' => '-0.01',
            ])
            ->call('create')
            ->assertHasFormErrors(['price' => 'min']);

        $this->assertDatabaseCount('products', 0);
    }

    public function test_postgres_rejects_negative_product_prices_in_the_database(): void
    {
        if (DB::getDriverName() !== 'pgsql') {
            $this->markTestSkipped('This database constraint is PostgreSQL-specific.');
        }

        try {
            Product::factory()->create(['price' => '-0.01']);
            $this->fail('PostgreSQL accepted a negative product price.');
        } catch (QueryException $exception) {
            $this->assertStringContainsString('products_price_non_negative', $exception->getMessage());
        }
    }

    public function test_product_can_be_edited_and_deleted_from_the_panel(): void
    {
        $product = Product::factory()->create([
            'name' => 'Produto antigo',
            'code' => 'CAFE-005',
        ]);

        Livewire::test(EditProduct::class, ['record' => $product->getRouteKey()])
            ->fillForm([
                'name' => 'Produto atualizado',
                'code' => 'CAFE-005',
                'description' => null,
                'price' => '18.50',
                'is_active' => false,
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'name' => 'Produto atualizado',
            'is_active' => false,
        ]);

        Livewire::test(ListProducts::class)
            ->callTableAction('delete', $product->fresh());

        $this->assertDatabaseMissing('products', ['id' => $product->id]);
    }

    public function test_product_list_is_paginated(): void
    {
        $products = Product::factory()
            ->count(11)
            ->sequence(fn ($sequence): array => [
                'name' => sprintf('Product %02d', $sequence->index + 1),
            ])
            ->create();

        Livewire::test(ListProducts::class)
            ->set('tableRecordsPerPage', 5)
            ->assertCanSeeTableRecords($products->take(5))
            ->assertCanNotSeeTableRecords($products->skip(5))
            ->call('setPage', 2)
            ->assertCanSeeTableRecords($products->skip(5)->take(5))
            ->assertCanNotSeeTableRecords([$products->last()]);
    }

    public function test_product_list_can_search_by_name_or_code(): void
    {
        $matchingProduct = Product::factory()->create([
            'name' => 'Café arábica',
            'code' => 'ARABICA-01',
        ]);
        $otherProduct = Product::factory()->create([
            'name' => 'Chá verde',
            'code' => 'CHA-01',
        ]);

        Livewire::test(ListProducts::class)
            ->assertCanSeeTableRecords([$matchingProduct, $otherProduct])
            ->searchTable('ARABICA-01')
            ->assertCanSeeTableRecords([$matchingProduct])
            ->assertCanNotSeeTableRecords([$otherProduct])
            ->searchTable('Café arábica')
            ->assertCanSeeTableRecords([$matchingProduct])
            ->assertCanNotSeeTableRecords([$otherProduct]);
    }
}
