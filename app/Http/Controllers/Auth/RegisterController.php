<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Support\Facades\Validator;

class RegisterController extends Controller
{
    use RegistersUsers;

    /** Where to redirect users after registration (the role redirect). */
    protected $redirectTo = '/home';

    public function __construct()
    {
        $this->middleware('guest');
    }

    protected function validator(array $data)
    {
        return Validator::make($data, [
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);
    }

    /**
     * Public registration creates REPORTERS only. They are approved at once
     * (they still verify their email). forceFill: the approval fields are not
     * mass-assignable, so no form field can ever set them.
     */
    protected function create(array $data)
    {
        $user = (new User)->forceFill([
            'name'                => $data['name'],
            'email'               => $data['email'],
            'password'            => $data['password'],   // hashed by the model's cast
            'registration_status' => 'approved',
            'is_active'           => true,
        ]);
        $user->save();

        $user->assignRole('reporter');

        return $user;
    }
}
