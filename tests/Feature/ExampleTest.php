<?php

test('the home page sends visitors to login', function () {
    $response = $this->get(route('home'));

    $response->assertRedirect(route('login'));
});
