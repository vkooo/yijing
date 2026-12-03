<?php

namespace Modules\Poster\Http\Controllers\Admin;

use App\Http\Controllers\Admin\BaseController;
use Modules\Poster\Services\Admin\ProductService;

class ProductController extends BaseController
{

    public function __construct(ProductService $productService)
    {
        parent::__construct();

        $this->service = $productService;
    }

}
