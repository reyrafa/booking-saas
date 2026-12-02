<?php

test('returns a successful response', function () {
    expect(true)->toBeFalse();
    $response = $this->get(route('home'));

    $response->assertOk();
});
