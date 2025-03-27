<?php

namespace App\Http\Controllers;

class Controller
{
    public function validate($request, array $rules, array $messages = [], array $customAttributes = [])
    {
        return app('validator')->make($request->all(), $rules, $messages, $customAttributes);
    }
    /**
     * Get the redirect path after successful login.
     *
     * @return string
     */
    protected function redirectPath()
    {
        return route('home');
    }
}
