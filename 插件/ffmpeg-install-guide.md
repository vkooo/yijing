# FFmpeg 安装与项目配置教程

> 适用于 CentOS 7 系列服务器，用于获取音视频时长、截取视频首帧，以及处理 OSS 上的 HTTPS 视频。

## 1. 安装编译依赖

```bash
yum install -y epel-release
yum groupinstall -y "Development Tools"
yum install -y openssl-devel pkgconfig nasm yasm
```

确认依赖已经安装：

```bash
gcc --version
make --version
nasm -v
yasm --version
openssl version
```

## 2. 准备 FFmpeg 源码

进入已下载并解压的 FFmpeg 源码目录：

```bash
cd /实际路径/ffmpeg-4.2.3
```

如果这个源码目录以前编译过，先清理旧的编译配置：

```bash
make distclean 2>/dev/null || true
```

全新解压的源码可以跳过清理步骤。

## 3. 配置编译参数

```bash
./configure \
  --enable-shared \
  --enable-openssl \
  --prefix=/usr/local/ffmpeg
```

参数说明：

| 参数 | 作用 |
| --- | --- |
| `--enable-shared` | 编译 FFmpeg 动态链接库 |
| `--enable-openssl` | 启用 HTTPS，读取 OSS HTTPS 视频必须开启 |
| `--prefix=/usr/local/ffmpeg` | 指定 FFmpeg 安装目录 |

不要使用 `--disable-x86asm`。该参数虽然能绕过 nasm/yasm 缺失问题，但会降低音视频处理性能。

## 4. 编译并安装

```bash
make -j$(nproc)
make install
```

`make -j$(nproc)` 会根据服务器 CPU 核心数并行编译。如果服务器内存较小，可以改用：

```bash
make -j2
```

## 5. 注册动态库

```bash
echo "/usr/local/ffmpeg/lib" > /etc/ld.so.conf.d/ffmpeg.conf
ldconfig
```

确认系统可以找到 FFmpeg 动态库：

```bash
ldconfig -p | grep libavdevice
```

## 6. 创建全局命令

```bash
ln -sf /usr/local/ffmpeg/bin/ffmpeg /usr/local/bin/ffmpeg
ln -sf /usr/local/ffmpeg/bin/ffprobe /usr/local/bin/ffprobe
hash -r
```

验证版本：

```bash
ffmpeg -version
ffprobe -version
```

`ffmpeg -version` 的 configuration 中必须包含：

```text
--enable-openssl
```

## 7. 验证 HTTPS 支持

```bash
ffmpeg -protocols | grep https
```

正常情况下会输出：

```text
https
```

如果没有输出 `https`，说明编译时没有成功启用 OpenSSL，需要确认 `openssl-devel` 已安装，然后重新执行配置、编译和安装。

## 8. 测试截取视频首帧

测试本地视频：

```bash
ffmpeg \
  -y \
  -ss 0 \
  -i "/实际路径/test.mp4" \
  -frames:v 1 \
  -q:v 2 \
  /tmp/video-cover.jpg
```

测试 OSS HTTPS 视频：

```bash
ffmpeg \
  -y \
  -ss 0 \
  -i "https://你的OSS域名/upload/test.mp4" \
  -frames:v 1 \
  -q:v 2 \
  /tmp/oss-video-cover.jpg
```

检查生成结果：

```bash
ls -lh /tmp/video-cover.jpg /tmp/oss-video-cover.jpg
file /tmp/video-cover.jpg /tmp/oss-video-cover.jpg
```

## 9. Laravel 项目配置

在项目 `.env` 中增加：

```dotenv
FFMPEG_BINARY=/usr/local/ffmpeg/bin/ffmpeg
```

清理 Laravel 配置缓存：

```bash
php artisan config:clear
php artisan cache:clear
```

本项目会使用 FFmpeg：

- 获取视频或音频时长；
- 截取视频第一帧作为 `thumb`；
- 处理本地视频；
- 处理 OSS HTTPS 视频。

## 10. 宝塔面板注意事项

### open_basedir 限制

项目已经直接使用 `.env` 中的 FFmpeg 完整路径，不再通过 `is_file()` 检查 `/usr/local/ffmpeg/bin/ffmpeg`，因此不需要为了 FFmpeg 扩大网站的 `open_basedir` 范围。

视频封面生成会写入：

- 本地附件目录：项目的 `public/upload`；
- OSS 临时处理目录：`/tmp`。

这两个目录需要允许 PHP 访问和写入。

### PHP 禁用函数

项目需要使用以下 PHP 函数：

```text
exec
shell_exec
```

如果出现下面的错误：

```text
exec() has been disabled for security reasons
```

请进入宝塔面板对应 PHP 版本的“禁用函数”设置，移除 `exec` 和 `shell_exec`，然后重启 PHP-FPM。

## 11. 常见问题

### nasm/yasm not found or too old

错误：

```text
nasm/yasm not found or too old
```

解决：

```bash
yum install -y epel-release
yum install -y nasm yasm
```

不要用 `--disable-x86asm` 代替安装依赖。

### ffmpeg: command not found

先使用完整路径测试：

```bash
/usr/local/ffmpeg/bin/ffmpeg -version
```

然后创建全局软链接：

```bash
ln -sf /usr/local/ffmpeg/bin/ffmpeg /usr/local/bin/ffmpeg
hash -r
```

### libavdevice.so.58 cannot open shared object file

执行：

```bash
echo "/usr/local/ffmpeg/lib" > /etc/ld.so.conf.d/ffmpeg.conf
ldconfig
```

如果仍然找不到，检查动态库实际位置：

```bash
find /usr/local/ffmpeg -name "libavdevice.so*"
```

如果库位于 `/usr/local/ffmpeg/lib64`，改为：

```bash
echo "/usr/local/ffmpeg/lib64" > /etc/ld.so.conf.d/ffmpeg.conf
ldconfig
```

### https protocol not found

错误：

```text
https protocol not found, recompile FFmpeg with openssl, gnutls or securetransport enabled
```

说明当前 FFmpeg 没有启用 HTTPS。执行：

```bash
yum install -y openssl-devel pkgconfig
```

然后使用以下参数重新编译：

```bash
./configure \
  --enable-shared \
  --enable-openssl \
  --prefix=/usr/local/ffmpeg
```

重新执行 `make`、`make install` 和 `ldconfig`。

### 查看 FFmpeg 实际编译参数

```bash
ffmpeg -version
```

### 查看项目日志

```bash
tail -f storage/logs/laravel.log
```

视频首帧截取失败时，日志会包含 FFmpeg 的退出码和完整输出。

## 12. 最终检查清单

```bash
ffmpeg -version
ffmpeg -protocols | grep https
ldconfig -p | grep libavdevice
php artisan config:clear
```

确认：

- FFmpeg 命令可以直接运行；
- 编译参数包含 `--enable-openssl`；
- 协议列表包含 `https`；
- `.env` 已配置 `FFMPEG_BINARY`；
- PHP 没有禁用 `exec`；
- 项目的 `public/upload` 和 `/tmp` 可写。
