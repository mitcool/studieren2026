<?php

namespace Tests\Feature;

use App\Models\SiteFile;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class LlmsTxtTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutMiddleware(\App\Http\Middleware\VerifyCsrfToken::class);
    }

    private function admin(): User
    {
        $user = new User();
        $user->forceFill([
            'name' => 'Llms Test',
            'phone' => '',
            'email' => 'llms-test-'.uniqid().'@example.com',
            'password' => password_hash('secret123', PASSWORD_BCRYPT),
        ])->save();
        return $user;
    }

    public function test_public_llms_txt_serves_saved_content_as_plain_text(): void
    {
        SiteFile::updateOrCreate(['name' => 'llms.txt'], ['content' => "# Saved content\n"]);

        $response = $this->get('/llms.txt');
        $response->assertOk();
        $this->assertStringStartsWith('text/plain', $response->headers->get('Content-Type'));
        $this->assertSame("# Saved content\n", $response->getContent());
    }

    public function test_falls_back_to_default_when_nothing_saved(): void
    {
        SiteFile::where('name', 'llms.txt')->delete();

        $this->assertSame(SiteFile::defaultContent('llms.txt'), $this->get('/llms.txt')->getContent());
        $this->assertStringContainsString('# Promotionsberatung.net', SiteFile::defaultContent('llms.txt'));
    }

    public function test_guest_cannot_edit(): void
    {
        $this->get('/admin/llms-txt')->assertRedirect();
        $this->post('/admin/llms-txt', ['content' => 'hacked'])->assertRedirect();
        $this->assertNotSame("hacked\n", SiteFile::contentOf('llms.txt'));
    }

    public function test_admin_can_edit_and_restore_default(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->get('/admin/llms-txt')->assertOk()->assertSee('llms.txt');

        $this->actingAs($admin)->post('/admin/llms-txt', ['content' => "# New\r\n\r\n> Summary"])
            ->assertRedirect(route('admin-llms-txt'));
        $this->assertSame("# New\n\n> Summary\n", $this->get('/llms.txt')->getContent());

        $this->actingAs($admin)->post('/admin/llms-txt', ['content' => ''])->assertSessionHasErrors('content');

        $this->actingAs($admin)->post('/admin/llms-txt/reset')->assertRedirect(route('admin-llms-txt'));
        $this->assertSame(SiteFile::defaultContent('llms.txt'), SiteFile::contentOf('llms.txt'));
    }
}
