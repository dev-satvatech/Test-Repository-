<?php

namespace Tests\Feature;

use App\Models\ContactInquiry;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContactInquiryTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @return array<string, string>
     */
    private function validPayload(array $overrides = []): array
    {
        return array_merge([
            'full_name' => 'Jane Cooper',
            'email' => 'Jane@Example.com',
            'company' => 'Acme Inc.',
            'project_type' => 'web-app-design',
            'budget_range' => '25k-50k',
            'message' => 'We are building a new analytics dashboard and need help with UX.',
        ], $overrides);
    }

    public function test_home_page_renders_all_sections(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        foreach (['home', 'about', 'services', 'work', 'process', 'testimonials', 'contact'] as $id) {
            $response->assertSee('id="'.$id.'"', false);
        }
        $response->assertSee('name="_token"', false);
        $response->assertSee('<meta property="og:title"', false);
    }

    public function test_inquiry_is_stored_via_json_request(): void
    {
        $response = $this->postJson(route('contact.store'), $this->validPayload());

        $response->assertCreated()->assertJsonStructure(['message']);
        $this->assertDatabaseHas('contact_inquiries', [
            'full_name' => 'Jane Cooper',
            'email' => 'jane@example.com',
            'project_type' => 'web-app-design',
            'budget_range' => '25k-50k',
            'status' => 'new',
        ]);
    }

    public function test_inquiry_is_stored_via_standard_form_post(): void
    {
        $response = $this->from('/')->post(route('contact.store'), $this->validPayload());

        $response->assertRedirect(route('home').'#contact');
        $response->assertSessionHas('contact_success');
        $this->assertSame(1, ContactInquiry::count());
    }

    public function test_validation_errors_are_returned(): void
    {
        $response = $this->postJson(route('contact.store'), [
            'full_name' => '',
            'email' => 'not-an-email',
            'project_type' => 'invalid',
            'budget_range' => '',
            'message' => 'Too short',
        ]);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors(['full_name', 'email', 'project_type', 'budget_range', 'message']);
        $this->assertSame(0, ContactInquiry::count());
    }

    public function test_non_js_validation_redirects_back_to_contact_section(): void
    {
        $response = $this->from('/')->post(route('contact.store'), $this->validPayload(['email' => 'nope']));

        $response->assertRedirect(route('home').'#contact');
        $response->assertSessionHasErrors('email');
    }

    public function test_honeypot_blocks_bots(): void
    {
        $this->postJson(route('contact.store'), $this->validPayload(['website' => 'http://spam.test']))
            ->assertUnprocessable();

        $this->assertSame(0, ContactInquiry::count());
    }

    public function test_flash_message_escapes_user_input(): void
    {
        $this->from('/')->post(route('contact.store'), $this->validPayload(['full_name' => '<b>Bob</b> Smith']));

        $this->get('/')
            ->assertSee('&lt;b&gt;Bob&lt;/b&gt;', false)
            ->assertDontSee('<b>Bob</b>', false);
    }
}
