<?php

namespace Tests\Feature;

use App\Models\PortfolioSettings;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PortfolioAdminTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_dashboard_requires_an_admin_session(): void
    {
        $this->get(route('admin.dashboard'))
            ->assertRedirect(route('admin.login'));
    }

    public function test_admin_login_explains_when_the_account_is_not_configured(): void
    {
        $this->get(route('admin.login'))
            ->assertOk()
            ->assertSee('L’accès administrateur n’est pas encore activé.');
    }

    public function test_admin_can_sign_in_and_update_portfolio_content_and_contacts(): void
    {
        User::create([
            'name' => 'Portfolio administrator',
            'email' => 'admin@example.com',
            'password' => 'correct-horse-battery',
            'is_admin' => true,
        ]);

        $this->post(route('admin.authenticate'), [
            'email' => 'admin@example.com',
            'password' => 'correct-horse-battery',
        ])->assertRedirect(route('admin.dashboard'));

        $this->put(route('admin.update'), [
            'about_intro' => 'Je conçois des applications web.',
            'about_body' => 'Je suis passionné par Laravel et les bases de données.',
            'contact_email' => 'adam@example.com',
            'contact_phone' => '+212 600 111 222',
            'contact_whatsapp' => '+212 600 333 444',
        ])->assertRedirect(route('admin.dashboard'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('portfolio_settings', [
            'about_intro' => 'Je conçois des applications web.',
            'about_body' => 'Je suis passionné par Laravel et les bases de données.',
            'contact_email' => 'adam@example.com',
            'contact_phone' => '+212 600 111 222',
            'contact_whatsapp' => '+212 600 333 444',
        ]);

        $this->get(route('portfolio'))
            ->assertOk()
            ->assertSee('Je conçois des applications web.')
            ->assertSee('Je suis passionné par Laravel et les bases de données.')
            ->assertSee('mailto:adam@example.com', false)
            ->assertSee('href="https://wa.me/212600333444"', false)
            ->assertSee('href="tel:+212600111222"', false);
    }

    public function test_non_admin_accounts_cannot_open_admin_dashboard(): void
    {
        $user = User::create([
            'name' => 'Visitor',
            'email' => 'visitor@example.com',
            'password' => 'a-regular-account-password',
            'is_admin' => false,
        ]);

        $this->actingAs($user)
            ->get(route('admin.dashboard'))
            ->assertForbidden();
    }

    public function test_contact_settings_reject_invalid_phone_characters(): void
    {
        $admin = User::create([
            'name' => 'Portfolio administrator',
            'email' => 'admin@example.com',
            'password' => 'correct-horse-battery',
            'is_admin' => true,
        ]);

        $this->actingAs($admin)
            ->put(route('admin.update'), [
                'about_intro' => 'Présentation.',
                'about_body' => 'Description.',
                'contact_email' => 'adam@example.com',
                'contact_phone' => 'not-a-number',
                'contact_whatsapp' => '+212 600 111 222',
            ])
            ->assertSessionHasErrors('contact_phone');

        $this->assertSame(
            '+212 783 698 328',
            PortfolioSettings::query()->firstOrFail()->contact_phone,
        );
    }
}
