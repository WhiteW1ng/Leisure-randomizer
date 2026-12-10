<?php

namespace Tests\Feature;

use App\Models\AdminLog;
use App\Models\Idea;
use App\Models\Season;
use App\Models\SuggestedIdea;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Notification;
use Illuminate\Auth\Notifications\ResetPassword;
use Tests\TestCase;

/**
 * Тесты по итогам ИИ-аудита (пара 9). Каждый тест привязан к подсказке модели (см. ai-audit.md).
 */
class AiAuditTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    private function admin(): User
    {
        $admin = User::factory()->create();
        $admin->forceFill(['is_admin' => true])->save();

        return $admin;
    }

    private function pending(): SuggestedIdea
    {
        Season::firstOrCreate(['name' => 'зима']);

        return SuggestedIdea::forceCreate([
            'user_id' => User::factory()->create()->id,
            'title' => 'Идея на проверку',
            'description' => 'Описание',
            'status' => 'pending',
            'created_at' => now(),
            'seasons' => ['зима'],
            'location_types' => ['дома'],
        ]);
    }

    // ---------- LAR-01: гонка approve/reject ----------

    /**
     * Моделируем худшее чередование: reject уже прочитал заявку как pending,
     * и прямо перед его UPDATE успевает выполниться approve другого админа.
     */
    public function test_lar01_reject_cannot_overwrite_a_concurrent_approve(): void
    {
        $suggested = $this->pending();
        $admin = $this->admin();
        $other = $this->admin();
        $fired = false;

        DB::beforeExecuting(function ($query, $bindings) use (&$fired, $suggested, $other) {
            if (! $fired && str_starts_with(strtolower($query), 'update "suggested_ideas"') && in_array('rejected', $bindings, true)) {
                $fired = true;
                $this->actingAs($other)->post('/admin/suggested-ideas/'.$suggested->id.'/approve');
            }
        });

        $this->actingAs($admin)->post('/admin/suggested-ideas/'.$suggested->id.'/reject');

        $this->assertTrue($fired, 'чередование не сработало');
        $this->assertSame(1, Idea::count());
        $this->assertSame('approved', $suggested->fresh()->status);
        $this->assertSame(0, AdminLog::where('action', 'reject')->count());
    }

    private function flashedErrors(): array
    {
        $errors = session('errors');
        if ($errors instanceof \Illuminate\Support\ViewErrorBag) {
            return $errors->getBag('default')->all();
        }

        return $errors ? array_values(\Illuminate\Support\Arr::flatten((array) $errors)) : [];
    }

    // ---------- LAR-02: перебор email через сброс пароля ----------

    public function test_lar02_forgot_password_answers_the_same_for_known_and_unknown_email(): void
    {
        Notification::fake();
        $user = User::factory()->create();

        $known = $this->from('/forgot-password')->post('/forgot-password', ['email' => $user->email]);
        $knownStatus = session('status');
        $knownErrors = $this->flashedErrors();

        $this->flushSession();

        $unknown = $this->from('/forgot-password')->post('/forgot-password', ['email' => 'nobody-'.uniqid().'@example.com']);
        $unknownStatus = session('status');
        $unknownErrors = $this->flashedErrors();

        $this->assertSame($known->getTargetUrl(), $unknown->getTargetUrl());
        $this->assertSame($knownStatus, $unknownStatus);
        $this->assertSame($knownErrors, $unknownErrors);
        Notification::assertSentToTimes($user, ResetPassword::class, 1);
        Notification::assertCount(1);
    }

    // ---------- F-01: CSP ----------

    public function test_f01_csp_weakened_only_by_documented_unsafe_eval(): void
    {
        $csp = $this->get('/login')->headers->get('Content-Security-Policy');
        preg_match("/script-src ([^;]*)/", $csp, $m);

        $this->assertStringNotContainsString("'unsafe-inline'", $m[1], 'script-src не должен разрешать inline-скрипты');
        $this->assertStringContainsString("'nonce-", $m[1]);
        $this->assertStringContainsString("'unsafe-eval'", $m[1], 'если директиву убрали, обновите KNOWN-ISSUES.md (пункт про Alpine CSP)');
    }

    // ---------- F-02 / F-03 / DEP-01 / DEP-04: боевой профиль окружения ----------

    private function envFile(string $name): array
    {
        $this->assertFileExists(base_path($name));
        $vars = [];
        foreach (File::lines(base_path($name)) as $line) {
            if (preg_match('/^([A-Z0-9_]+)=(.*)$/', trim($line), $m)) {
                $vars[$m[1]] = trim($m[2], "\"' ");
            }
        }

        return $vars;
    }

    public function test_f02_f03_dep01_production_env_profile_is_safe(): void
    {
        $env = $this->envFile('.env.production.example');

        $this->assertSame('production', $env['APP_ENV']);
        $this->assertSame('false', $env['APP_DEBUG']);
        $this->assertSame('true', $env['SESSION_SECURE_COOKIE']);
        $this->assertStringStartsWith('https://', $env['APP_URL']);
        $this->assertNotSame('log', $env['MAIL_MAILER'], 'mailer log пишет ссылки сброса пароля в файл журнала');
        $this->assertSame('', $env['APP_KEY'] ?? '');
        $this->assertSame('', $env['AWS_SECRET_ACCESS_KEY'] ?? '');
    }

    // ---------- DEP-02: .gitignore ----------

    public function test_dep02_every_env_variant_is_ignored_except_examples(): void
    {
        $ignore = File::get(base_path('.gitignore'));

        $this->assertMatchesRegularExpression('/^\.env\.\*$/m', $ignore);
        $this->assertMatchesRegularExpression('/^!\.env\.example$/m', $ignore);
        $this->assertMatchesRegularExpression('/^!\.env\.production\.example$/m', $ignore);
    }
}
