<?php

use App\Livewire\CreateContactMe;
use App\Mail\SendEmailToMe;
use App\Models\ContactMe;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Livewire\Features\SupportTesting\Testable;
use Livewire\Livewire;

uses(RefreshDatabase::class);

beforeEach(function () {
    Mail::fake();
});

function fillContactForm(Testable $component): Testable
{
    return $component
        ->set('first_name', 'Juan')
        ->set('last_name', 'Santos')
        ->set('email', 'juan@example.com')
        ->set('message', 'Hello, this is a test message.');
}

it('renders the hidden honeypot fields in the contact form', function () {
    $this->get(route('contact-me'))
        ->assertStatus(200)
        ->assertSee('extra_fields.my_name')
        ->assertSee('extra_fields.valid_from');
});

it('saves and emails consecutive messages sent from the same page', function () {
    $component = Livewire::test(CreateContactMe::class);
    $this->travel(2)->seconds();

    fillContactForm($component)
        ->call('create_contact_me')
        ->assertHasNoErrors()
        ->assertSet('first_name', null);

    fillContactForm($component)
        ->call('create_contact_me')
        ->assertHasNoErrors();

    expect(ContactMe::count())->toBe(2);
    Mail::assertSent(SendEmailToMe::class, 2);
});

it('blocks a message when the honeypot field is filled', function () {
    $component = Livewire::test(CreateContactMe::class);
    $this->travel(2)->seconds();

    fillContactForm($component)
        ->set('extra_fields.my_name', 'I am a bot')
        ->call('create_contact_me')
        ->assertForbidden();

    expect(ContactMe::count())->toBe(0);
    Mail::assertNothingSent();
});

it('blocks a message that is sent too fast', function () {
    $this->freezeTime();

    fillContactForm(Livewire::test(CreateContactMe::class))
        ->call('create_contact_me')
        ->assertForbidden();

    expect(ContactMe::count())->toBe(0);
    Mail::assertNothingSent();
});
