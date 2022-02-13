<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\MessageBag;

class LoginController extends Controller
{
    /**
     * Show login page
     *
     * If the user is logged, it redirects to the docs page.
     *
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\Http\RedirectResponse|\Illuminate\View\View
     */
    public function index()
    {
        if (Auth::check()) {
            return Redirect::to('/docs');
        }

        return view('login/login_form');
    }

    /**
     * Signs in a user
     *
     * After sign in a user, it redirects to the docs page.
     *
     * @param Request $request
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function signIn(Request $request)
    {
        $rules = [
            'email' => 'required|email',
            'password' => 'required|max:25',
        ];

        $input = $request->input();

        $validation = Validator::make($input, $rules);

        if ($validation->fails()) {
            return Redirect::to('/login')
                ->withInput()
                ->withErrors($validation);

        } else {

            $userdata = array(
                'email'     => $input['email'],
                'password'  => $input['password']
            );

            if (!Auth::attempt($userdata)) {
                return Redirect::to('/login')
                    ->withInput()
                    ->withErrors(new MessageBag(['message' => 'Invalid login credentials.']));
            }

            return Redirect::to('/docs');
        }
    }

    /**
     * Signs out and user and redirects to the login page
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function signOut()
    {
        Auth::logout();

        return Redirect::to('/login');
    }
}
