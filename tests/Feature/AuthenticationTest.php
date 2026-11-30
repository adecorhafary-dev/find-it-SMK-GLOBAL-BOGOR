<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\AdminUserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_view_login_and_registration_forms(): void
    {
        $this->get(route('login'))->assertOk()->assertSee('name="_token"', false);
        $this->get(route('register'))->assertOk()->assertSee('name="_token"', false);
    }

    public function test_student_can_register_and_role_is_never_taken_from_request(): void
    {
        $response = $this->post(route('register.store'), [
            'nis' => '20260001',
            'nama' => 'Siswa Uji',
            'kelas' => 'XII RPL 1',
            'email' => 'siswa@example.test',
            'no_telp' => '08123456789',
            'password' => 'password-kuat',
            'password_confirmation' => 'password-kuat',
            'role' => 'admin',
        ]);

        $user = User::where('email', 'siswa@example.test')->firstOrFail();

        $response->assertRedirect(route('dashboard.siswa'));
        $this->assertSame('student', $user->role);
        $this->assertTrue(Hash::check('password-kuat', $user->password));
        $this->assertNotSame('password-kuat', $user->password);
        $this->assertAuthenticatedAs($user);
    }

    public function test_registration_rejects_duplicate_nis_and_email(): void
    {
        User::factory()->create([
            'nis' => '20260002',
            'email' => 'existing@example.test',
        ]);

        $this->from(route('register'))->post(route('register.store'), [
            'nis' => '20260002',
            'nama' => 'Siswa Baru',
            'kelas' => 'XI RPL 1',
            'email' => 'another@example.test',
            'password' => 'password-kuat',
            'password_confirmation' => 'password-kuat',
        ])->assertRedirect(route('register'))->assertSessionHasErrors('nis');

        $this->from(route('register'))->post(route('register.store'), [
            'nis' => '20260003',
            'nama' => 'Siswa Baru',
            'kelas' => 'XI RPL 1',
            'email' => 'existing@example.test',
            'password' => 'password-kuat',
            'password_confirmation' => 'password-kuat',
        ])->assertRedirect(route('register'))->assertSessionHasErrors('email');
    }

    public function test_student_and_admin_login_redirect_to_their_role_destinations(): void
    {
        $student = User::factory()->create([
            'email' => 'student@example.test',
            'password' => 'password-kuat',
            'role' => 'student',
        ]);

        $this->post(route('login.store'), [
            'email' => $student->email,
            'password' => 'password-kuat',
        ])->assertRedirect(route('dashboard.siswa'));

        auth()->logout();

        $admin = User::factory()->create([
            'email' => 'admin@example.test',
            'password' => 'password-kuat',
            'role' => 'admin',
        ]);

        $this->post(route('login.store'), [
            'email' => $admin->email,
            'password' => 'password-kuat',
        ])->assertRedirect(route('dashboard.admin'));
    }

    public function test_invalid_credentials_return_a_generic_error(): void
    {
        $this->from(route('login'))->post(route('login.store'), [
            'email' => 'unknown@example.test',
            'password' => 'password-salah',
        ])->assertRedirect(route('login'))->assertSessionHasErrors('email');
    }

    public function test_logout_invalidates_the_session_and_redirects_to_login(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user)->withSession(['logout_marker' => 'active']);

        $this->post(route('logout'))
            ->assertRedirect(route('login'))
            ->assertSessionMissing('logout_marker');

        $this->assertGuest();
    }

    public function test_account_data_remains_persisted_after_logout_and_next_login(): void
    {
        $user = User::factory()->create([
            'nis' => '20269999',
            'nama' => 'Akun Persisten',
            'email' => 'persisten@example.test',
            'password' => 'password-kuat',
        ]);

        $this->actingAs($user)->post(route('logout'))->assertRedirect(route('login'));
        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'nis' => '20269999',
            'email' => 'persisten@example.test',
        ]);

        $this->post(route('login.store'), [
            'email' => 'persisten@example.test',
            'password' => 'password-kuat',
        ])->assertRedirect(route('dashboard.siswa'));

        $this->assertAuthenticatedAs($user);
    }

    public function test_role_middleware_protects_student_and_admin_destinations(): void
    {
        $student = User::factory()->create(['role' => 'student']);
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($student)->get(route('dashboard.siswa'))->assertOk();
        $this->actingAs($student)->get(route('dashboard.admin'))->assertForbidden();
        $this->actingAs($admin)->get(route('dashboard.admin'))
            ->assertOk()->assertSee('Ringkasan operasional');
        $this->actingAs($admin)->get(route('dashboard.siswa'))->assertForbidden();
    }

    public function test_guest_is_redirected_to_login_from_protected_destinations(): void
    {
        $this->get(route('dashboard.admin'))->assertRedirect(route('login'));
        $this->get(route('dashboard.siswa'))->assertRedirect(route('login'));
    }

    public function test_admin_seeder_uses_configured_credentials_and_hashes_password(): void
    {
        config(['findit.admin' => [
            'nama' => 'Admin Lokal',
            'nis' => null,
            'email' => 'admin-local@example.test',
            'password' => 'password-lokal-uji',
        ]]);

        $this->seed(AdminUserSeeder::class);

        $admin = User::where('email', 'admin-local@example.test')->firstOrFail();

        $this->assertSame('admin', $admin->role);
        $this->assertTrue(Hash::check('password-lokal-uji', $admin->password));
    }
}
