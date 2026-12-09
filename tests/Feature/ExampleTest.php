<?php

it('returns a successful response', function () {
    $response = $this->get('/');

    // Root sengaja redirect ke panel Filament, bukan 200.
    $response->assertRedirect('/admin');
});
