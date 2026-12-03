<?php


namespace App\Http\Middleware;

use App\Exceptions\GlobalException;
use App\Models\Member\Member;
use App\Services\Member\AuthService;
use Closure;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use JWTAuth;
use Tymon\JWTAuth\Exceptions\JWTException;
use Tymon\JWTAuth\Exceptions\TokenExpiredException;
use Tymon\JWTAuth\Exceptions\TokenInvalidException;

class JWTRoleAuth
{
    /**
     * Handle an incoming request.
     *
     * @param Request $request
     * @param \Closure $next
     * @param null $role // 解析token角色
     * @return JsonResponse
     */
    public function handle(\Illuminate\Http\Request $request, Closure $next, $role = null)
    {
        try {
            if ($role == "api"){
                $request = $this->apiHandle($request);
            }else{
                $request = $this->adminHandle($request);
            }
            return $next($request);
        } catch (GlobalException $e) {
            return response()->json([
                'code' => $e->getCode(),
                'msg' => $e->getMessage(),
            ]);
        } catch (TokenExpiredException $e) {

            return response()->json([
                'code' => 401,
                'msg' => __("messages.token_expired"), //token已过期
            ]);
        } catch (TokenInvalidException $e) {

            return response()->json([
                'code' => 401,
                'msg' => __("messages.token_invalid"),  //token无效
            ]);
        } catch (JWTException $e) {

            return response()->json([
                'code' => 401,
                'msg' => __("messages.missing_token"), //token为空
            ]);
        }
    }

    /**
     * @throws GlobalException
     */
    protected function apiHandle($request)
    {
        $actions = request()->route()->getAction();
        $token = $request->header("AuthToken");

        // 不是强制登录
        if ($token && !$actions["forceLogin"]){
            $member_id = get_token_to_id($token);

            if (!$member_id) throw new GlobalException(__("messages.user_info_not_found"), 401);

            $member = Cache::get("member:" . $member_id);
            if (!$member) {
                $member = Member::find($member_id);
                if ($member) {
                    $member = app(AuthService::class)->info($member);
                }
            }

            if (!$member) throw new GlobalException(__("messages.user_not_exist"), 401);

            $request->merge(['req_member_id' => $member_id]);
            $request->merge(['member' => $member]);
        }
        if (!$token){
            throw new GlobalException(__("messages.missing_token"), 401);
        }
        return $request;
    }

    /**
     * @throws GlobalException
     * @throws JWTException
     */
    protected function adminHandle($request)
    {
        $user = JWTAuth::parseToken()->authenticate();
        if (!$user){
            throw new GlobalException(__("messages.parse_user_failed"));
        }
        $user->roles = getRoles($user->id);
        $user->auths = getAuths($user);
        $request->merge(['user' => $user]);
        $request->merge(['req_user_id' => $user->id]);
        if (!hasPermission($user)){
            throw new GlobalException(__("messages.no_permission"), 403);
        }
        return $request;
    }
}
