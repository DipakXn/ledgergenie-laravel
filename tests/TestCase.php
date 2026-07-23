<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    /**
     * Prepare the URL for a request, preserving trailing slashes if present.
     */
    protected function prepareUrlForRequest($uri)
    {
        $uriString = $uri instanceof \Illuminate\Support\Uri ? $uri->value() : (string) $uri;
        $hasTrailingSlash = str_ends_with($uriString, '/') && $uriString !== '/';

        $prepared = parent::prepareUrlForRequest($uri);

        if ($hasTrailingSlash && ! str_ends_with($prepared, '/')) {
            $prepared .= '/';
        }

        return $prepared;
    }
}
