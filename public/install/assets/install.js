(function () {
    'use strict';

    var agreement = document.getElementById('agreementCheckbox');
    var startButton = document.getElementById('startButton');
    var agreementDialog = document.getElementById('agreementDialog');

    if (agreement && startButton) {
        agreement.addEventListener('change', function () {
            startButton.classList.toggle('disabled', !agreement.checked);
            startButton.setAttribute('aria-disabled', agreement.checked ? 'false' : 'true');
        });
        startButton.addEventListener('click', function (event) {
            if (!agreement.checked) event.preventDefault();
        });
    }

    Array.prototype.forEach.call(document.querySelectorAll('[data-open-agreement]'), function (button) {
        button.addEventListener('click', function () {
            if (agreementDialog && agreementDialog.showModal) agreementDialog.showModal();
        });
    });

    var reloadCheck = document.getElementById('reloadCheck');
    if (reloadCheck) {
        reloadCheck.addEventListener('click', function () { window.location.reload(); });
    }

    var advancedToggle = document.getElementById('advancedToggle');
    var advancedPanel = document.getElementById('advancedPanel');
    var showAdvanced = document.getElementById('showAdvanced');
    if (advancedToggle && advancedPanel) {
        if (advancedPanel.classList.contains('open')) advancedToggle.classList.add('open');
        advancedToggle.addEventListener('click', function () {
            var open = advancedPanel.classList.toggle('open');
            advancedToggle.classList.toggle('open', open);
            if (showAdvanced) showAdvanced.value = open ? '1' : '0';
        });
    }

    var redisFields = document.getElementById('redisFields');
    var cacheRadios = document.querySelectorAll('input[name="cache_driver"]');
    function syncRedisFields() {
        if (!redisFields) return;
        var selected = document.querySelector('input[name="cache_driver"]:checked');
        redisFields.classList.toggle('visible', selected && selected.value === 'redis');
    }
    Array.prototype.forEach.call(cacheRadios, function (radio) {
        radio.addEventListener('change', syncRedisFields);
    });
    syncRedisFields();

    var testButton = document.getElementById('testDatabase');
    var installForm = document.getElementById('installForm');
    var connectionResult = document.getElementById('connectionResult');
    if (testButton && installForm && connectionResult) {
        testButton.addEventListener('click', function () {
            var data = new FormData(installForm);
            data.set('action', 'test_database');
            testButton.disabled = true;
            testButton.textContent = '正在连接…';
            connectionResult.textContent = '';
            connectionResult.classList.remove('error');

            fetch('index.php', {
                method: 'POST',
                body: data,
                credentials: 'same-origin',
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            }).then(function (response) {
                return response.json().catch(function () {
                    throw new Error('服务器返回内容无法解析');
                });
            }).then(function (result) {
                connectionResult.textContent = result.message;
                connectionResult.classList.toggle('error', !result.success);
            }).catch(function (error) {
                connectionResult.textContent = error.message || '连接测试失败';
                connectionResult.classList.add('error');
            }).then(function () {
                testButton.disabled = false;
                testButton.textContent = '测试数据库连接';
            });
        });

        installForm.addEventListener('submit', function (event) {
            var first = installForm.querySelector('input[name="admin_password"]');
            var second = installForm.querySelector('input[name="admin_password_confirmation"]');
            if (first && second && first.value !== second.value) {
                event.preventDefault();
                connectionResult.textContent = '两次输入的管理员密码不一致';
                connectionResult.classList.add('error');
                second.focus();
            }
        });
    }

    var installingView = document.querySelector('.installing-view');
    if (installingView) {
        runInstallation(installingView);
    }

    function runInstallation(view) {
        var progressBar = document.getElementById('progressBar');
        var progressNumber = document.getElementById('progressNumber');
        var progressStage = document.getElementById('progressStage');
        var title = document.getElementById('installTitle');
        var message = document.getElementById('installMessage');
        var errorBox = document.getElementById('installError');
        var actions = document.getElementById('installActions');
        var stages = document.querySelectorAll('#installStages span');
        var csrf = view.getAttribute('data-csrf');
        var progress = 8;
        var labels = ['写入系统配置', '创建数据结构', '初始化基础数据', '创建管理员'];

        function paint(value) {
            progress = Math.max(progress, value);
            progressBar.style.width = progress + '%';
            progressNumber.textContent = progress + '%';
            var index = progress < 30 ? 0 : (progress < 58 ? 1 : (progress < 82 ? 2 : 3));
            progressStage.textContent = labels[index];
            Array.prototype.forEach.call(stages, function (stage, stageIndex) {
                stage.classList.toggle('active', stageIndex === index);
                stage.classList.toggle('done', stageIndex < index);
            });
        }

        var timer = window.setInterval(function () {
            if (progress < 88) paint(progress + Math.max(1, Math.round((90 - progress) / 9)));
        }, 850);

        var data = new FormData();
        data.append('action', 'install');
        data.append('_csrf', csrf);

        fetch('index.php', {
            method: 'POST',
            body: data,
            credentials: 'same-origin',
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        }).then(function (response) {
            return response.json().catch(function () {
                throw new Error('安装请求被服务器中断，请检查 PHP 或 Web 服务日志');
            });
        }).then(function (result) {
            window.clearInterval(timer);
            if (!result.success) throw new Error(result.message || '安装失败');
            paint(100);
            Array.prototype.forEach.call(stages, function (stage) {
                stage.classList.remove('active');
                stage.classList.add('done');
            });
            view.classList.add('complete');
            title.textContent = '安装成功';
            message.textContent = '系统配置、数据结构和管理员账号均已创建';
            progressStage.textContent = '全部完成';
            actions.classList.remove('hidden');
            window.setTimeout(function () {
                window.location.href = 'index.php?step=5';
            }, 1300);
        }).catch(function (error) {
            window.clearInterval(timer);
            view.classList.add('failed');
            title.textContent = '安装未完成';
            message.textContent = '请根据提示修正配置后重试';
            progressStage.textContent = '执行失败';
            errorBox.textContent = error.message || '安装失败';
            actions.classList.remove('hidden');
            var resultLink = actions.querySelector('a:last-child');
            if (resultLink) resultLink.style.display = 'none';
        });
    }
})();
