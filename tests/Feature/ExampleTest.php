<?php

test('the welcome page redirects to login', function () {
    $response = $this->get(route('home'));

    $response->assertRedirect('/login');
});
