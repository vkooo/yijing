<?php

namespace App\Console\Commands;

use GatewayWorker\BusinessWorker;
use GatewayWorker\Gateway;
use GatewayWorker\Register;
use Illuminate\Console\Command;
use Workerman\Worker;

/**
 * WebSocket 服务启动命令。
 *
 * 端口说明：
 * - 9502：WebSocket 对外服务端口，前端浏览器直接连接时必须在服务器安全组/防火墙中放行。
 * - 9501：Register 注册服务端口，单服务器部署时仅供本机内部通信，不要对公网开放。
 * - 9000：Gateway 内部通信起始端口，单服务器部署时仅供本机内部通信，不要对公网开放。
 *
 * 多服务器分布式部署时：
 * - ws_intranet_ip 需要改为服务器真实内网 IP。
 * - 9501 和 9000 起始的一组内部端口需要在服务器内网之间放行。
 * - 内部端口数量通常与 Gateway 进程数有关，例如 processCount = 2 时会使用 9000、9001。
 *
 * 常用命令：
 * - 调试方式启动：php artisan socket-worker:server start
 * - 守护进程启动：php artisan socket-worker:server start --daemon
 * - 停止服务：php artisan socket-worker:server stop
 * - 重启服务：php artisan socket-worker:server restart
 * - 平滑重启：php artisan socket-worker:server reload
 * - 查看状态：php artisan socket-worker:server status
 *
 * 如果前端连接 ws://服务器IP:9502 失败，请优先检查：
 * - 服务器安全组是否放行 9502。
 * - 服务器防火墙是否放行 9502。
 * - 服务是否已成功启动。
 *
 * 同一台服务器部署多套客服服务时：
 * - 每套服务的 serverName、port、registerPort、startPort 都需要保持唯一。
 * - serverName 会用于生成进程名，避免 status、stop、restart 时混淆不同服务。
 *
 * 前端连接示例：
 * ws = new WebSocket("ws://服务器IP:9502");
 *
 * Nginx 反向代理示例：
 * location /wss {
 *     proxy_pass http://127.0.0.1:9502;
 *     proxy_http_version 1.1;
 *     proxy_set_header Upgrade $http_upgrade;
 *     proxy_set_header Connection "Upgrade";
 *     proxy_set_header Host $host;
 * }
 */
class SocketGatewayWorkerServer extends Command
{
    // Artisan 命令名称及参数。
    protected $signature = 'socket-worker:server {action} {--d|daemon : Run as daemon}';

    // Artisan 命令描述。
    protected $description = '启动主程序 WebSocket 服务';

    /**
     * 接收 Artisan 命令参数，并转换为 Workerman 需要的 argv 参数格式。
     *
     * @return void
     */
    public function handle()
    {
        global $argv;

        if (!in_array($action = $this->argument('action'), ['start', 'stop', 'restart', 'reload', 'status'])) {
            $this->error('Error Arguments');
            exit;
        }

        $argv[0] = 'socket-worker:server';
        $argv[1] = $action;
        if ($this->option('daemon')) {
            $argv[2] = '-d'; // -d 表示以守护进程方式启动。
        } else {
            unset($argv[2]);
        }

        $this->start();
    }

    /**
     * 启动 Gateway、BusinessWorker、Register 三类进程。
     *
     * @return void
     */
    public function start()
    {
        $this->startGateWay();
        $this->startBusinessWorker();
        $this->startRegister();
        Worker::runAll();
    }

    /**
     * 启动业务处理进程。
     *
     * @return void
     */
    public function startBusinessWorker()
    {
        $worker = new BusinessWorker();
        $worker->name = $this->getProcessName('BusinessWorker');
        $worker->count = $this->getProcessCount();
        $worker->registerAddress = $this->getRegisterAddress();
        $worker->eventHandler = $this->getEventHandler();
    }

    /**
     * 启动 WebSocket 网关进程。
     *
     * @return void
     */
    public function startGateWay()
    {
        // TLS 由 Nginx / CDN 终止，Gateway 只监听内部 WebSocket 端口。
        $gateway = new Gateway("websocket://0.0.0.0:{$this->getPort()}");
        $gateway->name = $this->getProcessName('Gateway');
        $gateway->count = $this->getProcessCount();
        $gateway->lanIp = $this->getIntranetIp();
        $gateway->startPort = $this->getStartPort();
        $gateway->pingInterval = 30;
        $gateway->pingNotResponseLimit = 2;
        $gateway->registerAddress = $this->getRegisterAddress();
    }

    /**
     * 启动 Register 注册服务进程。
     *
     * @return void
     */
    public function startRegister()
    {
        $register = new Register('text://' . $this->getIntranetIp() . ':' . $this->getRegisterPort());
        $register->name = $this->getProcessName('Register');
    }

    /**
     * 获取业务事件处理类。
     *
     * @return string
     */
    public function getEventHandler(): string
    {
        return \App\GatewayWorker\SocketEvents::class;
    }

    /**
     * 获取 Register 注册服务地址。
     *
     * @return string
     */
    public function getRegisterAddress(): string
    {
        return "{$this->getIntranetIp()}:{$this->getRegisterPort()}";
    }

    /**
     * 获取进程名称。
     *
     * @param string $type 进程类型，例如 Gateway、BusinessWorker、Register。
     * @return string
     */
    public function getProcessName(string $type): string
    {
        return config('socket.server_name', 'Socket') . $type;
    }

    /**
     * 获取 WebSocket 对外服务端口。
     *
     * @return int
     */
    public function getPort(): int
    {
        return (int) config('socket.port', 9502);
    }

    /**
     * 获取 Register 注册服务端口。
     *
     * @return int
     */
    public function getRegisterPort(): int
    {
        return (int) config('socket.register_port', 9501);
    }

    /**
     * 获取 Gateway 内部通信起始端口。
     *
     * @return int
     */
    public function getStartPort(): int
    {
        return (int) config('socket.start_port', 9000);
    }

    /**
     * 获取 WebSocket 服务使用的内网 IP。
     *
     * @return string
     */
    public function getIntranetIp(): string
    {
        return config('socket.intranet_ip', '127.0.0.1');
    }

    /**
     * 获取 Gateway 和 BusinessWorker 进程数。
     *
     * @return int
     */
    public function getProcessCount(): int
    {
        return (int) config('socket.process_count', 2);
    }
}
