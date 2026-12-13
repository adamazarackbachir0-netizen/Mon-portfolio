<?php

namespace Tests\Feature;

use App\Mail\ContactMessageMail;
use App\Models\Experience;
use App\Models\Parcours;
use App\Models\PortfolioSettings;
use App\Models\Projet;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Symfony\Component\Mailer\Exception\TransportException;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_portfolio_returns_a_successful_response(): void
    {
        $response = $this->get('/');
        $response->assertOk()->assertSee('Adam Mahamat');
    }

    public function test_header_uses_home_icon_and_footer_keeps_only_center_text(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('class="fa-solid fa-house"', false)
            ->assertSee('Portfolio personnel · '.date('Y'))
            ->assertDontSee('Retour en haut')
            ->assertDontSee('footer-top');
    }

    public function test_education_cards_show_a_photo_slot_when_the_image_is_missing(): void
    {
        Parcours::create([
            'annee' => '2024',
            'diplome' => 'Baccalauréat scientifique',
            'etablissement' => 'Lycée Franco-Arabe d’Abéché',
            'image' => 'images/education-placeholder-test.jpg',
            'ordre' => 1,
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('Lycée Franco-Arabe d’Abéché')
            ->assertSee('Ajoute une photo')
            ->assertSee('images/education-placeholder-test.jpg');
    }

    public function test_experience_card_shows_its_photo_when_the_image_exists(): void
    {
        Experience::create([
            'poste' => 'Agent cartographe',
            'entreprise' => 'INSEED',
            'periode' => 'Mars 2025 – Septembre 2025',
            'lieu' => 'N’Djamena, Tchad',
            'description' => 'Collecte et organisation de données géographiques.',
            'type' => 'Expérience professionnelle',
            'image' => 'images/inseed.jpg',
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('alt="Photo de INSEED"', false)
            ->assertSee('images/inseed.jpg');
    }

    public function test_projects_show_demo_links_only_when_a_demo_url_exists(): void
    {
        Projet::create([
            'titre' => 'Plateforme de location immobilière',
            'technologies' => 'Laravel',
            'description' => 'Plateforme de location.',
            'lien_demo' => 'https://location-essaouira.vercel.app',
        ]);
        Projet::create([
            'titre' => 'Gestion sécurisée des accès',
            'technologies' => 'Laravel',
            'description' => 'Projet en cours de développement.',
        ]);

        $response = $this->get('/');

        $response->assertOk()
            ->assertSee('href="https://location-essaouira.vercel.app"', false)
            ->assertSee('Visiter le site')
            ->assertSee('Gestion sécurisée des accès');

        $this->assertSame(1, substr_count($response->getContent(), 'class="project-link"'));
    }

    public function test_contact_form_validates_required_fields(): void
    {
        $this->post('/contact', [])
            ->assertSessionHasErrors(['nom', 'email', 'sujet', 'contenu']);
    }

    public function test_contact_form_emails_and_saves_a_valid_message(): void
    {
        Mail::fake();
        PortfolioSettings::query()->firstOrFail()->update(['contact_email' => 'adam@example.com']);
        config()->set('mail.default', 'smtp');

        $this->post('/contact', [
            'nom' => 'Testeur',
            'email' => 'testeur@example.com',
            'sujet' => 'Opportunité',
            'contenu' => 'Bonjour, je souhaite échanger avec vous.',
        ])->assertRedirect(route('portfolio').'#contact');

        Mail::assertSent(ContactMessageMail::class, fn (ContactMessageMail $mail): bool => $mail->hasTo('adam@example.com'));

        $this->assertDatabaseHas('messages', [
            'nom' => 'Testeur',
            'email' => 'testeur@example.com',
            'sujet' => 'Opportunité',
        ]);
    }

    public function test_contact_form_does_not_claim_success_when_email_is_unconfigured(): void
    {
        Mail::fake();
        PortfolioSettings::query()->firstOrFail()->update(['contact_email' => null]);
        config()->set('mail.default', 'log');

        $this->post('/contact', [
            'nom' => 'Testeur',
            'email' => 'testeur@example.com',
            'sujet' => 'Opportunité',
            'contenu' => 'Bonjour, je souhaite échanger avec vous.',
        ])->assertRedirect(route('portfolio').'#contact')
            ->assertSessionHas('error');

        $this->assertDatabaseCount('messages', 0);
    }

    public function test_contact_form_reports_smtp_failure_without_saving_a_message(): void
    {
        PortfolioSettings::query()->firstOrFail()->update(['contact_email' => 'adam@example.com']);
        config()->set('mail.default', 'smtp');
        Mail::shouldReceive('to')
            ->once()
            ->with('adam@example.com')
            ->andThrow(new TransportException('SMTP indisponible'));

        $this->post('/contact', [
            'nom' => 'Testeur',
            'email' => 'testeur@example.com',
            'sujet' => 'Opportunité',
            'contenu' => 'Bonjour, je souhaite échanger avec vous.',
        ])->assertRedirect(route('portfolio').'#contact')
            ->assertSessionHas('error', 'Le message n’a pas pu être envoyé. Veuillez réessayer plus tard.');

        $this->assertDatabaseCount('messages', 0);
    }

    public function test_contact_links_use_the_configured_phone_numbers(): void
    {
        PortfolioSettings::query()->firstOrFail()->update([
            'contact_whatsapp' => '+1 (555) 123-4567',
            'contact_phone' => '+1 (555) 765-4321',
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('href="https://wa.me/15551234567"', false)
            ->assertSee('href="tel:+15557654321"', false);
    }
}
