<?php

test('home page returns successful response', function (): void {
    $response = $this->get(route('home'));

    $response->assertStatus(200);
    $response->assertViewIs('home');
});
