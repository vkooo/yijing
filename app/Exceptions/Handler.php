<?php
/*
 * // +----------------------------------------------------------------------
 * // | SgAdmin快速开发前后端分离管理后台（PHP版）
 * // +----------------------------------------------------------------------
 * // | 欢迎阅读学习系统程序代码，建议反馈是我们前进的动力
 * // | 未经许可不能去掉SgAdmin相关版权
 * // | github：https://github.com/vkooo
 * // | 访问官网：https://www.vk7.cc
 * // | SgAdmin团队 版权所有 拥有最终解释权
 * // +----------------------------------------------------------------------
 * // | Author: SgAdmin Team <author: 1013143203@qq.com>
 * // +----------------------------------------------------------------------
 */

namespace App\Exceptions;

use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Throwable;

class Handler extends ExceptionHandler
{
    /**
     * A list of the exception types that are not reported.
     *
     * @var array
     */
    protected $dontReport = [
        //
    ];

    /**
     * A list of the inputs that are never flashed for validation exceptions.
     *
     * @var array
     */
    protected $dontFlash = [
        'password',
        'password_confirmation',
    ];

    /**
     * Report or log an exception.
     *
     * @param  \Throwable  $exception
     * @return void
     */
    public function report(Throwable $exception)
    {
        if ($exception instanceof GlobalException) {
            \Log::warning(sprintf(
                '%s [%s:%s]',
                $exception->getMessage(),
                $exception->getFile(),
                $exception->getLine()
            ));
            return;
        }

        parent::report($exception);
    }

    /**
     * Render an exception into an HTTP response.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Throwable  $exception
     * @return \Illuminate\Http\JsonResponse
     */
    public function render($request, Throwable $exception)
    {
        if ($exception instanceof GlobalException) {
            return $exception->render();
        }

        if ($exception instanceof HttpException) {
            if ($exception->getStatusCode() == 404) {
                return response()->json([
                    'code' => 404,
                    'msg'  => '接口不存在',
                    'data' => null,
                    'time' => time()
                ]);
            }
        }
        // 开发环境
        if (config('app.debug')) {
            return parent::render($request, $exception);
        }

        // 生产环境隐藏错误
        return response()->json([
            'code' => 500,
            'msg'  => '服务器异常',
            'data' => null,
            'time' => time()
        ], 500);

    }
}
