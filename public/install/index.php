<?php

use App\Support\SystemInstaller;

$basePath = dirname(__DIR__, 2);
require_once $basePath . '/app/Support/SystemInstaller.php';

if (PHP_VERSION_ID >= 70300) {
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'httponly' => true,
        'samesite' => 'Strict',
    ]);
} else {
    session_set_cookie_params(0, '/; samesite=Strict', '', !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off', true);
}
session_start();

header("Content-Security-Policy: default-src 'self'; style-src 'self' 'unsafe-inline'; script-src 'self'; img-src 'self' data:; connect-src 'self'; form-action 'self'; frame-ancestors 'none'; base-uri 'self'");
header('X-Frame-Options: DENY');
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: no-referrer');

$installer = new SystemInstaller($basePath);
$step = isset($_GET['step']) ? max(1, min(5, (int) $_GET['step'])) : 1;
$action = isset($_POST['action']) ? (string) $_POST['action'] : '';
$isAjax = $action === 'test_database' || $action === 'install';

if (empty($_SESSION['install_csrf'])) {
    $_SESSION['install_csrf'] = bin2hex(random_bytes(24));
}
$csrf = $_SESSION['install_csrf'];

function installJson($success, $message, array $data = [], $status = 200)
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store, no-cache, must-revalidate');
    echo json_encode([
        'success' => $success,
        'message' => $message,
        'data' => $data,
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

function installCsrfIsValid($token)
{
    return is_string($token)
        && isset($_SESSION['install_csrf'])
        && hash_equals($_SESSION['install_csrf'], $token);
}

function installEscape($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function installInput(array $source, $key, $default = '')
{
    return array_key_exists($key, $source) ? $source[$key] : $default;
}

function installAppUrl()
{
    $https = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
    if (!empty($_SERVER['HTTP_X_FORWARDED_PROTO'])) {
        $https = strtolower(trim(explode(',', $_SERVER['HTTP_X_FORWARDED_PROTO'])[0])) === 'https';
    }
    $host = isset($_SERVER['HTTP_HOST']) ? $_SERVER['HTTP_HOST'] : 'localhost';
    if (!preg_match('/^[A-Za-z0-9.\-:\[\]]+$/', $host)) {
        $host = 'localhost';
    }
    $script = isset($_SERVER['SCRIPT_NAME']) ? str_replace('\\', '/', $_SERVER['SCRIPT_NAME']) : '/install/index.php';
    $base = rtrim(dirname(dirname($script)), '/.');
    return ($https ? 'https://' : 'http://') . $host . ($base ? '/' . ltrim($base, '/') : '');
}

if ($isAjax && !installCsrfIsValid(isset($_POST['_csrf']) ? $_POST['_csrf'] : null)) {
    installJson(false, '页面已过期，请刷新后重试', [], 419);
}

if ($isAjax && $installer->isInstalled()) {
    installJson(false, '系统已经安装，安装程序已锁定', [], 409);
}

if ($action === 'test_database') {
    try {
        $input = $_POST;
        if (empty($input['admin_account'])) $input['admin_account'] = 'admin';
        if (empty($input['admin_password'])) $input['admin_password'] = 'temporary-password';
        $input['admin_password_confirmation'] = $input['admin_password'];
        if (empty($input['app_name'])) $input['app_name'] = 'VK Admin';
        if (empty($input['app_url'])) $input['app_url'] = installAppUrl();
        $config = $installer->validateConfig($input);
        $installer->testDatabase($config, false, $config['create_database']);
        $installer->testRedis($config);
        $message = $config['create_database']
            ? '连接成功；数据库不存在时将在安装阶段自动创建'
            : '数据库连接成功';
        installJson(true, $message);
    } catch (Throwable $e) {
        installJson(false, $e->getMessage(), [], 422);
    }
}

if ($action === 'install') {
    if (empty($_SESSION['install_config']) || !is_array($_SESSION['install_config'])) {
        installJson(false, '安装配置已失效，请返回重新填写', [], 422);
    }

    @set_time_limit(0);
    try {
        $result = $installer->install($_SESSION['install_config']);
        unset($_SESSION['install_config']);
        $_SESSION['install_csrf'] = bin2hex(random_bytes(24));
        installJson(true, '安装完成', $result);
    } catch (Throwable $e) {
        unset($_SESSION['install_config']);
        installJson(false, $e->getMessage(), [], 500);
    }
}

$formError = '';
$old = [];
if ($action === 'prepare') {
    if (!installCsrfIsValid(isset($_POST['_csrf']) ? $_POST['_csrf'] : null)) {
        $formError = '页面已过期，请刷新后重新提交';
    } elseif ($installer->isInstalled()) {
        $formError = '系统已经安装，不能重复执行安装程序';
    } else {
        try {
            $config = $installer->validateConfig($_POST);
            $installer->testDatabase($config, false, $config['create_database']);
            $installer->testRedis($config);
            $_SESSION['install_config'] = $config;
            session_regenerate_id(true);
            header('Location: index.php?step=4');
            exit;
        } catch (Throwable $e) {
            $formError = $e->getMessage();
            $old = $_POST;
            $step = 3;
        }
    }
}

if ($installer->hasInstallLock()) {
    $step = 5;
} elseif ($step === 4 && empty($_SESSION['install_config'])) {
    header('Location: index.php?step=3');
    exit;
}

$checks = $installer->environmentChecks();
$environmentReady = $installer->environmentIsReady();
$installInfo = $installer->readInstallInfo();
$defaultUrl = installAppUrl();
$stepTitles = [1 => '使用协议', 2 => '环境检测', 3 => '创建数据', 4 => '执行安装', 5 => '安装完成'];
header('Content-Type: text/html; charset=utf-8');
header('Cache-Control: no-store, no-cache, must-revalidate');
?>
<!doctype html>
<html lang="zh-CN">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="robots" content="noindex,nofollow">
    <title><?php echo installEscape($stepTitles[$step]); ?> - VK Admin 安装向导</title>
    <link rel="stylesheet" href="assets/install.css?v=1.0.0">
</head>
<body data-step="<?php echo $step; ?>">
<main class="installer-shell">
    <section class="installer-card<?php echo $step === 1 ? ' welcome-card' : ''; ?>">
        <header class="installer-header">
            <a class="brand" href="index.php" aria-label="VK Admin 安装向导">
                <span class="brand-mark"><i></i><i></i><i></i></span>
                <span><strong>VK</strong><small>ADMIN</small></span>
            </a>
            <?php if ($step > 1 && $step < 5): ?>
                <div class="header-title"><?php echo installEscape($stepTitles[$step]); ?></div>
            <?php endif; ?>
            <div class="version">v1.2.0</div>
        </header>

        <?php if ($step > 1 && $step < 5): ?>
            <nav class="stepper" aria-label="安装进度">
                <?php foreach ($stepTitles as $number => $title): ?>
                    <div class="step-item <?php echo $number < $step ? 'done' : ($number === $step ? 'active' : ''); ?>">
                        <span><?php echo $number < $step ? '✓' : $number; ?></span>
                        <em><?php echo installEscape($title); ?></em>
                    </div>
                <?php endforeach; ?>
            </nav>
        <?php endif; ?>

        <div class="installer-content">
            <?php if ($step === 1): ?>
                <div class="welcome-content">
                    <div class="hero-logo"><span>VK</span><b>ADMIN</b></div>
                    <h1>欢迎使用 VK Admin</h1>
                    <p>现代化、多终端的企业级管理系统</p>
                    <label class="agreement-check">
                        <input type="checkbox" id="agreementCheckbox">
                        <span></span>
                        我已阅读并同意 <button type="button" data-open-agreement>《软件使用协议》</button>
                    </label>
                    <a class="button button-light disabled" id="startButton" href="index.php?step=2" aria-disabled="true">开始安装</a>
                    <div class="welcome-note">安全安装 · 自动检测 · 一键初始化</div>
                </div>

            <?php elseif ($step === 2): ?>
                <div class="page-heading">
                    <div><span class="eyebrow">INSTALLATION CHECK</span><h1>安装环境检测</h1><p>确认服务器运行环境和目录权限满足系统要求</p></div>
                    <button type="button" class="text-button" id="reloadCheck">重新检测 ↻</button>
                </div>
                <div class="check-summary <?php echo $environmentReady ? 'success' : 'danger'; ?>">
                    <span class="summary-icon"><?php echo $environmentReady ? '✓' : '!'; ?></span>
                    <div><strong><?php echo $environmentReady ? '环境检测通过' : '环境检测未通过'; ?></strong><small><?php echo $environmentReady ? '可以继续进行系统安装' : '请处理未通过项目后重新检测'; ?></small></div>
                </div>
                <div class="check-table">
                    <div class="check-row check-head"><span>检测项目</span><span>最低要求</span><span>当前状态</span></div>
                    <?php foreach ($checks as $check): ?>
                        <div class="check-row">
                            <span><small><?php echo installEscape($check['group']); ?></small><?php echo installEscape($check['name']); ?></span>
                            <span><?php echo installEscape($check['required']); ?></span>
                            <span class="status <?php echo $check['passed'] ? 'passed' : 'failed'; ?>"><i><?php echo $check['passed'] ? '✓' : '×'; ?></i><?php echo installEscape($check['current']); ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>
                <div class="notice"><span>!</span>生产环境建议关闭调试模式，并将网站运行目录指向 <code>public</code>。</div>
                <div class="actions">
                    <a class="button button-muted" href="index.php?step=1">上一步</a>
                    <?php if ($environmentReady): ?>
                        <a class="button button-light" href="index.php?step=3">下一步</a>
                    <?php else: ?>
                        <span class="button button-muted disabled">下一步</span>
                    <?php endif; ?>
                </div>

            <?php elseif ($step === 3): ?>
                <div class="page-heading compact">
                    <div><span class="eyebrow">SYSTEM CONFIGURATION</span><h1>创建系统数据</h1><p>填写数据库和初始管理员信息</p></div>
                </div>
                <?php if ($formError): ?><div class="form-error"><strong>配置未通过</strong><?php echo installEscape($formError); ?></div><?php endif; ?>
                <form method="post" action="index.php?step=3" id="installForm" autocomplete="off">
                    <input type="hidden" name="action" value="prepare">
                    <input type="hidden" name="_csrf" value="<?php echo installEscape($csrf); ?>">
                    <div class="form-columns">
                        <section class="form-section">
                            <h2><span>01</span>数据库信息</h2>
                            <div class="field-grid two">
                                <label class="field"><span>数据库地址</span><input name="db_host" value="<?php echo installEscape(installInput($old, 'db_host', '127.0.0.1')); ?>" required></label>
                                <label class="field"><span>端口</span><input type="number" name="db_port" value="<?php echo installEscape(installInput($old, 'db_port', '3306')); ?>" min="1" max="65535" required></label>
                            </div>
                            <div class="field-grid two">
                                <label class="field"><span>数据库名称</span><input name="db_database" value="<?php echo installEscape(installInput($old, 'db_database', 'vk_admin')); ?>" required></label>
                                <label class="field"><span>数据表前缀</span><input name="db_prefix" value="<?php echo installEscape(installInput($old, 'db_prefix', '')); ?>" maxlength="32" pattern="[A-Za-z0-9_]*" placeholder="可留空，例如 vk_" title="只能包含字母、数字和下划线"></label>
                            </div>
                            <div class="field-grid two">
                                <label class="field"><span>数据库用户名</span><input name="db_username" value="<?php echo installEscape(installInput($old, 'db_username', 'root')); ?>" required></label>
                                <label class="field"><span>数据库密码</span><input type="password" name="db_password" value="" placeholder="请输入数据库密码" autocomplete="new-password"></label>
                            </div>
                            <label class="switch-line"><input type="checkbox" name="create_database" value="1" <?php echo installInput($old, 'create_database', '1') ? 'checked' : ''; ?>><span></span>数据库不存在时自动创建</label>
                            <button type="button" class="connection-test" id="testDatabase">测试数据库连接</button>
                            <div class="connection-result" id="connectionResult" role="status"></div>
                        </section>

                        <section class="form-section">
                            <h2><span>02</span>管理员信息</h2>
                            <label class="field"><span>管理员账号</span><input name="admin_account" value="<?php echo installEscape(installInput($old, 'admin_account', 'admin')); ?>" minlength="3" maxlength="32" required></label>
                            <label class="field"><span>管理员密码</span><input type="password" name="admin_password" minlength="6" maxlength="72" placeholder="至少 6 个字符" autocomplete="new-password" required></label>
                            <label class="field"><span>确认管理员密码</span><input type="password" name="admin_password_confirmation" minlength="6" maxlength="72" placeholder="再次输入密码" autocomplete="new-password" required></label>
                            <div class="password-tip">请使用字母、数字及符号组合，安装后妥善保管。</div>
                        </section>
                    </div>

                    <button class="advanced-toggle" type="button" id="advancedToggle"><span>高级设置</span><i>⌄</i></button>
                    <div class="advanced-panel <?php echo !empty($old['show_advanced']) ? 'open' : ''; ?>" id="advancedPanel">
                        <input type="hidden" name="show_advanced" id="showAdvanced" value="<?php echo !empty($old['show_advanced']) ? '1' : '0'; ?>">
                        <div class="field-grid three">
                            <label class="field"><span>系统名称</span><input name="app_name" value="<?php echo installEscape(installInput($old, 'app_name', 'VK Admin')); ?>" required></label>
                            <label class="field wide"><span>系统访问地址</span><input name="app_url" value="<?php echo installEscape(installInput($old, 'app_url', $defaultUrl)); ?>" required></label>
                        </div>
                        <div class="cache-options">
                            <span>缓存方式</span>
                            <label><input type="radio" name="cache_driver" value="file" <?php echo installInput($old, 'cache_driver', 'file') !== 'redis' ? 'checked' : ''; ?>><i></i>文件缓存</label>
                            <label><input type="radio" name="cache_driver" value="redis" <?php echo installInput($old, 'cache_driver') === 'redis' ? 'checked' : ''; ?>><i></i>Redis 缓存</label>
                        </div>
                        <div class="redis-fields" id="redisFields">
                            <div class="field-grid four">
                                <label class="field"><span>Redis 地址</span><input name="redis_host" value="<?php echo installEscape(installInput($old, 'redis_host', '127.0.0.1')); ?>"></label>
                                <label class="field"><span>端口</span><input type="number" name="redis_port" value="<?php echo installEscape(installInput($old, 'redis_port', '6379')); ?>"></label>
                                <label class="field"><span>密码</span><input type="password" name="redis_password" autocomplete="new-password"></label>
                                <label class="field"><span>库编号</span><input type="number" name="redis_database" value="<?php echo installEscape(installInput($old, 'redis_database', '0')); ?>" min="0" max="15"></label>
                            </div>
                        </div>
                        <label class="danger-check"><input type="checkbox" name="reset_database" value="1" <?php echo !empty($old['reset_database']) ? 'checked' : ''; ?>><span></span><b>清空当前表前缀下的数据并重新安装</b>（前缀为空时会删除目标数据库全部数据表）</label>
                    </div>

                    <div class="actions">
                        <a class="button button-muted" href="index.php?step=2">上一步</a>
                        <button class="button button-light" type="submit">开始创建</button>
                    </div>
                </form>

            <?php elseif ($step === 4): ?>
                <div class="installing-view" data-csrf="<?php echo installEscape($csrf); ?>">
                    <div class="install-orbit"><span></span><i>VK</i></div>
                    <h1 id="installTitle">正在安装系统</h1>
                    <p id="installMessage">正在准备安装环境，请勿关闭当前页面</p>
                    <div class="progress"><span id="progressBar"></span></div>
                    <div class="progress-meta"><strong id="progressNumber">8%</strong><span id="progressStage">校验安装配置</span></div>
                    <div class="install-stages" id="installStages">
                        <span class="active">写入系统配置</span><span>创建数据结构</span><span>初始化基础数据</span><span>创建管理员</span>
                    </div>
                    <div class="install-error" id="installError"></div>
                    <div class="actions hidden" id="installActions">
                        <a class="button button-muted" href="index.php?step=3">返回修改</a>
                        <a class="button button-light" href="index.php?step=5">查看结果</a>
                    </div>
                </div>

            <?php else: ?>
                <div class="complete-view">
                    <div class="complete-icon"><span>✓</span></div>
                    <span class="eyebrow">INSTALLATION COMPLETE</span>
                    <h1><?php echo $installer->hasInstallLock() ? '系统安装完成' : '系统已经完成配置'; ?></h1>
                    <p>安装向导已经锁定，现在可以进入系统开始使用。</p>
                    <div class="complete-info">
                        <div><span>系统名称</span><strong><?php echo installEscape(isset($installInfo['app_name']) ? $installInfo['app_name'] : 'VK Admin'); ?></strong></div>
                        <div><span>管理员账号</span><strong><?php echo installEscape(isset($installInfo['admin_account']) ? $installInfo['admin_account'] : '请查看现有配置'); ?></strong></div>
                        <div><span>安装时间</span><strong><?php echo installEscape(isset($installInfo['installed_at']) ? $installInfo['installed_at'] : '已安装'); ?></strong></div>
                    </div>
                    <div class="security-reminder"><span>🔒</span><div><strong>安全提示</strong><p>安装锁已生成。请勿删除 <code>storage/app/install.lock</code>，并妥善保管管理员密码。</p></div></div>
                    <a class="button button-light enter-system" href="../admin">进入管理后台</a>
                </div>
            <?php endif; ?>
        </div>
    </section>
    <footer>VK Admin 企业级开发框架 · 安全、稳定、高效</footer>
</main>

<dialog class="agreement-dialog" id="agreementDialog">
    <form method="dialog">
        <header><strong>VK Admin 软件使用协议</strong><button value="cancel" aria-label="关闭">×</button></header>
        <div>
            <h3>一、授权范围</h3><p>您可以在遵守适用法律法规及项目许可证的前提下安装、使用和修改本系统。</p>
            <h3>二、使用约束</h3><p>不得利用本系统从事违法活动，不得删除或篡改依法应当保留的版权和授权信息。</p>
            <h3>三、数据与安全</h3><p>您应自行负责数据库、管理员凭据、服务器权限及业务数据的安全，并在安装或升级前完成备份。</p>
            <h3>四、免责声明</h3><p>系统按现状提供。因配置错误、第三方服务、服务器环境或不当操作造成的损失，由使用者自行承担。</p>
        </div>
        <button class="button button-light" value="confirm">我已阅读</button>
    </form>
</dialog>

<script src="assets/install.js?v=1.0.0"></script>
</body>
</html>
