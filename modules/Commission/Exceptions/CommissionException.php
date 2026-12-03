<?php

namespace Modules\Commission\Exceptions;

use Exception;
use Illuminate\Http\Request;

class CommissionException extends Exception
{
    protected $data;
    public function __construct($msg = '', $code = 201, $data = [])
    {
        if(empty($msg)){
            $msg = "操作失败";
        }
        $this->data = $data;
        parent::__construct($msg, $code);
    }
    public function render()
    {
        return response()->json([
            'data' => $this->data,
            'code' => $this->getCode(),
            'msg' => $this->getMessage(),
        ]);
    }
}

