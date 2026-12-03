<?php
namespace Modules\Kefu\Http\Middleware;


use App\Exceptions\GlobalException;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Modules\Kefu\Models\Kefu;
use Tymon\JWTAuth\Exceptions\JWTException;
use Tymon\JWTAuth\Exceptions\TokenExpiredException;
use Tymon\JWTAuth\Exceptions\TokenInvalidException;

class KefuSerMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        try {
            $actions = request()->route()->getAction();
            $token = $request->header("KefuAuthToken");
            $kefu_id = get_token_to_id($token);
            if (!$kefu_id)
                throw new GlobalException("客服信息不存在！", 401);

            $kefu = Cache::get("kefu:" . $kefu_id);
            if (!$kefu)
                throw new GlobalException("客服不存在！", 401);

            if (!Kefu::whereId($kefu_id)->exists())
                throw new GlobalException("用户不存在", 401);

            $request->merge(['req_kefu_id' => $kefu_id]);
            $request->merge(['kefu' => $kefu]);
            return $next($request);
        } catch (GlobalException $e) {
            return response()->json([
                'code' => $e->getCode(),
                'msg' => $e->getMessage(),
            ]);
        } catch (TokenExpiredException $e) {
            return response()->json([
                'code' => 401,
                'msg' => 'TOKEN 过期' , //token已过期
            ]);
        } catch (TokenInvalidException $e) {

            return response()->json([
                'code' => 401,
                'msg' => 'TOKEN 无效',  //token无效
            ]);
        } catch (JWTException $e) {

            return response()->json([
                'code' => 401,
                'msg' => '缺少TOKEN' , //token为空
            ]);
        }
    }
}
