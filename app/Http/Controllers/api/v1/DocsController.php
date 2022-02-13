<?php

namespace App\Http\Controllers\api\v1;

use App\Classes\OpenAPI\Spec;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Redirect;

class DocsController extends Controller
{
    /**
     * Available scopes for the user logged
     *
     * @var array
     */
    private $scopes = [];

    /**
     * DocsController constructor.
     */
    public function __construct()
    {
        $this->middleware(function ($request, $next) {

            if (!auth()->check()) {
                return Redirect::to('/login');
            }

            $this->scopes = Config::get('roles.' . auth()->user()->role . '.scopes');
            $this->scopes[] = 'user:reset-password';

            return $next($request);
        });
    }

    /**
     * Render OpenAPI docs according to version
     *
     * @param Request $request
     * @param int $version
     *
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View
     */
    public function index(Request $request, $version = 1) {
        $open_api_spec = new Spec(file_get_contents(storage_path('documents/open_api_spec_v' . $version . '.yaml')));

        return view('docs.index', [
            'scopes' => $this->scopes,
            'version' => $version,
            'info' => $open_api_spec->getInfo(),
            'endpoints' => $open_api_spec->getEndpoints(),
            'url' => $request->getSchemeAndHttpHost()
        ]);
    }
}
