<?php

use App\Models\User;

dataset('public topics', [
    ['/theoretical-metaphysics-research', 'Theoretical Metaphysics Research', 'The framework in five stages'],
    ['/music', 'Music by White House Rap', 'Recordings and releases'],
    ['/mineral-resources', 'Mineral Resources', 'The data from GOCE'],
    ['/psychological-wellbeing', 'Psychological Wellbeing', 'Ten-Minute Yoga with Marie-Therese'],
    ['/topics/notice-board', 'Notice Board', 'No notices published yet'],
    ['/topics/members-chat', 'Members Chat', 'Community discussions'],
    ['/topics/intellectual-property', 'Intellectual Property', 'Working with original material'],
]);

test('the homepage displays the rollercoaster hero and links to the public topics', function () {
    $response = $this->get('/');

    $response->assertOk()
        ->assertSee('data-hero-video="'.asset('media/rollercoaster-hero.mp4').'"', false)
        ->assertSeeText(['Physics, gravity data', 'and songs.', 'Request NDA access'])
        ->assertSee('href="'.url('/topics').'"', false)
        ->assertSee('href="'.route('contact').'#nda-access"', false)
        ->assertSee('href="https://authorcolmbenedict.com/"', false);

    foreach (['/theoretical-metaphysics-research', '/music', '/mineral-resources', '/psychological-wellbeing', '/topics/notice-board', '/topics/members-chat', '/topics/intellectual-property'] as $path) {
        $response->assertSee('href="'.url($path).'"', false);
    }
});

test('the topics page lists the seven public topic cards', function () {
    $response = $this->get('/topics');

    $response->assertOk()
        ->assertSeeText('Explore topics')
        ->assertSeeInOrder([
            '<ul aria-label="Topics"',
            'Theoretical Metaphysics Research',
            'Music',
            'Mineral Resources',
            'Psychological Wellbeing',
            'Notice Board',
            'Members Chat',
            'Intellectual Property',
            '</ul>',
        ], false)
        ->assertSee('href="'.url('/psychological-wellbeing').'"', false);
});

test('public topic pages show their own title and introduction', function (string $path, string $title, string $heading) {
    $response = $this->get($path);

    $response->assertOk()
        ->assertSeeText([$title, $heading])
        ->assertSee('href="'.url('/topics').'"', false);
})->with('public topics');

test('older topic links redirect to the new canonical pages', function (string $slug) {
    $response = $this->get('/topics/'.$slug);

    $response->assertMovedPermanently()->assertLocation(url('/'.$slug));
})->with(['theoretical-metaphysics-research', 'mineral-resources', 'music', 'psychological-wellbeing']);

test('the wellbeing page links to its canonical URL', function () {
    $response = $this->get('/psychological-wellbeing');

    $response->assertOk()->assertSee('<link rel="canonical" href="'.url('/psychological-wellbeing').'">', false);
});

test('new informational pages are public and discoverable', function (string $path, string $heading) {
    $response = $this->get($path);

    $response->assertOk()
        ->assertSeeText($heading)
        ->assertSee('<link rel="canonical" href="'.url($path).'">', false);
})->with([
    ['/about', 'About the project'],
    ['/contact', 'Contact and collaboration'],
]);

test('contact topics open email drafts using the supplied address', function () {
    $response = $this->get('/contact');

    $response->assertOk()
        ->assertSee('mailto:info@white-house-rap.com?subject=NDA%20access', false)
        ->assertSee('mailto:info@white-house-rap.com?subject=Music', false);
});

test('unknown topic pages return a branded not found response', function () {
    $response = $this->get('/topics/unknown');

    $response->assertNotFound()->assertSeeText('Page not found')->assertSee('White House Rap');
});

test('membership shows the monthly price and sign up link to guests', function () {
    config()->set('features.membership', true);

    $response = $this->get('/membership');

    $response->assertOk()
        ->assertSeeText(['$5', 'per month', 'New subscriptions are currently unavailable.'])
        ->assertSee('href="'.route('register').'"', false);
});

test('checkout and signing screens require an authenticated account', function (string $path) {
    config()->set('features.membership', true);

    $response = $this->get($path);

    $response->assertRedirect(route('login'));
})->with(['/membership/checkout', '/membership/nda']);

test('checkout and signing screens require a verified email address', function (string $path) {
    config()->set('features.membership', true);
    $this->actingAs(User::factory()->unverified()->make());

    $response = $this->get($path);

    $response->assertRedirect(route('verification.notice'));
})->with(['/membership/checkout', '/membership/nda']);

test('verified users can view the unavailable checkout and signing states', function (string $path, string $notice) {
    config()->set('features.membership', true);
    $this->actingAs(User::factory()->make());

    $response = $this->get($path);

    $response->assertOk()->assertSeeText($notice);
})->with([
    ['/membership/checkout', 'Worldpay checkout is currently unavailable.'],
    ['/membership/nda', 'Awaiting the approved agreement'],
]);

test('disabled public account pages return not found', function (string $method, string $path) {
    config()->set('features.accounts', false);

    $response = $this->call($method, $path);

    $response->assertNotFound();
})->with([
    ['GET', '/login'],
    ['POST', '/login'],
    ['GET', '/register'],
    ['POST', '/register'],
    ['GET', '/dashboard'],
    ['GET', '/membership'],
    ['GET', '/membership/checkout'],
    ['GET', '/membership/nda'],
]);

test('public navigation omits links to disabled account pages', function () {
    config()->set('features.accounts', false);

    $response = $this->get('/');

    $response->assertOk()->assertDontSee([
        'href="'.url('/login').'"',
        'href="'.url('/register').'"',
        'href="'.url('/dashboard').'"',
        'href="'.url('/membership').'"',
    ], false);
});

test('existing sessions can log out while account pages are disabled', function () {
    config()->set('features.accounts', false);
    $this->actingAs(User::factory()->make());

    $response = $this->post(route('logout'));

    $response->assertRedirect('/');
    $this->assertGuest();
});

test('the sitemap lists public pages and omits account screens', function () {
    $response = $this->get('/sitemap.xml');

    $response->assertOk()
        ->assertHeader('Content-Type', 'application/xml; charset=UTF-8')
        ->assertSee('<loc>'.url('/topics').'</loc>', false)
        ->assertSee('<loc>'.url('/music').'</loc>', false)
        ->assertSee('<loc>'.url('/about').'</loc>', false)
        ->assertSee('<loc>'.url('/contact').'</loc>', false)
        ->assertSee('<loc>'.url('/psychological-wellbeing').'</loc>', false)
        ->assertDontSee(url('/topics/psychological-wellbeing'))
        ->assertDontSee(url('/topics/music'))
        ->assertDontSee(url('/membership'))
        ->assertDontSee(url('/membership/checkout'))
        ->assertDontSee(url('/membership/nda'))
        ->assertDontSee(url('/dashboard'));
});
