<?php

namespace Tests\Unit;

use App\Http\Requests\ContactRequest;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Validator as ValidatorInstance;
use Illuminate\Foundation\Testing\TestCase;

class ContactRequestTest extends TestCase
{
    private function validate(array $data): ValidatorInstance
    {
        $request = new ContactRequest();
        $rules = $request->rules();

        return Validator::make($data, $rules);
    }

    public function test_valid_data_passes_validation(): void
    {
        $validator = $this->validate([
            'name' => 'username',
            'email' => 'username@example.com',
            'phone' => '+7 999 999 99 99',
        ]);

        $this->assertTrue($validator->passes(), 'Валидация должна пройти успешно для корректных данных');
    }

    public function test_invalid_data_fails_validation(): void
    {
        $validator = $this->validate([
            'name' => '',
            'email' => 'not-an-email',
            'phone' => '12345',
        ]);

        $this->assertTrue($validator->fails(), 'Валидация должна провалиться для некорректных данных');

        $errors = $validator->errors()->keys();

        $this->assertContains('name', $errors);
        $this->assertContains('email', $errors);
        $this->assertContains('phone', $errors);
    }
}
