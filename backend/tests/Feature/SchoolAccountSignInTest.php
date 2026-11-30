<?php

namespace Tests\Feature;

use App\Models\User;
use App\Support\AllowedEmailDomains;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\FakesGoogleSignIn;
use Tests\TestCase;

/**
 * Customers sign in with their CSPC school Google account, @my.cspc.edu.ph
 * (GOOGLE_ALLOWED_DOMAINS). Any other Google account is turned away before
 * a customer account is made or opened. Staff and admins can use any
 * address, since an admin gave them the role.
 */
class SchoolAccountSignInTest extends TestCase
{
    use FakesGoogleSignIn;
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config(['fablab.allowed_email_domains' => 'my.cspc.edu.ph']);
    }

    /** @param  array<string, mixed>  $extra */
    private function account(string $role, string $email, array $extra = []): User
    {
        return User::create(array_merge([
            'fullname' => 'Lab Person', 'email' => $email, 'password' => null, 'role' => $role,
            'contact_number' => '09171234567', 'phone_verified' => true, 'email_verified_at' => now(),
        ], $extra));
    }

    public function test_a_school_account_makes_a_customer_account(): void
    {
        $this->returnFromGoogle('juan.delacruz@my.cspc.edu.ph', 'Juan Dela Cruz')
            ->assertRedirect(route('profile.complete'));

        $this->assertAuthenticatedAs(User::where('email', 'juan.delacruz@my.cspc.edu.ph')->sole(), 'web');
    }

    public function test_any_other_google_account_is_turned_away_and_no_account_is_made(): void
    {
        $this->returnFromGoogle('juan@gmail.com')
            ->assertRedirect(route('login'))
            ->assertSessionHas('error', 'Only CSPC school accounts (@my.cspc.edu.ph) can sign in, and juan@gmail.com is not one. Try again and choose your school account.');

        $this->assertGuest('web');
        $this->assertSame(0, User::count());

        // The card says so, where it stays.
        $this->get('/login')->assertSee('juan@gmail.com is not one.');
    }

    public function test_a_customer_account_from_before_the_rule_is_turned_away_too(): void
    {
        $this->account('customer', 'old.customer@gmail.com');

        $this->returnFromGoogle('old.customer@gmail.com')->assertRedirect(route('login'))->assertSessionHas('error');
        $this->assertGuest('web');
    }

    public function test_staff_and_admins_sign_in_from_any_address(): void
    {
        $staff = $this->account('staff', 'lab.tech@gmail.com');
        $this->returnFromGoogle('lab.tech@gmail.com')->assertRedirect(route('staff.dashboard'));
        $this->assertAuthenticatedAs($staff, 'web');

        auth('web')->logout();

        $admin = $this->account('admin', 'fablab.head@yahoo.com');
        $this->returnFromGoogle('fablab.head@yahoo.com')->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($admin, 'web');
    }

    public function test_the_domain_has_to_match_exactly(): void
    {
        foreach (['juan@cspc.edu.ph', 'juan@x.my.cspc.edu.ph', 'juan@my.cspc.edu.ph.example.com', 'juan@notmy.cspc.edu.ph'] as $email) {
            $this->returnFromGoogle($email)->assertRedirect(route('login'));
            $this->assertGuest('web');
        }
        $this->assertSame(0, User::count());

        // Capitals don't matter.
        $this->returnFromGoogle('Juan@MY.CSPC.EDU.PH')->assertRedirect(route('profile.complete'));
    }

    public function test_more_domains_can_be_allowed_or_none(): void
    {
        config(['fablab.allowed_email_domains' => ' my.cspc.edu.ph, @CSPC.edu.ph ,']);
        $this->assertSame(['my.cspc.edu.ph', 'cspc.edu.ph'], AllowedEmailDomains::all());
        $this->assertSame('@my.cspc.edu.ph or @cspc.edu.ph', AllowedEmailDomains::describe());
        $this->returnFromGoogle('teacher@cspc.edu.ph')->assertRedirect(route('profile.complete'));

        auth('web')->logout();

        // Blank: any Google account.
        config(['fablab.allowed_email_domains' => '']);
        $this->assertFalse(AllowedEmailDomains::restricted());
        $this->returnFromGoogle('anyone@gmail.com')->assertRedirect(route('profile.complete'));
    }

    public function test_the_sign_in_card_says_which_account_to_use(): void
    {
        $this->get('/login')->assertOk()
            ->assertSee('your CSPC school account')
            ->assertSee('<strong class="auth-domain">@my.cspc.edu.ph</strong>', false);

        config(['fablab.allowed_email_domains' => '']);
        $this->get('/login')->assertOk()->assertSee('your Google account')->assertDontSee('school account');
    }

    /**
     * Google's account chooser always opens, so someone already signed in to
     * Google with a personal account can pick their school one.
     */
    public function test_google_always_offers_the_account_chooser(): void
    {
        config([
            'services.google.client_id' => 'test-client',
            'services.google.client_secret' => 'test-secret',
            'services.google.redirect' => 'http://localhost/auth/google/callback',
        ]);

        $location = $this->get(route('auth.google'))->assertRedirect()->headers->get('Location');

        $this->assertStringStartsWith('https://accounts.google.com/', $location);
        $this->assertStringContainsString('prompt=select_account', $location);
    }
}
