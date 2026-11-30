<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Score;
use App\Models\Student;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class PortfolioDemoTest extends TestCase
{
    use RefreshDatabase;

    public function test_demo_seeder_populates_all_roles_and_academic_data(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->assertTrue(User::where('username', 'demo.admin')->exists());
        $this->assertTrue(User::where('username', 'demo.guru')->exists());
        $this->assertTrue(User::where('username', '2026001')->exists());
        $this->assertGreaterThanOrEqual(24, Student::count());
        $this->assertGreaterThanOrEqual(12, Course::count());
        $this->assertGreaterThan(0, Score::count());
    }

    public function test_demo_accounts_can_login_and_view_their_dashboards(): void
    {
        $this->seed(DatabaseSeeder::class);

        $cases = [
            ['demo.admin', '/admin/dashboard'],
            ['demo.guru', '/guru/dashboard'],
            ['2026001', '/student/dashboard'],
        ];

        foreach ($cases as [$username, $expectedRoute]) {
            $response = $this->post('/login', [
                'username' => $username,
                'password' => 'demo123',
            ]);

            $response->assertRedirect('/2fa/verify');
            $this->get('/2fa/verify')->assertOk();

            // Wrong OTP should fail
            $this->post('/2fa/verify', ['code' => '000000'])
                ->assertSessionHasErrors('code');

            // Valid dummy Microsoft Authenticator OTP should log in
            $this->post('/2fa/verify', ['code' => '123456'])
                ->assertRedirect($expectedRoute);

            $this->get($expectedRoute)->assertOk();
            $this->post('/logout');
        }
    }

    public function test_demo_account_cannot_change_password(): void
    {
        $this->seed(DatabaseSeeder::class);
        $demoAdmin = User::where('username', 'demo.admin')->firstOrFail();

        $this->actingAs($demoAdmin)->get('/account-settings')->assertOk();

        $response = $this->actingAs($demoAdmin)->post('/profile/update', [
            'name' => 'Admin Demo Portfolio',
            'password' => 'newpass123',
            'password_confirmation' => 'newpass123',
        ]);

        $response->assertSessionHasErrors('password');
        $this->assertTrue(Hash::check('demo123', $demoAdmin->fresh()->password));
    }
}
