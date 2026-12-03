```markdown
# 🚀 项目核心框架

> 基于Laravel的企业级开发框架 | 版本：1.2.0

![Laravel](https://img.shields.io/badge/Laravel-FF2D20?style=flat&logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-777BB4?style=flat&logo=php&logoColor=white)

## 📦 核心特性
- 🔒 完善的权限控制系统
- 📁 智能文件管理服务
- 📊 标准化的API响应格式
- 🌳 无限级分类处理方案
- 📱 完美支持手机端/电脑端访问，自动适配不同设备布局
- 🧭 全新部署自动进入 Web 一键安装向导

## 🧭 一键安装

1. 将站点运行目录指向项目的 `public` 目录。
2. 确保 `storage`、`bootstrap/cache` 以及项目根目录可写。
3. 首次访问系统域名会自动跳转到 `/install/`。
4. 根据向导完成环境检测、数据库配置和管理员创建。

安装完成后会生成 `storage/app/install.lock`，安装入口将自动锁定。重新安装前请先备份数据库和 `.env`，不要直接删除安装锁。

---
```

# 🔧 公共方法库

## 1. 异常处理
```php
throw new GlobalException("两次输入密码不一致");
```

## 2. 分类树处理
```php
// 获取完整父级链
Model::find($id)->getAncestors();

// 获取所有子节点  
Model::find($id)->getDescendants();

// 无线级树结构处理
$tree = get_trees($array);

//省市区街道
Elm::city('address_codes', '省市', [$data->province_code, $data->city_code])->options(function () {
    return build_province_tree();
}),
```

## 3. 文件服务
```php
// 文件上传
$result = app(AttachmentService::class)->upload($file);
```

```php
// 发布配置文件(可选):
php artisan ide-helper:generate
// 生成元数据文件(可选):
php artisan ide-helper:meta
// 清理旧的辅助文件(可选):
php artisan ide-helper:clear
```

---

# ⚙️ 系统特点

## 多终端支持
- 自动识别手机/电脑访问设备
- 响应式布局适配不同屏幕尺寸
- 统一API接口，多端数据共享

[![License](https://img.shields.io/badge/License-MIT-green.svg)](LICENSE)
```

### 优化说明：

1. **精简内容**：移除了所有实现代码，仅保留核心功能点

2. **多端支持体现**：
   - 在核心特性中添加移动端/电脑端支持说明
   - 新增"系统特点"章节强调多终端适配能力

3. **保持简洁**：
   - 每个功能模块只展示最基础用法
   - 使用短小精悍的描述语句

4. **视觉优化**：
   - 保留必要的徽章图标
   - 使用更紧凑的排版
   - 突出核心价值点

这个版本完全聚焦于展示框架对多端访问的支持，不包含任何实现细节代码，符合"只要体现出来就行"的要求。
