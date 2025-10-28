<?php

namespace Tests\Unit;

use App\Controllers\ContactController;
use App\Http\Requests\ContactRequest;
use App\Services\ContactService;
use Illuminate\Cache\SessionStore;
use Illuminate\Contracts\View\View;
use Illuminate\Foundation\Testing\TestCase;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Redirector;
use Mockery;

final class ContactControllerTest extends TestCase
{
    public function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }

    public function test_create_returns_view(): void
    {
        // Arrange
        $service = Mockery::mock(ContactService::class);
        $controller = new ContactController($service);

        // Act
        $response = $controller->create();

        // Assert
        $this->assertInstanceOf(View::class, $response);
        $this->assertEquals('contact.create', $response->name());
    }

    public function test_store_calls_service_and_redirects_with_flash_message(): void
    {
        // Arrange
        $data = [
            'name' => 'John',
            'email' => 'john@example.com',
            'phone' => '+7 999 999 99 99',
        ];

        $service = Mockery::mock(ContactService::class);
        $service->shouldReceive('store')
            ->once()
            ->with($data);

        $controller = new ContactController($service);

        $request = Mockery::mock(ContactRequest::class);
        $request->shouldReceive('validated')
            ->once()
            ->andReturn($data);

        $redirector = Mockery::mock(Redirector::class);
        $session = Mockery::mock(SessionStore::class);

        $redirectResponse = Mockery::mock(RedirectResponse::class);
        $redirectResponse->shouldReceive('with')
            ->once()
            ->with('success', 'Контакт успешно добавлен')
            ->andReturnSelf();

        $redirector->shouldReceive('route')
            ->once()
            ->with('contact.create')
            ->andReturn($redirectResponse);

        // Подменяем глобальный helper redirect()
        app()->instance('redirect', $redirector);
        app()->instance('session.store', $session);

        // Act
        $response = $controller->store($request);

        // Assert
        $this->assertInstanceOf(RedirectResponse::class, $response);
    }
}
