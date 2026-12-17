<?php

namespace Tests\Feature;

use Tests\TestCase;

class AuthToastTest extends TestCase
{
    public function test_auth_success_messages_are_rendered_as_corner_toasts_outside_the_form(): void
    {
        foreach (['Đăng nhập thành công.', 'Bạn đã đăng xuất thành công.'] as $message) {
            $response = $this->withSession(['auth_toast' => $message])
                ->get(route('login'));

            $response->assertOk()
                ->assertSee('id="auth-success-toast"', false)
                ->assertSee('position: fixed;', false)
                ->assertSee('top: 20px;', false)
                ->assertSee('right: 24px;', false)
                ->assertSee($message)
                ->assertDontSee('auth-message--success', false);

            $html = $response->getContent();
            $toastPosition = strpos($html, 'id="auth-success-toast"');
            $formPosition = strpos($html, '<form');

            $this->assertNotFalse($toastPosition);
            $this->assertNotFalse($formPosition);
            $this->assertLessThan($formPosition, $toastPosition);
        }
    }
}
