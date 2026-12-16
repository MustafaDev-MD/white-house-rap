<?php

use App\Models\User;

dataset('public topics', [
    ['theoretical-metaphysics-research', 'Theoretical Metaphysics Research', 'Questions about reality'],
    ['music', 'Music', 'The craft behind the sound'],
    ['psychological-wellbeing', 'Psychological Wellbeing', 'Make time to reflect'],
    ['mineral-resources', 'Mineral Resources', 'From the ground up'],
    ['notice-board', 'Notice Board', 'No notices published yet'],
    ['members-chat', 'Members Chat', 'Community discussions'],
    ['intellectual-property', 'Intellectual Property', 'Working with original material'],
]);

test('the homepage links to all seven public topics', function () {
    $response = $this->get('/');

    $response->assertOk()
        ->assertSee('Play rollercoaster video')
        ->assertSee('href="'.url('/topics').'"', false);

    foreach (['theoretical-metaphysics-research', 'music', 'psychological-wellbeing', 'mineral-resources', 'notice-board', 'members-chat', 'intellectual-property'] as $slug) {
        $response->assertSee('href="'.url('/topics/'.$slug).'"', false);
    }
});

test('the topics page lists the seven topic cards', function () {
    $response = $this->get('/topics');

    $response->assertOk()
        ->assertSeeText('Explore topics')
        ->assertSeeInOrder([
            '<ul aria-label="Topics"',
            'Theoretical Metaphysics Research',
            'Music',
            'Psychological Wellbeing',
            'Mineral Resources',
            'Notice Board',
            'Members Chat',
            'Intellectual Property',
            '</ul>',
        ], false);
});

test('public topic pages show their own title and introduction', function (string $slug, string $title, string $heading) {
    $response = $this->get('/topics/'.$slug);

    $response->assertOk()
        ->assertSeeText([$title, $heading])
        ->assertSee('href="'.url('/topics').'"', false);
})->with('public topics');

test('unknown topic pages return a branded not found response', function () {
    $response = $this->get('/topics/unknown');

    $response->assertNotFound()->assertSeeText('Page not found')->assertSee('White House Rap');
});

test('membership shows the monthly price and sign up link to guests', function () {
    $response = $this->get('/membership');

    $response->assertOk()
        ->assertSeeText(['$5', 'per month', 'New subscriptions are currently unavailable.'])
        ->assertSee('href="'.route('register').'"', false);
});

test('checkout and signing screens require an authenticated account', function (string $path) {
    $response = $this->get($path);

    $response->assertRedirect(route('login'));
})->with(['/membership/checkout', '/membership/nda']);

test('checkout and signing screens require a verified email address', function (string $path) {
    $this->actingAs(User::factory()->unverified()->make());

    $response = $this->get($path);

    $response->assertRedirect(route('verification.notice'));
})->with(['/membership/checkout', '/membership/nda']);

test('verified users can view the unavailable checkout and signing states', function (string $path, string $notice) {
    $this->actingAs(User::factory()->make());

    $response = $this->get($path);

    $response->assertOk()->assertSeeText($notice);
})->with([
    ['/membership/checkout', 'Worldpay checkout is currently unavailable.'],
    ['/membership/nda', 'Awaiting the approved agreement'],
]);

test('the sitemap lists public pages and omits account screens', function () {
    $response = $this->get('/sitemap.xml');

    $response->assertOk()
        ->assertHeader('Content-Type', 'application/xml; charset=UTF-8')
        ->assertSee('<loc>'.url('/topics').'</loc>', false)
        ->assertSee('<loc>'.url('/topics/music').'</loc>', false)
        ->assertSee('<loc>'.url('/membership').'</loc>', false)
        ->assertDontSee(url('/membership/checkout'))
        ->assertDontSee(url('/membership/nda'))
        ->assertDontSee(url('/dashboard'));
});
