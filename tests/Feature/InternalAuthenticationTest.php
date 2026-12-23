<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Http\Middleware\ValidateCsrfToken;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Routing\Middleware\ThrottleRequests;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Tests\TestCase;

class InternalAuthenticationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutMiddleware(ValidateCsrfToken::class);
        $this->withoutMiddleware(ThrottleRequests::class);
    }

    /** @test */
    public function all_seven_test_accounts_can_complete_login_logout_login_cycle(): void
    {
        $accounts = [
            ['username' => 'admin', 'email' => 'admin.asap@example.test', 'role' => 'admin_dinas', 'route' => 'internal.admin.dashboard'],
            ['username' => 'pimpinan', 'email' => 'pimpinan.asap@example.test', 'role' => 'pimpinan', 'route' => 'internal.leadership.dashboard'],
            ['username' => 'operator', 'email' => 'operator.asap@example.test', 'role' => 'operator_pusat', 'route' => 'internal.operator.dashboard'],
            ['username' => 'petugas', 'email' => 'petugas.asap@example.test', 'role' => 'petugas_lapangan', 'route' => 'internal.petugas.tasks'],
            ['username' => 'bnpb', 'email' => 'mitra.bnpb@example.test', 'role' => 'mitra_bnpb', 'route' => 'internal.mitra.bnpb.dashboard'],
            ['username' => 'polri', 'email' => 'mitra.polri@example.test', 'role' => 'mitra_polri', 'route' => 'internal.mitra.polri.burning'],
            ['username' => 'bpbd', 'email' => 'mitra.bpbd@example.test', 'role' => 'mitra_bpbd_damkar', 'route' => 'internal.mitra.bpbd.assignments'],
        ];

        foreach ($accounts as $account) {
            $role = Role::create(['name' => Str::headline($account['role']), 'slug' => $account['role']]);
            User::create([
                'role_id' => $role->id,
                'name' => $account['username'],
                'username' => $account['username'],
                'email' => $account['email'],
                'password' => '123',
                'is_active' => true,
            ]);
        }

        foreach ($accounts as $account) {
            $this->withSession(['url.intended' => $account['username'] === 'admin' ? url('/') : route('internal.login.form')]);

            $response = $this->post('/internal/login', [
                'login' => '  '.strtoupper($account['username']).'  ',
                'password' => '123',
            ]);

            $response->assertStatus(302)
                ->assertRedirect(route($account['route']))
                ->assertSessionMissing('url.intended');
            $this->get(route($account['route']))->assertOk();
            $this->post(route('internal.logout'))->assertStatus(302)->assertRedirect(route('internal.login.form'));

            $response = $this->post('/internal/login', [
                'login' => '  '.strtoupper($account['email']).'  ',
                'password' => '123',
            ]);

            $response->assertStatus(302)->assertRedirect(route($account['route']));
            $this->post(route('internal.logout'))->assertStatus(302)->assertRedirect(route('internal.login.form'));
        }
    }

    /** @test */
    public function all_seven_seed_accounts_can_post_to_the_documented_login_url(): void
    {
        $this->seed();

        $accounts = [
            ['username' => 'admin', 'route' => 'internal.admin.dashboard'],
            ['username' => 'pimpinan', 'route' => 'internal.leadership.dashboard'],
            ['username' => 'operator', 'route' => 'internal.operator.dashboard'],
            ['username' => 'petugas', 'route' => 'internal.petugas.tasks'],
            ['username' => 'bnpb', 'route' => 'internal.mitra.bnpb.dashboard'],
            ['username' => 'polri', 'route' => 'internal.mitra.polri.burning'],
            ['username' => 'bpbd', 'route' => 'internal.mitra.bpbd.assignments'],
        ];

        foreach ($accounts as $account) {
            $user = User::where('username', $account['username'])->firstOrFail();

            $this->assertTrue($user->is_active);
            $this->assertTrue(Hash::check('123', $user->password));
        }

        foreach ($accounts as $account) {
            $this->post('/internal/login', [
                'login' => $account['username'],
                'password' => '123',
            ])->assertStatus(302)->assertRedirect(route($account['route']));

            $this->postJson(route('internal.logout'));
        }
    }

    /** @test */
    public function inactive_account_has_a_clear_error(): void
    {
        $role = Role::create(['name' => 'Administrator', 'slug' => 'admin_dinas']);
        User::create([
            'role_id' => $role->id,
            'name' => 'Admin nonaktif',
            'username' => 'nonaktif',
            'email' => 'nonaktif@example.test',
            'password' => '123',
            'is_active' => false,
        ]);

        $this->postJson(route('internal.login'), ['login' => 'nonaktif', 'password' => '123'])
            ->assertStatus(422)
            ->assertJsonPath('message', 'Akun tidak aktif. Hubungi administrator untuk mengaktifkan akun.');
    }

    /** @test */
    public function invalid_web_credentials_return_to_the_login_form_with_session_errors(): void
    {
        $response = $this->post(route('internal.login'), [
            'login' => 'admin',
            'password' => 'salah',
        ]);

        $response->assertStatus(302)
            ->assertRedirect(route('internal.login.form'))
            ->assertSessionHasErrors(['login' => 'Kredensial tidak valid.']);
        $this->assertFalse($response->headers->has('Content-Type') && str_contains((string) $response->headers->get('Content-Type'), 'application/json'));
    }
}
