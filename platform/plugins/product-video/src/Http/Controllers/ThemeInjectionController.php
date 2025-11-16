<?php

namespace YourCompany\ProductVideo\Http\Controllers;

use Botble\Base\Http\Controllers\BaseController;
use Illuminate\Http\Request;
use YourCompany\ProductVideo\Support\VideoInjector;

class ThemeInjectionController extends BaseController
{
    protected VideoInjector $injector;

    public function __construct(VideoInjector $injector)
    {
        $this->injector = $injector;
    }

    /**
     * Show injection status page
     */
    public function index()
    {
        page_title()->setTitle('Product Video - Theme Integration');

        $status = $this->injector->getInjectionStatus();

        return view('plugins/product-video::admin.theme-injection', compact('status'));
    }

    /**
     * Inject video code into all theme files
     */
    public function inject(Request $request)
    {
        $results = $this->injector->injectIntoThemeFiles();

        return $this
            ->httpResponse()
            ->setMessage('Video code injected into theme files successfully!')
            ->setData($results);
    }

    /**
     * Remove video code from all theme files
     */
    public function remove(Request $request)
    {
        $results = $this->injector->removeFromThemeFiles();

        return $this
            ->httpResponse()
            ->setMessage('Video code removed from theme files successfully!')
            ->setData($results);
    }

    /**
     * Get current injection status
     */
    public function status()
    {
        $status = $this->injector->getInjectionStatus();

        return response()->json([
            'error' => false,
            'data' => $status
        ]);
    }
}
