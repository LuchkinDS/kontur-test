<?php

namespace Tests\Unit;

use App\Mail\ContactCreatedMail;
use App\Models\Contact;
use App\Repositories\ContactRepositoryInterface;
use App\Services\ContactService;
use Illuminate\Contracts\Mail\Mailer;
use Illuminate\Database\ConnectionInterface;
use Illuminate\Foundation\Testing\TestCase;
use Illuminate\Contracts\Config\Repository as ConfigRepository;
use Illuminate\Mail\PendingMail;
use Mockery;

class ContactServiceTest extends TestCase
{
    public function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }

    public function test_it_creates_contact_and_sends_mail(): void
    {
        // Arrange
        $data = [
            'name' => 'username',
            'email' => 'username@example.com',
            'phone' => '+7 999 999 99 99',
        ];

        $contact = new Contact($data);

        $repository = Mockery::mock(ContactRepositoryInterface::class);
        $repository->shouldReceive('create')
            ->once()
            ->with($data)
            ->andReturn($contact);

        $pendingMail = Mockery::mock(PendingMail::class);
        $pendingMail->shouldReceive('queue')
            ->once()
            ->with(Mockery::type(ContactCreatedMail::class));

        $mailer = Mockery::mock(Mailer::class);
        $mailer->shouldReceive('to')
            ->once()
            ->with('admin@example.com')
            ->andReturn($pendingMail);

        $config = Mockery::mock(ConfigRepository::class);
        $config->shouldReceive('get')
            ->once()
            ->with('contact.admin_email')
            ->andReturn('admin@example.com');

        $db = Mockery::mock(ConnectionInterface::class);
        $db->shouldReceive('transaction')
            ->once()
            ->with(Mockery::on(function ($closure) use ($data) {
                $closure();
                return true;
            }));

        $service = new ContactService(
            contactRepository: $repository,
            mailer: $mailer,
            db: $db,
            config: $config
        );

        $service->store($data);

        $this->assertTrue(true);
    }
}
