<?php

namespace Tests\Feature;

use App\Models\User;
use Tests\TestCase;

class SecurityAuthorizationTest extends TestCase
{
    public function test_public_pages_are_available(): void
    {
        $this->get('/')->assertOk();
        $this->get('/login')->assertOk();
        $this->get('/register')->assertOk();
    }

    public function test_protected_page_requires_authentication(): void
    {
        $this->get('/admin/dashboard')->assertRedirect('/login');
        $this->get('/produk-saya')->assertRedirect('/login');
        $this->get('/pembeli/dashboard')->assertRedirect('/login');
    }

    public function test_admin_page_rejects_other_roles(): void
    {
        $user = new User();
        $user->id = 900001;
        $user->nama_lengkap = 'Pembeli Uji';
        $user->role = 'Pembeli';

        $this->actingAs($user)
            ->get('/admin/dashboard')
            ->assertForbidden();
    }

    public function test_petani_page_rejects_pembeli(): void
    {
        $user = new User();
        $user->id = 900002;
        $user->nama_lengkap = 'Pembeli Uji';
        $user->role = 'Pembeli';

        $this->actingAs($user)
            ->get('/produk-saya')
            ->assertForbidden();
    }

    public function test_logout_requires_post(): void
    {
        $this->get('/logout')->assertMethodNotAllowed();
    }

    public function test_logout_invalidates_session_and_prevents_authenticated_page_caching(): void
    {
        $user = new User();
        $user->id = 900003;
        $user->nama_lengkap = 'Admin Uji';
        $user->role = 'Admin';

        $this->actingAs($user)
            ->post('/logout')
            ->assertRedirect('/login')
            ->assertHeader('Cache-Control', 'no-store, private');

        $this->get('/admin/dashboard')
            ->assertRedirect('/login');
    }
}
