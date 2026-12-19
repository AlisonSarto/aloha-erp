<?php

namespace Tests\Feature;

use Tests\TestCase;

class RootRedirectTest extends TestCase
{
    public function test_unauthenticated_admin_visit_redirects_to_native_login(): void
    {
        $this->get('/admin')
            ->assertRedirect('/admin/login');
    }
}
