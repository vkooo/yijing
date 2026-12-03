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

namespace App\Services\Finance;

use App\Events\MemberMoneyUpdated;
use App\Events\MemberScoreUpdated;
use App\Exceptions\Exception;
use App\Exceptions\GlobalException;
use App\Models\Finance\Bankcard;
use App\Models\Finance\ChargeRecord;
use App\Models\Finance\ChargeRule;
use App\Models\Finance\PaymentChannel;
use App\Models\Finance\WithdrawRecord;
use App\Models\Member\Member;
use App\Models\Member\MemberThird;
use Psr\Http\Message\ResponseInterface;
use App\Models\Member\MoneyLog;
use App\Models\Member\ScoreLog;
use App\Plugin\Payment\PaymentFactory;
use App\Services\BaseService;
use App\Services\Member\MemberBankcardService;
use App\Services\Member\MemberService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class FinanceService extends BaseService
{
    public function __construct()
    {
    }

    /**
     * 提现初始化
     * @param array $input
     * @return array
     */
    public function withdrawInit(array $input): array
    {
        $list = app(WithdrawRuleService::class)->selectList(array(
            "status" => 1,
        ));
        return array(
            "list"=> $list,
            "methods"=> $this->getWithdrawMethods(),
        );
    }

    /**
     * 提现申请
     * @param array $input
     * @return bool
     * @throws GlobalException
     */
    public function withdrawSubmit(array $input): bool
    {
        $arr = [];
        $member = $input["member"];
        $arr["status"] = 1;
        $arr["member_id"] = $member["id"];
        $arr["method"] = $input["method"];
        $arr["withdraw_fee"] = $fee_rate = config("finance.withdraw.fee_rate") / 100;
        $arr["order_sn"] = "W" . create_order_sn();

        $method = (int) ($input["method"] ?? 0);
        if (!in_array($method, $this->getWithdrawMethods(), true)) {
            throw new GlobalException("该提现方式未开启");
        }
        if ($input["ruleId"]){
            $data = app(WithdrawRuleService::class)->findById($input["ruleId"]);
            $amount = $data["price"];
            $arr["real_amount"] = $amount;
            $arr["withdraw_rule_id"] = $input["ruleId"];
        }else{
            $arr["real_amount"] = $input["amount"];
        }

        if ($arr["real_amount"] > $member["money"]){
            throw new GlobalException("提现金额不可小于当前余额");
        }

        $arr["amount"] = $arr["real_amount"] - ($arr["real_amount"] * $fee_rate);

        // 支付宝
        if ($method == 1){
            $arr["username"] = $member["ali_name"];
            $arr["ali_account"] = $member["ali_account"];
            if (empty($member["ali_name"]) || empty($member["ali_account"])){
                throw new GlobalException("请先绑定支付宝账户");
            }
        }else{
            $memberbankcard = app(MemberBankcardService::class)->getDefault($member["id"]);
            if (empty($memberbankcard)){
                throw new GlobalException("请先绑定默认银行账户");
            }
            $bankcard = app(BankcardService::class)->findById($memberbankcard["bankcard_id"]);
            $arr["bank_id"] = $memberbankcard["id"];
            $arr["username"] = $memberbankcard["realname"];
            $arr["bank_card"] = $memberbankcard["code"];
            $arr["bank_name"] = $bankcard["name"];
            $arr["bank_branch"] = $memberbankcard["branch"];
        }
        try {
            (new WithdrawRecord)->vkCreate($arr);
            $params = [
                "memberId"=> $member["id"],
                "money"=> abs($arr["real_amount"]),
                "memo"=> "用户提现",
                "type"=> 2,
            ];
            event(new MemberMoneyUpdated($params));
        }catch (\Exception $e){
            throw new GlobalException($e->getMessage());
        }

        return true;
    }

    private function getWithdrawMethods(): array
    {
        return array_values(array_intersect(
            [1, 2],
            array_map('intval', (array) vk_config('finance_config_withdraw_type'))
        ));
    }

    public function chargeInit(array $input){
        $list = app(ChargeRuleService::class)->selectList(array(
            "status" => 1,
        ));
        return array(
            "list"=> $list,
            "channels" => app(PaymentChannelService::class)->enabled(),
        );
    }

    /**
     * 充值申请
     * @param array $input
     * @return mixed
     * @throws GlobalException
     */
    public function chargeSubmit(array $input)
    {
        $arr = [];
        $member = $input["member"];
        $channel = PaymentChannel::query()->where('status', 1)->find($input['channel_id'] ?? 0);
        if (!$channel) {
            throw new GlobalException('支付通道不存在或已禁用');
        }
        $provider = $channel->provider;
        $env = $input["env"];


        $arr["status"] = 1;
        $arr["member_id"] = $member["id"];
        $ruleId = $input["ruleId"] ?? null;
        $arr["charge_rule_id"] = $ruleId;
        $order_sn = "C" . create_order_sn();
        if ($ruleId) {
            $rule = app(ChargeRuleService::class)->findById($ruleId);
            if (!$rule) {
                throw new GlobalException('充值规则不存在或已禁用');
            }
            $arr["price"] = $rule->price;
            $arr["give_price"] = $rule->give_price;
            $arr["give_score"] = $rule->give_score;
            $arr["agent_price"] = $rule->agent_price;
            $arr["agent_score"] = $rule->agent_score;
            $orderName = $rule->title;
        } else {
            $amount = $input['amount'] ?? null;
            if (!is_numeric($amount) || (float) $amount <= 0) {
                throw new GlobalException('请输入正确的充值金额');
            }
            $amount = round((float) $amount, 2);
            if ($amount < 0.01 || $amount > 1000000) {
                throw new GlobalException('充值金额应在0.01至1000000元之间');
            }
            $arr["price"] = $amount;
            $arr["give_price"] = 0;
            $arr["give_score"] = 0;
            $arr["agent_price"] = 0;
            $arr["agent_score"] = 0;
            $orderName = '余额充值';
        }
        $arr["order_sn"] = $order_sn;
        $arr["provider"] = $provider;
        $arr["payment_channel_id"] = $channel->id;
        $arr["env"] = $env;
        $arr["ip"] = get_client_ip();

        try {
            (new ChargeRecord)->vkCreate($arr);
            $notifyUrl = url('/notify/charge');
            $pay = app(PaymentFactory::class)->create($provider, $channel->getChannelConfig())->pay([
                'order_sn' => $order_sn,
                'name' => $orderName,
                'price' => (float)$arr["price"],
                "notify_url" => $notifyUrl . "/{$channel->id}",
                'openid' => $provider === 'wxpay' && in_array($env, ['wx_mini', 'wx_official'], true)
                    ? MemberThird::query()->where('member_id', $member['id'])
                        ->where('platform', $env === 'wx_mini' ? 2 : 1)->value('openid')
                    : ($input['openid'] ?? null),
            ], $env);
            return $pay instanceof ResponseInterface
                ? (string) $pay->getBody()
                : json_encode($pay->all(), JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
        }catch (\Exception $e){
            throw new GlobalException($e->getMessage());
        }

    }


    public function completed($ordersn, $input, ?int $channelId = null)
    {
        DB::beginTransaction();
        try {
            $record = ChargeRecord::where('order_sn', $ordersn)->lockForUpdate()->first();
            if (!$record) {
                throw new GlobalException("充值记录不存在: {$ordersn}");
            }
            if ($channelId !== null && (int) $record->payment_channel_id !== $channelId) {
                throw new GlobalException('支付通道与充值订单不匹配');
            }
            $paidAmount = $record->provider === 'wxpay'
                ? ($input['amount']['total'] ?? null)
                : (isset($input['total_amount']) ? (int) round((float) $input['total_amount'] * 100) : null);
            if ($paidAmount === null || (int) $paidAmount !== (int) round((float) $record->price * 100)) {
                throw new GlobalException('支付金额与充值订单不匹配');
            }
            if ((int) $record->status === 2) {
                DB::commit();
                return true;
            }
            if ((int) $record->status !== 1) {
                throw new GlobalException('充值订单状态异常');
            }
            $record->update(['status' => 2]);
            event(new MemberMoneyUpdated([
                "memberId"=> $record->member_id,
                "money"=> $record->price,
                "memo"=> "充值成功",
                "type"=> 1,
            ]));

            event(new MemberMoneyUpdated([
                "memberId"=> $record->member_id,
                "money"=> $record->give_price,
                "memo"=> "充值赠送金额",
                "type"=> 1,
            ]));

            event(new MemberScoreUpdated([
                "memberId"=> $record->member_id,
                "score"=> $record->give_score,
                "memo"=> "充值赠送积分",
                "type"=> 1,
            ]));

            $parent_id = Member::where("id", $record->member_id)->value("parent_id");
            if ($parent_id){

                event(new MemberMoneyUpdated([
                    "memberId"=> $parent_id,
                    "money"=> $record->agent_price,
                    "memo"=> "下级返佣",
                    "type"=> 1
                ]));
                event(new MemberScoreUpdated([
                    "memberId"=> $parent_id,
                    "score"=> $record->agent_score,
                    "memo"=> "下级充值赠送积分",
                    "type"=> 1,
                ]));
            }

            DB::commit();
        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error('充值处理失败: ' . $e->getMessage(), [
                'order_sn' => $ordersn,
                'error' => $e->getTraceAsString()
            ]);
            throw new GlobalException($e->getMessage());
        }

    }

}
